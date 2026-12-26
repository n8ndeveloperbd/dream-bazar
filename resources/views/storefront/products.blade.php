@extends('layouts.app')

@php $isEn = app()->getLocale() === 'en'; @endphp

@section('title', $isEn ? 'All Products — Dream Bazar' : 'সকল পণ্য — ড্রিম বাজার')

@section('content')
    <livewire:product-catalog />
@endsection
