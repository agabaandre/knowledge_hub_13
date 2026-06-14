<?php

namespace Modules\Search\Http\Controllers;

use App\Contracts\Publications\PublicationSearchGatewayInterface;
use App\Contracts\Settings\SettingRepositoryInterface;
use App\Events\Search\SearchPerformed;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SearchController extends Controller
{
    public function __construct(
        protected SettingRepositoryInterface $settings,
        protected PublicationSearchGatewayInterface $publications,
    ) {}

    public function landing()
    {
        return view('search::landing', [
            'aiEnabled' => (bool) data_get($this->settings->getAiConfiguration(), 'enable_ai_search', true),
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $query = $request->string('q', '')->trim()->toString();
        $filters = $request->only(['theme', 'country', 'year', 'tag']);

        $results = $this->publications->search($query, $filters);

        event(new SearchPerformed($query, count($results), $filters, $request->user()?->id));

        return response()->json([
            'query' => $query,
            'count' => count($results),
            'results' => $results,
        ]);
    }
}
