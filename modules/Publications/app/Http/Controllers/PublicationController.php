<?php

namespace Modules\Publications\Http\Controllers;

use App\Events\Publications\PublicationCreated;
use App\Events\Publications\PublicationDocumentUploaded;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Publications\Models\Publication;

class PublicationController extends Controller
{
    public function index()
    {
        $publications = Publication::query()
            ->where('is_active', 'Active')
            ->orderByDesc('date_created')
            ->limit(12)
            ->get();

        return view('publications::index', compact('publications'));
    }

    public function show(string $slug)
    {
        $publication = Publication::query()->where('slug', $slug)->firstOrFail();

        return view('publications::show', compact('publication'));
    }

    public function uploadDocument(Request $request, int $id): JsonResponse
    {
        $publication = Publication::query()->findOrFail($id);

        $request->validate([
            'attachment_path' => ['required', 'string', 'max:500'],
            'mime_type' => ['nullable', 'string', 'max:120'],
        ]);

        event(new PublicationDocumentUploaded(
            publicationId: $publication->id,
            attachmentPath: $request->string('attachment_path')->toString(),
            mimeType: $request->input('mime_type'),
            uploadedBy: $request->user()?->id,
        ));

        return response()->json([
            'message' => 'Document upload registered. AI vectorization queued via event bus.',
            'publication_id' => $publication->id,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'author_id' => ['required', 'integer'],
            'sub_thematic_area_id' => ['required', 'integer'],
            'publication_catgory_id' => ['required', 'integer'],
            'geographical_coverage_id' => ['required', 'integer'],
        ]);

        $publication = Publication::query()->create(array_merge($validated, [
            'slug' => \Illuminate\Support\Str::slug($validated['title']).'-'.time(),
            'is_active' => 'Active',
            'visits' => 0,
        ]));

        event(new PublicationCreated($publication->id, $validated['author_id']));

        return response()->json(['publication' => $publication], 201);
    }
}
