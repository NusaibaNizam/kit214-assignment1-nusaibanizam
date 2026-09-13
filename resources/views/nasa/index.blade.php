@extends('layouts.app')

@section('title', 'NASA Cosmic Time Machine')

@section('content')
<div class="card card-wide nasa-card">
    <div class="nasa-eyebrow">
        NASA • ASTRONOMY PICTURE OF THE DAY
    </div>

    <h1>Cosmic Time Machine</h1>

    <p class="nasa-introduction">
        Choose a date and travel back to the astronomy picture NASA
        published on that day.
    </p>

    @if($errors->any())
    <div class="errors">
        <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('nasa.search') }}" class="nasa-form">
        @csrf

        <div>
            <label for="date">Choose your date</label>

            <input
                id="date"
                type="date"
                name="date"
                value="{{ old('date', $selectedDate ?? '') }}"
                required>
        </div>

        <button type="submit">
            Travel through time
        </button>
    </form>

    @isset($apod)
    <section class="nasa-result">
        <div class="nasa-result-heading">
            <div>
                <span class="nasa-result-label">
                    Your destination
                </span>

                <h2>
                    {{ $apod['title'] ?? 'NASA Astronomy Picture' }}
                </h2>

                <p class="nasa-date">
                    {{ $apod['date'] ?? 'Unknown date' }}
                </p>
            </div>

            <span class="nasa-date-badge">
                APOD
            </span>
        </div>

        @if(($apod['media_type'] ?? '') === 'image')
        <div class="nasa-image-wrapper">
            <img
                class="nasa-image"
                src="{{ $apod['url'] ?? '' }}"
                alt="{{ $apod['title'] ?? 'NASA Astronomy Picture' }}">
        </div>

        @if(!empty($apod['hdurl']))
        <a
            class="nasa-hd-link"
            href="{{ $apod['hdurl'] }}"
            target="_blank"
            rel="noopener noreferrer">
            Open full-resolution image
        </a>
        @endif
        @elseif(($apod['media_type'] ?? '') === 'video')
        <iframe
            class="nasa-video"
            src="{{ $apod['url'] ?? '' }}"
            title="{{ $apod['title'] ?? 'NASA astronomy video' }}"
            allowfullscreen></iframe>
        @endif

        @if(!empty($apod['copyright']))
        <p class="nasa-copyright">
            Copyright: {{ $apod['copyright'] }}
        </p>
        @endif

        <div class="nasa-explanation">
            <h3>Mission briefing</h3>

            <p>
                {{ $apod['explanation'] ?? 'No explanation was provided.' }}
            </p>
        </div>
    </section>
    @else
    <div class="nasa-empty-state">
        <div class="nasa-stars">
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-meteor"></i>
            <i class="fa-solid fa-moon"></i>
        </div>

        <p>
            Select a date above to discover a piece of the universe.
        </p>
    </div>
    @endisset
</div>
@endsection