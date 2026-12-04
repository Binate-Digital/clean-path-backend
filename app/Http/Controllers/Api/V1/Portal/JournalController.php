<?php

namespace App\Http\Controllers\Api\V1\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CourseJournalDigest;
use App\Models\HarmKeyword;
use App\Models\JournalEntry;
use App\Models\PortalAlert;
use App\Models\User;
use App\Services\SmsNotifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    public function __construct(private SmsNotifier $sms) {}

    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();
        $targetId = $this->resolveResidentId($request, $actor);

        if ($targetId === null) {
            return response()->json(['success' => false, 'message' => 'Not allowed.'], 403);
        }

        $canReadFull = $actor->id === $targetId || $actor->isDirector();

        $rows = JournalEntry::query()
            ->where('user_id', $targetId)
            ->orderByDesc('id')
            ->limit(50)
            ->get()
            ->map(fn (JournalEntry $e) => $this->serializeEntry($e, $canReadFull));

        return response()->json(['success' => true, 'data' => $rows]);
    }

    public function store(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isStudent() && ! $actor->isDirector() && ! $actor->isStaff()) {
            return response()->json(['success' => false, 'message' => 'Journal write access required.'], 403);
        }

        $validated = $request->validate([
            'body' => 'required|string|max:10000',
            'mode' => 'nullable|string|in:free,directed',
            'course_key' => 'nullable|string|max:80',
            'prayer_minutes' => 'nullable|integer|min:0|max:120',
            'user_id' => 'nullable|integer|exists:users,id',
        ]);

        $userId = $actor->id;
        if (! empty($validated['user_id']) && ($actor->isDirector() || $actor->isStaff())) {
            $userId = (int) $validated['user_id'];
        }

        $matched = $this->matchKeywords($validated['body']);
        $flagged = count($matched) > 0;

        $entry = new JournalEntry([
            'user_id' => $userId,
            'mode' => $validated['mode'] ?? 'free',
            'course_key' => $validated['course_key'] ?? null,
            'harm_flagged' => $flagged,
            'matched_keywords' => $matched,
            'prayer_minutes' => $validated['prayer_minutes'] ?? 3,
        ]);
        $entry->body_plain = $validated['body'];
        $entry->save();

        if ($flagged) {
            $this->dispatchHarmAlert($request, $actor, $entry, $matched);
        }

        AuditLog::record('Journal', $flagged ? 'Saved flagged journal entry' : 'Saved journal entry', $request, $actor, 'journal_entries:'.$entry->id);

        return response()->json([
            'success' => true,
            'message' => $flagged
                ? 'Reflection saved. Safety keywords flagged — staff notified.'
                : 'Reflection saved and prayer timer logged.',
            'data' => $this->serializeEntry($entry, true),
        ], 201);
    }

    public function keywords(Request $request): JsonResponse
    {
        $rows = HarmKeyword::query()
            ->where('is_active', true)
            ->orderBy('term')
            ->pluck('term')
            ->values();

        return response()->json(['success' => true, 'data' => $rows]);
    }

    public function storeKeyword(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isDirector()) {
            return response()->json(['success' => false, 'message' => 'Director access required.'], 403);
        }

        $validated = $request->validate([
            'term' => 'required|string|max:120',
        ]);

        $term = mb_strtolower(trim($validated['term']));
        $row = HarmKeyword::query()->updateOrCreate(
            ['term' => $term],
            ['is_active' => true, 'created_by_user_id' => $actor->id]
        );

        AuditLog::record('Journal', 'Added harm keyword '.$term, $request, $actor, 'harm_keywords:'.$row->id);

        return response()->json(['success' => true, 'data' => ['term' => $row->term]], 201);
    }

    public function destroyKeyword(Request $request, string $term): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isDirector()) {
            return response()->json(['success' => false, 'message' => 'Director access required.'], 403);
        }

        $normalized = mb_strtolower(trim(urldecode($term)));
        HarmKeyword::query()->where('term', $normalized)->update(['is_active' => false]);

        AuditLog::record('Journal', 'Removed harm keyword '.$normalized, $request, $actor);

        return response()->json(['success' => true, 'message' => 'Keyword removed.']);
    }

    public function digests(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isDirector() && ! $actor->isStaff() && ! $actor->isMentor()) {
            return response()->json(['success' => false, 'message' => 'Facilitator access required.'], 403);
        }

        $rows = CourseJournalDigest::query()
            ->orderByDesc('id')
            ->limit(20)
            ->get()
            ->map(fn (CourseJournalDigest $d) => [
                'id' => $d->id,
                'courseKey' => $d->course_key,
                'courseLabel' => $d->course_label,
                'entryCount' => $d->entry_count,
                'flaggedCount' => $d->flagged_count,
                'summary' => $d->summary,
                'createdAt' => optional($d->created_at)->toIso8601String(),
            ]);

        return response()->json(['success' => true, 'data' => $rows]);
    }

    public function generateDigest(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isDirector() && ! $actor->isStaff()) {
            return response()->json(['success' => false, 'message' => 'Staff access required.'], 403);
        }

        $validated = $request->validate([
            'course_key' => 'nullable|string|max:80',
            'course_label' => 'nullable|string|max:160',
        ]);

        $courseKey = $validated['course_key'] ?? 'gsnl-study-1';
        $label = $validated['course_label'] ?? 'GSNL Study 1';

        $entries = JournalEntry::query()
            ->when($courseKey !== 'all', fn ($q) => $q->where(function ($inner) use ($courseKey) {
                $inner->where('course_key', $courseKey)->orWhereNull('course_key');
            }))
            ->orderByDesc('id')
            ->limit(40)
            ->get();

        $flagged = $entries->where('harm_flagged', true)->count();
        $lines = $entries->map(function (JournalEntry $e, int $i) {
            $flag = $e->harm_flagged ? ' [flagged]' : '';

            return ($i + 1).'. Student #'.$e->user_id.$flag.': '.$e->digestSnippet(100);
        })->all();

        $summary = $entries->isEmpty()
            ? "No journal reflections available for {$label}."
            : "Privacy-preserving digest for {$label} ({$entries->count()} entries, {$flagged} flagged):\n".implode("\n", $lines);

        $digest = CourseJournalDigest::query()->create([
            'course_key' => $courseKey,
            'course_label' => $label,
            'generated_by_user_id' => $actor->id,
            'entry_count' => $entries->count(),
            'flagged_count' => $flagged,
            'summary' => $summary,
        ]);

        AuditLog::record('Journal', 'Generated course digest '.$label, $request, $actor, 'course_journal_digests:'.$digest->id);

        return response()->json([
            'success' => true,
            'message' => 'Digest generated.',
            'data' => [
                'id' => $digest->id,
                'courseKey' => $digest->course_key,
                'courseLabel' => $digest->course_label,
                'entryCount' => $digest->entry_count,
                'flaggedCount' => $digest->flagged_count,
                'summary' => $digest->summary,
                'createdAt' => optional($digest->created_at)->toIso8601String(),
            ],
        ], 201);
    }

    /**
     * @return list<string>
     */
    private function matchKeywords(string $body): array
    {
        $haystack = mb_strtolower($body);
        $terms = HarmKeyword::query()->where('is_active', true)->pluck('term');
        $matched = [];

        foreach ($terms as $term) {
            if ($term !== '' && str_contains($haystack, mb_strtolower($term))) {
                $matched[] = $term;
            }
        }

        return array_values(array_unique($matched));
    }

    /**
     * @param  list<string>  $matched
     */
    private function dispatchHarmAlert(Request $request, User $actor, JournalEntry $entry, array $matched): void
    {
        $student = User::query()->find($entry->user_id);
        $name = $student?->full_name ?: ($student?->name ?: 'Student');
        $message = "HARM KEYWORD: {$name} journal flagged (".implode(', ', $matched).'). Supportive check-in recommended.';

        $phones = User::query()
            ->whereIn('role', [User::ROLE_DIRECTOR, User::ROLE_STAFF])
            ->where('is_active', true)
            ->whereNotNull('phone')
            ->where('phone', '!=', '')
            ->pluck('phone')
            ->all();

        $delivery = $this->sms->sendMany($phones, '[Clean Pathways] '.$message);

        PortalAlert::query()->create([
            'alert_type' => PortalAlert::TYPE_SAFETY,
            'student_user_id' => $entry->user_id,
            'triggered_by_user_id' => $actor->id,
            'severity' => 'urgent',
            'message' => $message,
            'recipients' => ['matched' => $matched],
            'delivery_status' => $delivery['driver'] === 'twilio' && $delivery['sent'] > 0 ? 'sent' : 'logged',
            'dispatched_at' => now(),
        ]);
    }

    private function resolveResidentId(Request $request, User $actor): ?int
    {
        if ($actor->isStudent()) {
            return $actor->id;
        }

        if ($actor->isDirector() || $actor->isStaff()) {
            if ($request->filled('user_id')) {
                return (int) $request->integer('user_id');
            }

            return User::query()->where('role', User::ROLE_STUDENT)->orderBy('id')->value('id');
        }

        return null;
    }

    private function serializeEntry(JournalEntry $entry, bool $includeBody): array
    {
        $data = [
            'id' => $entry->id,
            'userId' => $entry->user_id,
            'mode' => $entry->mode,
            'courseKey' => $entry->course_key,
            'harmFlagged' => $entry->harm_flagged,
            'matchedKeywords' => $entry->matched_keywords ?? [],
            'prayerMinutes' => $entry->prayer_minutes,
            'createdAt' => optional($entry->created_at)->toIso8601String(),
        ];

        if ($includeBody) {
            $data['body'] = $entry->body_plain;
        } else {
            $data['snippet'] = $entry->digestSnippet(80);
        }

        return $data;
    }
}
