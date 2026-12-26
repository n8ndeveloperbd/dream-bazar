@extends('admin.layouts.app')

@section('title', $title.' — Dream Bazar Admin')
@section('breadcrumb', $title)

@section('content')
    @livewire($component, $params)
@endsection
