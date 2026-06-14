@extends('layouts.search')

@section('title', 'Search Knowledge Hub')

@section('hero')
    <div class="text-center space-y-4">
        <h1 class="text-4xl font-bold tracking-tight text-white">Search the Knowledge Hub</h1>
        <p class="text-lg text-emerald-50 max-w-2xl mx-auto">
            Discover publications, guidelines, and evidence from across Africa CDC.
        </p>
    </div>
@endsection

@section('content')
<div id="search-app" class="grid lg:grid-cols-4 gap-6" v-cloak>
    <aside class="lg:col-span-1 space-y-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <h2 class="font-semibold text-gray-900 mb-3">Facets</h2>
            <div class="space-y-3 text-sm">
                <div>
                    <label class="block text-gray-600 mb-1">Year</label>
                    <input v-model="filters.year" type="number" class="w-full rounded-lg border-gray-300" placeholder="e.g. 2024">
                </div>
                <div>
                    <label class="block text-gray-600 mb-1">Theme</label>
                    <input v-model="filters.theme" type="text" class="w-full rounded-lg border-gray-300" placeholder="Thematic area">
                </div>
            </div>
        </div>
        @if ($aiEnabled)
            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 text-sm text-emerald-900">
                AI-enhanced semantic search is enabled for this hub.
            </div>
        @endif
    </aside>

    <section class="lg:col-span-3 space-y-4">
        <div class="flex gap-2">
            <input
                v-model="query"
                @keyup.enter="runSearch"
                type="search"
                class="flex-1 rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                placeholder="Search publications, authors, topics..."
            >
            @include('components.ui.button-primary', ['slot' => 'Search', 'attrs' => '@click="runSearch"'])
        </div>

        <p class="text-sm text-gray-500" v-if="loading">Searching...</p>
        <p class="text-sm text-gray-500" v-else-if="searched">@{{ results.length }} result(s) for "@{{ lastQuery }}"</p>

        <div class="grid gap-4 md:grid-cols-2">
            <article
                v-for="item in results"
                :key="item.id"
                class="bg-white rounded-xl border border-gray-200 p-4 hover:shadow-md transition"
            >
                <h3 class="font-semibold text-gray-900">
                    <a :href="publicationUrl(item.slug)" class="hover:text-emerald-700">@{{ item.title }}</a>
                </h3>
                <p class="text-sm text-gray-600 mt-2">@{{ item.description }}</p>
                <p class="text-xs text-gray-400 mt-3" v-if="item.year_published">Published @{{ item.year_published }}</p>
            </article>
        </div>
    </section>
</div>

@push('scripts')
<script>
const { createApp } = Vue;
createApp({
    data() {
        return {
            query: '',
            lastQuery: '',
            filters: { year: '', theme: '' },
            results: [],
            loading: false,
            searched: false,
            searchUrl: @json(route('search.api')),
            publicationsBase: @json(url('publications')),
        };
    },
    methods: {
        publicationUrl(slug) {
            return `${this.publicationsBase}/${slug}`;
        },
        async runSearch() {
            this.loading = true;
            this.searched = false;
            try {
                const { data } = await axios.get(this.searchUrl, {
                    params: { q: this.query, ...this.filters },
                });
                this.results = data.results || [];
                this.lastQuery = data.query || this.query;
                this.searched = true;
            } finally {
                this.loading = false;
            }
        },
    },
}).mount('#search-app');
</script>
@endpush
@endsection
