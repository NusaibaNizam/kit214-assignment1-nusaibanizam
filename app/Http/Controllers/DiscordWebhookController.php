<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DiscordWebhookController extends Controller
{
    private const MAX_MISTAKES = 6;

    private const WORDS = [
        ['word' => 'RAMEN', 'clue' => 'A noodle dish.'],
        ['word' => 'CHICKEN', 'clue' => 'A common dinner ingredient.'],
        ['word' => 'SATAY', 'clue' => 'Often served with peanut sauce.'],
        ['word' => 'COLES', 'clue' => 'An Australian supermarket.'],
        ['word' => 'HOBART', 'clue' => 'A city in Tasmania.'],
        ['word' => 'TASMANIA', 'clue' => 'An Australian island state.'],
        ['word' => 'SPACE', 'clue' => 'Where planets and stars are found.'],
        ['word' => 'GALAXY', 'clue' => 'A huge group of stars.'],
        ['word' => 'MOVIE', 'clue' => 'Something you might watch for fun.'],
        ['word' => 'COFFEE', 'clue' => 'A popular drink.'],
        ['word' => 'CHOCOLATE', 'clue' => 'A sweet treat made from cocoa.'],
    ];

    public function handle(Request $request): JsonResponse
    {
        $data = $request->json()->all();

        if (($data['type'] ?? '') === 'INIT') {
            return $this->handleInit($data);
        }

        if (($data['type'] ?? '') === 'MESSAGE') {
            return $this->handleMessage($data);
        }

        return response()->json([
            'content' => 'Invalid request.'
        ], 400);
    }

    private function handleInit(array $data): JsonResponse
    {
        $game = $this->newGame();

        $path = "discord_games/{$data['thread_id']}.json";

        Storage::disk('local')->put(
            $path,
            json_encode($game)
        );

        return $this->reply(
            $data['reply_uri'] ?? null,
            "Welcome to Hangman!\n\n"
                . "Clue: {$game['clue']}\n"
                . "Word: " . $this->showWord($game) . "\n"
                . "Wrong guesses left: " . self::MAX_MISTAKES . "\n\n"
                . "Guess a letter or the whole word.\n"
                . "Type hint or reset."
        );
    }

    private function handleMessage(array $data): JsonResponse
    {
        $threadId = $data['thread_id'];
        $guess = strtoupper(trim($data['content'] ?? ''));
        $replyUri = $data['reply_uri'] ?? null;

        $path = "discord_games/{$threadId}.json";

        if (!Storage::disk('local')->exists($path)) {
            return $this->reply(
                $replyUri,
                'No game found. Start a new game first.'
            );
        }

        $game = json_decode(
            Storage::disk('local')->get($path),
            true
        );

        if ($guess === 'RESET') {
            $game = $this->newGame();

            Storage::disk('local')->put(
                $path,
                json_encode($game)
            );

            return $this->reply(
                $replyUri,
                "New game!\n\n"
                    . "Clue: {$game['clue']}\n"
                    . "Word: " . $this->showWord($game) . "\n"
                    . "Wrong guesses left: " . self::MAX_MISTAKES
            );
        }

        if ($guess === 'HINT') {
            foreach (str_split($game['word']) as $letter) {
                if (!in_array($letter, $game['guessed'])) {
                    $game['guessed'][] = $letter;

                    Storage::disk('local')->put(
                        $path,
                        json_encode($game)
                    );

                    return $this->reply(
                        $replyUri,
                        "Hint: I revealed {$letter}.\n"
                            . "Word: " . $this->showWord($game)
                    );
                }
            }

            return $this->reply(
                $replyUri,
                'There are no letters left to reveal.'
            );
        }

        if (strlen($guess) > 1) {

            if ($guess === $game['word']) {
                Storage::disk('local')->put(
                    $path,
                    json_encode($game)
                );

                return $this->reply(
                    $replyUri,
                    "Yes, you guessed it! The word was {$game['word']}.\n"
                        . "Type reset to play again."
                );
            }

            $game['mistakes']++;

            $message = "Wrong guess!\n";
        } else {

            if (!preg_match('/^[A-Z]$/', $guess)) {
                return $this->reply(
                    $replyUri,
                    'Please enter one letter or a whole word.'
                );
            }

            if (in_array($guess, $game['guessed'])) {
                return $this->reply(
                    $replyUri,
                    "You already guessed {$guess}."
                );
            }

            $game['guessed'][] = $guess;

            if (str_contains($game['word'], $guess)) {
                $message = "Yes, you guessed it!\n";
            } else {
                $game['mistakes']++;
                $message = "Wrong guess!\n";
            }
        }

        if (str_replace(' ', '', $this->showWord($game)) === $game['word']) {

            $oldWord = $game['word'];
            $game = $this->newGame();

            Storage::disk('local')->put(
                $path,
                json_encode($game)
            );

            return $this->reply(
                $replyUri,
                "Yes, you guessed it! The word was {$oldWord}.\n\n"
                    . "New game!\n"
                    . "Clue: {$game['clue']}\n"
                    . "Word: " . $this->showWord($game) . "\n"
                    . "Wrong guesses left: " . self::MAX_MISTAKES
            );
        }

        if ($game['mistakes'] >= self::MAX_MISTAKES) {

            Storage::disk('local')->put(
                $path,
                json_encode($game)
            );

            return $this->reply(
                $replyUri,
                "Game over! The word was {$game['word']}.\n"
                    . "Type reset to play again."
            );
        }

        Storage::disk('local')->put(
            $path,
            json_encode($game)
        );

        return $this->reply(
            $replyUri,
            $message
                . "Word: " . $this->showWord($game) . "\n"
                . "Wrong guesses left: "
                . (self::MAX_MISTAKES - $game['mistakes'])
        );
    }

    private function newGame(): array
    {
        $word = self::WORDS[array_rand(self::WORDS)];

        return [
            'word' => $word['word'],
            'clue' => $word['clue'],
            'guessed' => [],
            'mistakes' => 0,
        ];
    }

    private function showWord(array $game): string
    {
        $word = '';

        foreach (str_split($game['word']) as $letter) {
            if (in_array($letter, $game['guessed'])) {
                $word .= $letter . ' ';
            } else {
                $word .= '_ ';
            }
        }

        return trim($word);
    }

    private function reply(?string $replyUri, string $message): JsonResponse
    {
        $response = [
            'content' => $message
        ];

        if ($replyUri) {
            try {
                Http::timeout(5)->post($replyUri, $response);
            } catch (\Exception $e) {
                report($e);
            }
        }

        return response()->json($response);
    }
}
