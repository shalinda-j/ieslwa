@extends('admin.layouts.app')

@section('title', 'Subscriber')

@section('content')
    @include('admin._partials.coming-soon', [
        'title' => 'Subscriber',
        'subtitle' => 'View subscriber details and history.',
        'icon' => 'users',
        'message' => 'Subscriber detail views are currently being developed. Check back soon for full subscriber management.',
    ])
@endsection
