<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;

class AccessLogController extends Controller
{
    private function getLogs(Request $request)
    {
        return AccessLog::query()
            ->when(
                $request->filled('ip'),
                fn($query) => $query->where(
                    'ip',
                    $request->input('ip')
                )
            )
            ->orderByDesc('timestamp')
            ->get();
    }

    private function logToArray(AccessLog $log): array
    {
        return [
            'timestamp' => $log->timestamp
                ? (string) $log->timestamp
                : null,
            'ip' => $log->ip,
            'url' => $log->url,
            'method' => $log->method,
            'path' => $log->path,
            'route_name' => $log->route_name,
            'status_code' => $log->status_code,
            'event' => $log->event,
            'allowed' => (bool) $log->allowed,
            'username' => $log->username,
            'reason' => $log->reason,
            'user_agent' => $log->user_agent,
        ];
    }
    private function xmlResponse(Collection $logs)
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<access_logs>';
        foreach ($logs as $log) {
            $data = $this->logToArray($log);
            $xml .= '<access_log>';
            foreach ($data as $field => $value) {
                $value = $value ?? '';
                if ($field === 'allowed') {
                    $value = $value ? 'true' : 'false';
                }
                $value = htmlspecialchars(
                    (string) $value,
                    ENT_XML1 | ENT_QUOTES,
                    'UTF-8'
                );
                $xml .= '<' . $field . '>';
                $xml .= $value;
                $xml .= '</' . $field . '>';
            }
            $xml .= '</access_log>';
        }
        $xml .= '</access_logs>';
        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function index(Request $request)
    {
        $format = $request->query('format', 'table');

        if (! in_array($format, ['table', 'list', 'json', 'xml'], true)) {
            abort(400, 'Invalid log format.');
        }

        $logs = $this->getLogs($request);

        if ($format === 'json') {
            $data = $logs
                ->map(fn($log) => $this->logToArray($log))
                ->values();
            return response()
                ->json($data)
                ->header('Content-Type', 'application/json; charset=UTF-8');
        }
        if ($format === 'xml') {
            return $this->xmlResponse($logs);
        } 

        $view = $format === 'list'
            ? 'access-log.list'
            : 'access-log.table';

        return view($view, compact('logs', 'format'));
    }
}
