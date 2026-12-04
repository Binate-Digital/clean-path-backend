<?php

namespace Database\Seeders;

use App\Models\MutualConsent;
use App\Models\User;
use Illuminate\Database\Seeder;

class PortalUsersSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'email' => 'director@cleanpathways.com',
                'name' => 'Portal Director',
                'full_name' => 'Executive Director',
                'username' => 'director',
                'role' => User::ROLE_DIRECTOR,
                'access_scope_label' => 'Full administrative access',
            ],
            [
                'email' => 'staff@cleanpathways.com',
                'name' => 'Case Manager',
                'full_name' => 'Alex Case Manager',
                'username' => 'staff',
                'role' => User::ROLE_STAFF,
                'access_scope_label' => 'Case management & mutual consent',
            ],
            [
                'email' => 'board@cleanpathways.com',
                'name' => 'Board Member',
                'full_name' => 'Linda Board Member',
                'username' => 'board',
                'role' => User::ROLE_BOARD,
                'access_scope_label' => 'Governance only — no clinical records',
            ],
            [
                'email' => 'mentor@cleanpathways.com',
                'name' => 'Mentor',
                'full_name' => 'David Reynolds',
                'username' => 'mentor',
                'role' => User::ROLE_MENTOR,
                'access_scope_label' => 'Consent-gated curriculum/reflections',
            ],
            [
                'email' => 'student@cleanpathways.com',
                'name' => 'Student Resident',
                'full_name' => 'John David',
                'username' => 'student',
                'role' => User::ROLE_STUDENT,
                'access_scope_label' => 'Own records & coursework',
            ],
            [
                'email' => 'partner@cleanpathways.com',
                'name' => 'Clinical Partner',
                'full_name' => 'Dr. Michael Peterson',
                'username' => 'partner',
                'role' => User::ROLE_PARTNER,
                'access_scope_label' => 'Two-way clinical document exchange',
            ],
            [
                'email' => 'probation@cleanpathways.com',
                'name' => 'Probation Liaison',
                'full_name' => 'Marcus Miller',
                'username' => 'probation',
                'role' => User::ROLE_PROBATION,
                'access_scope_label' => 'Compliance certificates, curfew & UA screens',
            ],
        ];

        $created = [];

        foreach ($users as $data) {
            $created[$data['role']] = User::query()->updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'full_name' => $data['full_name'],
                    'username' => $data['username'],
                    'password' => 'CleanPath123',
                    'role' => $data['role'],
                    'access_scope_label' => $data['access_scope_label'],
                    'is_active' => true,
                    'token_version' => 1,
                ]
            );
        }

        // Demo mutual consent: student + mentor, approved by both student & staff.
        if (isset($created['student'], $created['mentor'], $created['staff'])) {
            MutualConsent::query()->updateOrCreate(
                [
                    'student_user_id' => $created['student']->id,
                    'viewer_user_id' => $created['mentor']->id,
                    'resource_type' => MutualConsent::RESOURCE_CURRICULUM,
                ],
                [
                    'case_manager_user_id' => $created['staff']->id,
                    'student_approved_at' => now()->subDay(),
                    'case_manager_approved_at' => now()->subDay(),
                    'revoked_at' => null,
                    'notes' => 'Seeded Module 3 demo consent for curriculum sharing.',
                ]
            );
        }
    }
}
