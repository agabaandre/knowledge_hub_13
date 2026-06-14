<?php

namespace Modules\Home\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Home\Services\HomepageDataService;
use Modules\Publications\Models\Publication;

class HomeController extends Controller
{
    public function __construct(
        protected HomepageDataService $homepage,
    ) {}

    public function index()
    {
        return view('home::index', array_merge($this->homepage->build(), [
            'isHome' => true,
        ]));
    }

    public function topSearchesPage(Request $request): JsonResponse
    {
        $offset = max(0, (int) $request->input('offset', 8));
        $limit = max(1, min(20, (int) $request->input('limit', 8)));

        $items = Publication::query()
            ->where('is_active', 'Active')
            ->orderByDesc('visits')
            ->offset($offset)
            ->limit($limit)
            ->get();

        $html = view('home::partials.top_searches_items', ['recent' => $items])->render();

        return response()->json([
            'ok' => true,
            'html' => $html,
            'loaded_count' => $offset + $items->count(),
            'has_more' => $items->count() === $limit,
        ]);
    }
}
