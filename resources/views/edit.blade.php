@extends('layouts.app')

@section('title', 'Edit Task')

@section('styles')
    <style>
        .error-message {
            color: red;
            font-size: 0.8rem;
            font-style: italic;
        }
    </style>
@endsection

@section('content')
    @include('form', ['task' => $task])
@endsection
