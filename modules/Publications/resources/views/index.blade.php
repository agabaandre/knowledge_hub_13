@extends('layouts.front')

@section('title', 'Publications')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-semibold text-slate-900 mb-6">Publications</h1>
    <div class="space-y-3">
        @foreach ($publications as $publication)
            @include('components.publications.feed-card', ['publication' => $publication])
        @endforeach
    </div>
</div>
@endsection
