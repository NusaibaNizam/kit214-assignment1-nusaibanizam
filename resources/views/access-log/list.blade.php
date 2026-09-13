@extends('layouts.app')

@section('title', 'Access Log List')

@section('content')
<div class="logs-page">
    <div class="logs-heading">
        <h1>Access Log List</h1>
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
        <input type="hidden" name="format" value="list">
        <button type="submit" class="logs-button">
            Apply filter
        </button>
        <a href="{{ route('access-log') }}" class="logs-link">
            Clear
        </a>
    </form>
    <div class="logs-tabs">
        <a
            class="logs-tab"
            href="{{ route('access-log', [
            'format' => 'table',
            'ip' => request('ip')
        ]) }}">
            Table view
        </a>
        <a
            class="logs-tab active"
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
    <ul class="logs-list">
        @foreach($logs as $log)
        <li class="logs-list-item">
            <div class="logs-list-request">
                <code class="request-line">
                    <span class="request-method">
                        {{ $log->method }}
                    </span>
                    {{ $log->path ?: $log->url }}
                </code>
            </div>
            <div class="logs-list-grid">
                <div>
                    <span class="log-label">Time</span>
                    {{ $log->timestamp?->format('Y-m-d H:i:s') }}
                </div>
                <div>
                    <span class="log-label">Route</span>
                    {{ $log->route_name ?? 'Unmatched URL' }}
                </div>
                <div>
                    <span class="log-label">Status</span>
                    {{ $log->status_code }}
                </div>
                <div>
                    <span class="log-label">Event</span>
                    {{ $log->event ?? 'request' }}
                </div>
                <div>
                    <span class="log-label">Allowed</span>
                    {{ $log->allowed ? 'Yes' : 'No' }}
                </div>
                <div>
                    <span class="log-label">User</span>
                    {{ $log->username ?? 'Guest' }}
                </div>
                <div>
                    <span class="log-label">IP address</span>
                    {{ $log->ip }}
                </div>
                <div>
                    <span class="log-label">Reason</span>
                    {{ $log->reason ?? '—' }}
                </div>
            </div>
        </li>
        @endforeach
    </ul>
    @endif
</div>
@endsection