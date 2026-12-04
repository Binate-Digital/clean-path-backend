<?php

namespace App\Http\Controllers\Api\V1\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PortalDocument;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();
        $query = PortalDocument::query()->with('user:id,name,full_name,email')->latest();

        if (! $actor->isDirector() && ! $actor->isStaff()) {
            $query->where('user_id', $actor->id);
        } elseif ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }

        $items = $query->limit(100)->get()->map(fn (PortalDocument $doc) => $this->serialize($doc));

        return response()->json(['success' => true, 'data' => $items]);
    }

    public function store(Request $request): JsonResponse
    {
        $actor = $request->user();

        $validated = $request->validate([
            'category' => 'required|string|max:60',
            'title' => 'required|string|max:255',
            'file' => 'required|file|max:10240',
        ]);

        $file = $request->file('file');
        $path = $file->store('portal-documents/'.$actor->id, 'local');

        $doc = PortalDocument::create([
            'user_id' => $actor->id,
            'category' => $validated['category'],
            'title' => $validated['title'],
            'storage_path' => $path,
            'original_filename' => $file->getClientOriginalName(),
            'mime' => $file->getClientMimeType(),
            'size_bytes' => $file->getSize() ?: 0,
            'status' => 'pending_review',
        ]);

        AuditLog::record('Documents', 'Uploaded portal document #'.$doc->id, $request, $actor, 'portal_documents:'.$doc->id);

        return response()->json([
            'success' => true,
            'message' => 'Document uploaded.',
            'data' => $this->serialize($doc),
        ], 201);
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isDirector() && ! $actor->isStaff()) {
            return response()->json(['success' => false, 'message' => 'Staff only.'], 403);
        }

        $validated = $request->validate([
            'status' => 'required|string|in:pending_review,verified,rejected',
        ]);

        $doc = PortalDocument::query()->findOrFail($id);
        $doc->forceFill([
            'status' => $validated['status'],
            'reviewed_by' => $actor->id,
            'reviewed_at' => now(),
        ])->save();

        AuditLog::record('Documents', 'Updated document #'.$doc->id.' status to '.$doc->status, $request, $actor, 'portal_documents:'.$doc->id);

        return response()->json(['success' => true, 'data' => $this->serialize($doc->fresh())]);
    }

    public function download(Request $request, int $id)
    {
        $actor = $request->user();
        $doc = PortalDocument::query()->findOrFail($id);

        if ($doc->user_id !== $actor->id && ! $actor->isDirector() && ! $actor->isStaff()) {
            abort(403);
        }

        if (! Storage::disk('local')->exists($doc->storage_path)) {
            abort(404, 'File missing.');
        }

        AuditLog::record('Documents', 'Downloaded portal document #'.$doc->id, $request, $actor, 'portal_documents:'.$doc->id);

        return Storage::disk('local')->download($doc->storage_path, $doc->original_filename);
    }

    private function serialize(PortalDocument $doc): array
    {
        return [
            'id' => $doc->id,
            'userId' => $doc->user_id,
            'ownerName' => $doc->user?->full_name ?: $doc->user?->name,
            'category' => $doc->category,
            'title' => $doc->title,
            'originalFilename' => $doc->original_filename,
            'mime' => $doc->mime,
            'sizeBytes' => $doc->size_bytes,
            'status' => $doc->status,
            'createdAt' => optional($doc->created_at)->toIso8601String(),
            'downloadUrl' => url('/api/v1/portal/documents/'.$doc->id.'/download'),
        ];
    }
}
