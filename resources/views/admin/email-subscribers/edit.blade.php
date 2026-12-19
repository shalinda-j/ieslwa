@extends('admin.layouts.app')

@section('title', 'Edit Subscriber')

@section('content')
    @include('admin._partials.coming-soon', [
        'title' => 'Edit Subscriber',
        'subtitle' => 'Update subscriber information.',
        'icon' => 'users',
        'message' => 'Subscriber editing is currently being developed. Check back soon for full subscriber management.',
    ])
@endsection
