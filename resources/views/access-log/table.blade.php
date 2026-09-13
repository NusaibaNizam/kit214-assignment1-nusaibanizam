@extends('layouts.app')

@section('title', 'Access Log')

@section('content')
<div class="logs-page">
    <div class="logs-heading">
        <h1>Access Log</h1>
        <p>
            Showing {{ $logs->count() }} request(s)
            @if(request('ip'))
            for IP address {{ request('ip') }}
            @endif
        </p>
    </div>
    <form method="GET" action="{{ route('access-log') }}" class="logs-filter">
        <div>
            <label for="ip">Filter by IP address</label>
            <input
                id="ip"
                type="search"
                name="ip"
                value="{{ request('ip') }}"
                placeholder="Example: 192.168.1.10">
        </div>
        <input type="hidden" name="format" value="table">
        <button type="submit" class="logs-button">
            Apply filter
        </button>
        <a href="{{ route('access-log') }}" class="logs-link">
            Clear
        </a>
    </form>
    <div class="logs-tabs">
        <a
            class="logs-tab active"
            href="{{ route('access-log', [
            'format' => 'table',
            'ip' => request('ip')
        ]) }}">
            Table view
        </a>
        <a
            class="logs-tab"
            href="{{ route('access-log', [
            'format' => 'list',
            'ip' => request('ip')
        ]) }}">
            List view
        </a>
        <a
            class="logs-tab"
            href="{{ route('access-log', [
            'format' => 'json',
            'ip' => request('ip')
        ]) }}"
            target="_blank">
            Raw JSON
        </a>
        <a
            class="logs-tab"
            href="{{ route('access-log', [
            'format' => 'xml',
            'ip' => request('ip')
        ]) }}"
            target="_blank">
            Raw XML
        </a>
    </div>
    @if($logs->isEmpty())
    <div class="logs-empty">
        No access logs found.
    </div>
    @else
    <div class="logs-table-wrapper">
        <table class="logs-table">
            <thead>
                <tr>
                    <th>Time</th>
                    <th>Request</th>
                    <th>Route</th>
                    <th>Status</th>
                    <th>Event</th>
                    <th>Allowed</th>
                    <th>User</th>
                    <th>IP address</th>
                    <th>Reason</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                @php
                $statusClass = $log->status_code >= 400
                ? 'badge-danger'
                : ($log->status_code >= 300
                ? 'badge-warning'
                : 'badge-success');
                $allowedClass = $log->allowed
                ? 'badge-success'
                : 'badge-danger';
                @endphp
                <tr>
                    <td>
                        {{ $log->timestamp?->format('Y-m-d H:i:s') }}
                    </td>
                    <td>
                        <code class="request-line">
                            <span class="request-method">
                                {{ $log->method }}
                            </span>
                            {{ $log->path ?: $log->url }}
                        </code>
                    </td>
                    <td>
                        <span class="route-name">
                            {{ $log->route_name ?? 'Unmatched URL' }}
                        </span>
                    </td>
                    <td>
                        <span class="badge {{ $statusClass }}">
                            {{ $log->status_code }}
                        </span>
                    </td>
                    <td>
                        {{ $log->event ?? 'request' }}
                    </td>
                    <td>
                        <span class="badge {{ $allowedClass }}">
                            {{ $log->allowed ? 'Yes' : 'No' }}
                        </span>
                    </td>
                    <td>
                        {{ $log->username ?? 'Guest' }}
                    </td>
                    <td>
                        {{ $log->ip }}
                    </td>
                    <td>
                        {{ $log->reason ?? '—' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection