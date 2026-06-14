@extends('layouts.minimal')

@section('title', $publication->title)

@section('content')
<div id="publication-detail-app" class="max-w-4xl mx-auto">
    @include('components.publications.detail-card', ['publication' => $publication])
</div>
@endsection
