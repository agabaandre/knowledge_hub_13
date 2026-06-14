@extends('layouts.dashboard')

@section('title', 'Knowledge Hub')
@section('page_heading', 'Welcome back')
@section('page_subheading', 'Your Africa CDC Knowledge Hub dashboard')

@section('content')
<div class="grid md:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h2 class="font-semibold text-gray-900">Search publications</h2>
        <p class="text-sm text-gray-600 mt-2">Use the hero search with faceted navigation to discover evidence and guidelines.</p>
        <a href="{{ route('search.landing') }}" class="inline-block mt-4 text-sm font-medium text-emerald-700">Go to search →</a>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h2 class="font-semibold text-gray-900">Browse publications</h2>
        <p class="text-sm text-gray-600 mt-2">Explore the latest featured records from the hub catalogue.</p>
        <a href="{{ route('publications.index') }}" class="inline-block mt-4 text-sm font-medium text-emerald-700">View publications →</a>
    </div>
</div>
@endsection
