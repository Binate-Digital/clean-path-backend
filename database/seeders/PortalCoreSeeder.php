<?php

namespace Database\Seeders;

use App\Models\BoardMeeting;
use App\Models\BoardResolution;
use App\Models\BudgetLedgerEntry;
use App\Models\CurriculumLessonProgress;
use App\Models\AchievementBadge;
use App\Models\CompletionCertificate;
use App\Models\CourseworkAssignment;
use App\Models\EmploymentApplication;
use App\Models\FamilySupportContact;
use App\Models\GeofenceDestination;
use App\Models\GpsCheckin;
use App\Models\HarmKeyword;
use App\Models\JournalEntry;
use App\Models\PartnerDocument;
use App\Models\PurchaseProposal;
use App\Models\StudentBudgetSnapshot;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

class PortalCoreSeeder extends Seeder
{
    public function run(): void
    {
        $student = User::query()->where('email', 'student@cleanpathways.com')->first();
        $director = User::query()->where('email', 'director@cleanpathways.com')->first();

        if ($student) {
            CurriculumLessonProgress::query()->updateOrCreate(
                ['user_id' => $student->id, 'study_id' => 1, 'lesson_key' => 'lesson-1'],
                ['status' => 'completed', 'completed_at' => now()->subDays(3)]
            );
            CurriculumLessonProgress::query()->updateOrCreate(
                ['user_id' => $student->id, 'study_id' => 1, 'lesson_key' => 'lesson-2'],
                ['status' => 'in_progress', 'completed_at' => null]
            );

            StudentBudgetSnapshot::query()->updateOrCreate(
                ['user_id' => $student->id],
                [
                    'income' => 1800,
                    'program_fee' => 400,
                    'car' => 150,
                    'insurance' => 120,
                    'child_support' => 200,
                    'debt' => 75,
                    'misc' => 50,
                    'custom_lines' => [
                        ['label' => 'Court restitution', 'amount' => 100],
                    ],
                ]
            );

            if (BudgetLedgerEntry::query()->where('user_id', $student->id)->count() === 0) {
                $balance = 0;
                $seedRows = [
                    ['Deposit — Direct deposit paycheck', 125000, 'deposit'],
                    ['Program fee withhold', -40000, 'withhold'],
                    ['Chime allowance load', -12500, 'transfer'],
                    ['Restitution ACH', -15000, 'transfer'],
                    ['Savings reserve allocation', -20000, 'transfer'],
                ];

                foreach ($seedRows as $i => [$desc, $cents, $type]) {
                    $balance += $cents;
                    BudgetLedgerEntry::create([
                        'user_id' => $student->id,
                        'occurred_at' => now()->subDays(10 - $i)->setTime(10 + $i, 0),
                        'entry_type' => $type,
                        'description' => $desc,
                        'amount_cents' => $cents,
                        'balance_after_cents' => $balance,
                        'metadata' => ['seed' => true],
                    ]);
                }
            }
        }

        BoardMeeting::query()->updateOrCreate(
            ['title' => 'Q4 Clean Pathways Board Meeting'],
            [
                'scheduled_at' => now()->next('Thursday')->setTime(18, 0),
                'agenda' => "1. Executive Director report\n2. Fiduciary / U.S. Bank balances\n3. Facility lease resolution\n4. Passenger van overhaul bid",
                'video_provider' => 'agora_stub',
                'join_url' => null,
                'agora_channel' => 'cp-board-q4-'.now()->format('Y'),
                'agora_app_id_hint' => 'SET_AGORA_APP_ID',
                'packet_path' => null,
                'is_active' => true,
            ]
        );

        // Keep a Zoom-style fallback meeting for demos without Agora keys.
        BoardMeeting::query()->firstOrCreate(
            ['title' => 'Board Zoom Fallback Bridge'],
            [
                'scheduled_at' => now()->addWeeks(2)->setTime(18, 0),
                'agenda' => 'Fallback remote bridge if Agora credentials are not yet provisioned.',
                'video_provider' => 'zoom',
                'join_url' => 'https://zoom.us/j/8492091100',
                'agora_channel' => null,
                'agora_app_id_hint' => null,
                'is_active' => true,
            ]
        );

        BoardResolution::query()->updateOrCreate(
            ['code' => '2026-08'],
            [
                'title' => 'Resolution 2026-08 — Facility Lease & Expansion',
                'summary' => 'Authorize facility lease renewal and passenger van overhaul expenditure as outlined in the Q4 board packet.',
                'status' => 'open',
                'opens_at' => now()->subDay(),
                'closes_at' => now()->addWeeks(2),
                'is_active' => true,
            ]
        );

        $lesSchwab = Vendor::query()->updateOrCreate(
            ['name' => 'Les Schwab Tire Center'],
            [
                'category' => 'Fleet / Transportation',
                'ein' => 'EIN: 93-0000000',
                'payment_terms' => 'Net 15 ACH',
                'monthly_spend_label' => '~$400 / mo',
                'status' => 'active',
                'created_by_user_id' => $director?->id,
                'is_active' => true,
            ]
        );

        Vendor::query()->updateOrCreate(
            ['name' => 'Rocky Mountain Electric'],
            [
                'category' => 'Facility Operations',
                'ein' => 'EIN: On File',
                'payment_terms' => 'Net 30 ACH',
                'monthly_spend_label' => '~$250 / mo',
                'status' => 'active',
                'created_by_user_id' => $director?->id,
                'is_active' => true,
            ]
        );

        PurchaseProposal::query()->updateOrCreate(
            ['title' => 'Passenger Van Overhaul — Les Schwab'],
            [
                'amount_cents' => 245000,
                'funding_source' => 'U.S. Bank Operating Checking',
                'vendor_name' => $lesSchwab->name,
                'vendor_id' => $lesSchwab->id,
                'urgency' => 'priority',
                'justification' => 'Authorize $2,450 for tires, brakes, and safety inspection before winter transport.',
                'status' => 'pending',
                'submitted_by_user_id' => $director?->id,
            ]
        );

        if ($director && ! filled($director->phone)) {
            $director->forceFill(['phone' => '+18015550100'])->save();
        }

        foreach ([
            'hopeless', 'give up', 'relapse', 'hurt myself', 'end it', 'escape', "can't go on", 'overwhelmed',
        ] as $term) {
            HarmKeyword::query()->updateOrCreate(
                ['term' => $term],
                ['is_active' => true, 'created_by_user_id' => $director?->id]
            );
        }

        if ($student && JournalEntry::query()->where('user_id', $student->id)->count() === 0) {
            $entry = new JournalEntry([
                'user_id' => $student->id,
                'mode' => 'free',
                'course_key' => 'gsnl-study-1',
                'harm_flagged' => false,
                'matched_keywords' => [],
                'prayer_minutes' => 3,
            ]);
            $entry->body_plain = 'Grateful for another sober day and the brothers who keep me accountable.';
            $entry->save();
        }

        if ($student) {
            FamilySupportContact::query()->updateOrCreate(
                [
                    'resident_user_id' => $student->id,
                    'first_name' => 'Maria',
                    'last_name' => 'David',
                ],
                [
                    'role_label' => 'Mother',
                    'phone' => '(801) 555-0142',
                    'schedule_notes' => 'Weekend family passes',
                    'notes' => 'Attends monthly family encouragement night.',
                    'next_appointment_purpose' => 'Family Visitation',
                    'created_by_user_id' => $director?->id,
                    'is_active' => true,
                ]
            );

            EmploymentApplication::query()->updateOrCreate(
                [
                    'user_id' => $student->id,
                    'employer' => 'Wasatch Logistics',
                ],
                [
                    'role_title' => 'Warehouse Associate',
                    'applied_on' => now()->subDays(12)->toDateString(),
                    'status' => 'Interview Scheduled',
                    'contact_notes' => 'HR: Danielle (801) 555-0199',
                ]
            );

            $student->forceFill([
                'safety_phase' => 2,
                'curfew_time' => User::curfewForPhase(2),
                'enrollment_status' => 'active',
            ])->save();

            GeofenceDestination::query()->updateOrCreate(
                ['user_id' => $student->id, 'name' => 'Wasatch Logistics'],
                [
                    'category' => 'Employment',
                    'schedule_notes' => 'Mon–Fri 7:00 AM – 3:30 PM',
                    'latitude' => 41.0851,
                    'longitude' => -111.9775,
                    'is_authorized' => true,
                    'created_by_user_id' => $director?->id,
                ]
            );

            GeofenceDestination::query()->updateOrCreate(
                ['user_id' => $student->id, 'name' => 'Kaysville Bible Church'],
                [
                    'category' => 'Church',
                    'schedule_notes' => 'Sun 9:00 AM / Wed 7:00 PM',
                    'latitude' => 41.0354,
                    'longitude' => -111.9386,
                    'is_authorized' => true,
                    'created_by_user_id' => $director?->id,
                ]
            );

            if (GpsCheckin::query()->where('user_id', $student->id)->count() === 0) {
                GpsCheckin::query()->create([
                    'user_id' => $student->id,
                    'latitude' => 41.0352,
                    'longitude' => -111.9382,
                    'curfew_compliant' => true,
                    'source' => 'seed',
                    'note' => 'Home residence check-in',
                    'checked_in_at' => now()->subHours(2),
                ]);
            }

            CompletionCertificate::query()->updateOrCreate(
                ['user_id' => $student->id, 'certificate_no' => 'CP-GSNL-84920'],
                [
                    'program_label' => 'GSNL Curriculum Completion',
                    'recipient_name' => $student->full_name ?: $student->name,
                    'issued_on' => now()->subDays(5)->toDateString(),
                    'issued_by_user_id' => $director?->id,
                    'status' => 'issued',
                ]
            );

            foreach ([
                ['mind-will', 'Mind & Will'],
                ['memory-master', 'Memory Master'],
                ['attitude-renewal', 'Attitude Renewal'],
            ] as [$key, $name]) {
                AchievementBadge::query()->updateOrCreate(
                    ['user_id' => $student->id, 'badge_key' => $key],
                    [
                        'badge_name' => $name,
                        'shared_to_feed' => false,
                        'earned_at' => now()->subDays(3),
                    ]
                );
            }

            CourseworkAssignment::query()->updateOrCreate(
                [
                    'user_id' => $student->id,
                    'course_title' => 'GSNL Study 2 — Identity in Christ',
                ],
                [
                    'course_key' => 'gsnl-study-2',
                    'due_on' => now()->addDays(10)->toDateString(),
                    'progress_pct' => 15,
                    'status' => 'assigned',
                    'assigned_by_user_id' => $director?->id,
                ]
            );
        }

        $partner = User::query()->where('email', 'partner@cleanpathways.com')->first()
            ?? User::query()->where('role', User::ROLE_PARTNER)->first();

        if ($partner && $student) {
            PartnerDocument::query()->updateOrCreate(
                [
                    'uploaded_by_user_id' => $partner->id,
                    'title' => '30-Day Psychological Assessment',
                ],
                [
                    'resident_user_id' => $student->id,
                    'partner_label' => $partner->full_name ?: $partner->name,
                    'status' => 'transmitted',
                    'original_filename' => '30-Day Psychological Assessment.pdf',
                ]
            );
        }

        unset($director);
    }
}
