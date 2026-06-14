<?php

namespace Modules\Search\Http\Controllers;

use App\Contracts\Publications\PublicationSearchGatewayInterface;
use App\Contracts\Settings\SettingRepositoryInterface;
use App\Events\Search\SearchPerformed;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Publications\Models\Tag;

class SearchController extends Controller
{
    public function __construct(
        protected SettingRepositoryInterface $settings,
        protected PublicationSearchGatewayInterface $publications,
    ) {}

    public function landing(Request $request)
    {
        $query = $request->string('term', $request->string('q', ''))->trim()->toString();
        $filters = $request->only(['theme', 'country', 'year', 'tag', 'category']);
        $results = $query !== '' ? $this->publications->search($query, $filters) : [];

        if ($query !== '') {
            event(new SearchPerformed($query, count($results), $filters, $request->user()?->id));
        }

        return view('search::landing', [
            'aiEnabled' => (bool) data_get($this->settings->getAiConfiguration(), 'enable_ai_search', true),
            'query' => $query,
            'results' => $results,
            'filters' => $filters,
            'popularTags' => Tag::query()->orderByDesc('id')->limit(20)->get(),
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $query = $request->string('q', $request->string('term', ''))->trim()->toString();
        $filters = $request->only(['theme', 'country', 'year', 'tag', 'category']);

        $results = $this->publications->search($query, $filters);

        event(new SearchPerformed($query, count($results), $filters, $request->user()?->id));

        return response()->json([
            'query' => $query,
            'count' => count($results),
            'results' => $results,
        ]);
    }

    public function fragment(Request $request): JsonResponse
    {
        $query = $request->string('term', '')->trim()->toString();
        $filters = $request->only(['theme', 'country', 'year', 'tag', 'category']);
        $results = $this->publications->search($query, $filters);

        $html = view('search::partials.results', [
            'results' => $results,
            'query' => $query,
        ])->render();

        return response()->json(['ok' => true, 'html' => $html, 'count' => count($results)]);
    }
}
