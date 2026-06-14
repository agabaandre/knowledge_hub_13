@extends('layouts.front')

@section('title', 'Search Resources')

@section('content')
<div class="bg-slate-100 py-6">
    <div class="max-w-7xl mx-auto px-4">
        <nav class="text-sm text-slate-500 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-primary">Home</a>
            <span class="mx-2">/</span>
            <span class="text-slate-700">Browse resources</span>
        </nav>

        <div class="grid lg:grid-cols-12 gap-6">
            <div class="lg:col-span-8">
                <div id="records-search-main" class="space-y-4">
                    <div class="bg-white rounded-xl border border-slate-200 p-4">
                        <form action="{{ route('search.landing') }}" method="get" class="flex gap-2" id="search-form">
                            <input type="search" name="term" value="{{ $query }}" class="flex-1 rounded-lg border-slate-300 focus:border-primary focus:ring-primary" placeholder="Search publications, topics, authors…">
                            @include('components.ui.button-primary', ['slot' => 'Search', 'attrs' => 'type="submit"'])
                        </form>
                    </div>

                    @if($aiEnabled && strlen($query) >= 2)
                        <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 text-sm text-emerald-900">
                            AI search assistant is enabled for this query (configure models in Admin → AI Configuration).
                        </div>
                    @endif

                    <div id="records-search-body">
                        @include('search::partials.results')
                    </div>
                </div>
            </div>

            <aside class="lg:col-span-4 space-y-4">
                @include('search::partials.sidebar')
            </aside>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const fragmentUrl = @json(route('search.fragment'));
document.getElementById('search-form')?.addEventListener('submit', async function (e) {
    if (!window.location.search.includes('async=1')) return;
    e.preventDefault();
    const term = new FormData(this).get('term');
    const { data } = await axios.get(fragmentUrl, { params: { term } });
    if (data.ok) document.getElementById('records-search-body').innerHTML = data.html;
});
</script>
@endpush
