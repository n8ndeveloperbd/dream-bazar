@extends('layouts.app')

@section('title', 'Hosting Compatibility Check — Dream Bazar')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#202820]">Dream Bazar — Hosting Compatibility Checker</h1>
                <p class="text-sm text-[#777777] mt-1">Diagnostics for Shared Hosting, cPanel, BDIX, Hostinger, and VPS deployments.</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $hasFailures ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">
                {{ $hasFailures ? 'Action Required' : 'All Critical Checks Passed' }}
            </span>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 divide-y divide-gray-100 overflow-hidden">
            @foreach($checks as $check)
                <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded text-[11px] font-bold uppercase {{ $check['ok'] ? 'bg-emerald-100 text-emerald-700' : ($check['level'] === 'warn' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-700') }}">
                                {{ $check['ok'] ? 'PASS' : ($check['level'] === 'warn' ? 'WARN' : 'FAIL') }}
                            </span>
                            <span class="font-bold text-sm text-[#202820]">{{ $check['label'] }}</span>
                        </div>
                        <p class="text-xs text-[#777777]">{{ $check['detail'] }}</p>
                        @if(!$check['ok'] && !empty($check['fix']))
                            <p class="text-xs font-medium text-[#164B35]">Fix: {{ $check['fix'] }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
