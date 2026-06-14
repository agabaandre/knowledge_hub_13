@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="grid md:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
        <p class="text-sm text-gray-500">Publications</p>
        <p class="text-3xl font-semibold text-gray-900 mt-2">—</p>
        <a href="{{ route('publications.index') }}" class="text-sm text-emerald-700 mt-3 inline-block">View frontend →</a>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
        <p class="text-sm text-gray-500">Search</p>
        <p class="text-3xl font-semibold text-gray-900 mt-2">Active</p>
        <a href="{{ route('search.landing') }}" class="text-sm text-emerald-700 mt-3 inline-block">Open search →</a>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
        <p class="text-sm text-gray-500">AI Configuration</p>
        <p class="text-3xl font-semibold text-gray-900 mt-2">Battery Pack</p>
        <a href="{{ route('admin.ai-settings.edit') }}" class="text-sm text-emerald-700 mt-3 inline-block">Configure models →</a>
    </div>
</div>
@endsection
