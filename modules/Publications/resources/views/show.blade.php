@extends('layouts.front')

@section('title', $publication->title)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    @include('components.publications.detail-card', ['publication' => $publication])
</div>
@endsection
