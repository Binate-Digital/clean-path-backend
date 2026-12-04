<?php

namespace App\Http\Controllers\Api\V1\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CompletionCertificate;
use App\Models\User;
use App\Services\PdfCertificateBuilder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class CertificateController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $actor = $request->user();
        $userId = $this->resolveUserId($request, $actor);
        if ($userId === null) {
            return response()->json(['success' => false, 'message' => 'Not allowed.'], 403);
        }

        $cert = CompletionCertificate::query()
            ->where('user_id', $userId)
            ->orderByDesc('id')
            ->first();

        return response()->json([
            'success' => true,
            'data' => $cert ? $this->serialize($cert) : null,
        ]);
    }

    public function issue(Request $request): JsonResponse
    {
        $actor = $request->user();
        if (! $actor->isDirector() && ! $actor->isStaff() && ! $actor->isStudent()) {
            return response()->json(['success' => false, 'message' => 'Not allowed.'], 403);
        }

        $validated = $request->validate([
            'user_id' => 'nullable|integer|exists:users,id',
            'program_label' => 'nullable|string|max:160',
        ]);

        $userId = $actor->isStudent()
            ? $actor->id
            : ($validated['user_id'] ?? User::query()->where('role', User::ROLE_STUDENT)->orderBy('id')->value('id'));

        $user = User::query()->findOrFail($userId);
        $existing = CompletionCertificate::query()->where('user_id', $user->id)->orderByDesc('id')->first();
        if ($existing) {
            return response()->json([
                'success' => true,
                'message' => 'Certificate already on file.',
                'data' => $this->serialize($existing),
            ]);
        }

        $cert = CompletionCertificate::query()->create([
            'user_id' => $user->id,
            'certificate_no' => 'CP-GSNL-'.strtoupper(Str::random(5)),
            'program_label' => $validated['program_label'] ?? 'GSNL Curriculum Completion',
            'recipient_name' => $user->full_name ?: $user->name,
            'issued_on' => now()->toDateString(),
            'issued_by_user_id' => $actor->id,
            'status' => 'issued',
        ]);

        AuditLog::record('Curriculum', 'Issued certificate '.$cert->certificate_no, $request, $actor, 'completion_certificates:'.$cert->id);

        return response()->json([
            'success' => true,
            'message' => 'Certificate issued.',
            'data' => $this->serialize($cert),
        ], 201);
    }

    public function download(Request $request, int $id, PdfCertificateBuilder $pdf): Response|JsonResponse
    {
        $actor = $request->user();
        $cert = CompletionCertificate::query()->findOrFail($id);

        $allowed = $actor->id === $cert->user_id
            || $actor->isDirector()
            || $actor->isStaff()
            || $actor->isProbation();

        if (! $allowed) {
            return response()->json(['success' => false, 'message' => 'Not allowed.'], 403);
        }

        $format = $request->query('format', 'pdf');
        if ($format === 'html') {
            return response($this->renderHtml($cert), 200, [
                'Content-Type' => 'text/html; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="'.$cert->certificate_no.'.html"',
            ]);
        }

        $binary = $pdf->build($cert);

        return response($binary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$cert->certificate_no.'.pdf"',
            'Content-Length' => (string) strlen($binary),
        ]);
    }

    private function resolveUserId(Request $request, User $actor): ?int
    {
        if ($actor->isStudent()) {
            return $actor->id;
        }

        if ($actor->isDirector() || $actor->isStaff() || $actor->isProbation()) {
            if ($request->filled('user_id')) {
                return (int) $request->integer('user_id');
            }

            return User::query()->where('role', User::ROLE_STUDENT)->orderBy('id')->value('id');
        }

        return null;
    }

    private function serialize(CompletionCertificate $cert): array
    {
        return [
            'id' => $cert->id,
            'certificateNo' => $cert->certificate_no,
            'programLabel' => $cert->program_label,
            'recipientName' => $cert->recipient_name,
            'issuedOn' => optional($cert->issued_on)->toDateString(),
            'status' => $cert->status,
            'downloadUrl' => url('/api/v1/portal/certificates/'.$cert->id.'/download'),
        ];
    }

    private function renderHtml(CompletionCertificate $cert): string
    {
        $name = e($cert->recipient_name);
        $program = e($cert->program_label);
        $no = e($cert->certificate_no);
        $date = e(optional($cert->issued_on)->toFormattedDateString());

        return <<<HTML
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>{$no}</title>
<style>
body{font-family:Georgia,serif;background:#f8fafc;margin:0;padding:40px;color:#0f172a}
.cert{max-width:720px;margin:0 auto;border:8px double #1e3a5f;background:#fff;padding:48px;text-align:center}
h1{letter-spacing:.12em;color:#1e3a5f;margin:0 0 8px}
.sub{color:#64748b;margin-bottom:32px}
.name{font-size:2rem;margin:24px 0;color:#0f766e}
.meta{margin-top:36px;font-size:.9rem;color:#475569}
</style></head><body>
<div class="cert">
  <h1>CERTIFICATE OF COMPLETION</h1>
  <div class="sub">Clean Pathways — {$program}</div>
  <p>This certifies that</p>
  <div class="name">{$name}</div>
  <p>has successfully completed the required discipleship curriculum.</p>
  <div class="meta">Certificate No. {$no}<br>Issued {$date}</div>
</div>
</body></html>
HTML;
    }
}
