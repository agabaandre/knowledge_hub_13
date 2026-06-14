@extends('layouts.search')

@section('title', 'Publications')

@section('content')
<div id="publications-app" class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-gray-900">Publications</h1>
        <span class="text-sm text-gray-500">{{ $publications->count() }} featured records</span>
    </div>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($publications as $publication)
            @include('components.publications.search-card', ['publication' => $publication])
        @endforeach
    </div>
</div>
@endsection
