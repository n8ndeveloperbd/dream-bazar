@extends('admin.layouts.app')

@php $isEn = app()->getLocale() === 'en'; @endphp

@section('title', 'Dashboard — Dream Bazar Admin')
@section('breadcrumb', $isEn ? 'Dashboard' : 'ড্যাশবোর্ড')

@section('content')
    <livewire:admin.dashboard-analytics />
@endsection
