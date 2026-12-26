@extends('admin.layouts.app')

@php $isEn = app()->getLocale() === 'en'; @endphp

@section('title', $meta['title'].' — Dream Bazar Admin')
@section('breadcrumb', $isEn ? $meta['title'] : $meta['title_bn'])

@section('content')
    @include('admin.components.empty-state', [
        'title' => ($isEn ? $meta['title'] : $meta['title_bn']).' ('.$meta['module'].')',
        'description' => $isEn
            ? 'This route is protected by role-based permissions and ready for full implementation in '.$meta['module'].'.'
            : 'এই সেকশনটি রোল-ভিত্তিক পারমিশন দ্বারা সুরক্ষিত এবং '.$meta['module'].'-এ পূর্ণাঙ্গভাবে যুক্ত করা হবে।',
        'icon' => 'wrench',
    ])
@endsection
