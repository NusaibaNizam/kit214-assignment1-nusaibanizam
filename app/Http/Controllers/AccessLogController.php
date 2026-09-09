<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use Illuminate\Http\Request;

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

    public function index(Request $request)
    {
        $format = $request->query('format', 'table');

        if (! in_array($format, ['table', 'list'], true)) {
            abort(400, 'Invalid log format.');
        }

        $logs = $this->getLogs($request);

        $view = $format === 'list'
            ? 'access-log.list'
            : 'access-log.table';

        return view($view, compact('logs', 'format'));
    }
}
