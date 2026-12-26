@extends('layouts.app')

@php $isEn = app()->getLocale() === 'en'; @endphp

@section('title', $isEn ? 'Track Order — Dream Bazar' : 'অর্ডার ট্র্যাক — ড্রিম বাজার')

@section('content')
    <livewire:order-tracker />
@endsection
