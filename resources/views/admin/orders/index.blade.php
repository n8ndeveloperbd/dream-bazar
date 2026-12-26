@extends('admin.layouts.app')

@php $isEn = app()->getLocale() === 'en'; @endphp

@section('title', 'Orders — Dream Bazar Admin')
@section('breadcrumb', $isEn ? 'Orders Management' : 'অর্ডার ম্যানেজমেন্ট')

@section('content')
    <livewire:admin.orders-manager :initialTab="$tab" />
@endsection
