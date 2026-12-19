@extends('admin.layouts.app')

@section('title', 'Add Subscriber')

@section('content')
    @include('admin._partials.coming-soon', [
        'title' => 'Add Subscriber',
        'subtitle' => 'Add a new email subscriber manually.',
        'icon' => 'users',
        'message' => 'Manual subscriber creation is currently being developed. Check back soon for full subscriber management.',
    ])
@endsection
