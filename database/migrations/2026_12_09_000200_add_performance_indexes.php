<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->ensureIndexes('users', [
            'users_role_index' => ['role'],
            'users_is_active_index' => ['is_active'],
            'users_enrollment_status_index' => ['enrollment_status'],
            'users_last_login_at_index' => ['last_login_at'],
            'users_role_is_active_index' => ['role', 'is_active'],
        ]);

        $this->ensureIndexes('applications', [
            'applications_status_index' => ['status'],
            'applications_role_index' => ['role'],
            'applications_created_at_index' => ['created_at'],
            'applications_email_index' => ['email'],
            'applications_status_created_at_index' => ['status', 'created_at'],
        ]);

        $this->ensureIndexes('contact_messages', [
            'contact_messages_status_index' => ['status'],
            'contact_messages_created_at_index' => ['created_at'],
            'contact_messages_email_index' => ['email'],
        ]);

        $this->ensureIndexes('donations', [
            'donations_status_index' => ['status'],
            'donations_created_at_index' => ['created_at'],
            'donations_email_index' => ['email'],
            'donations_status_created_at_index' => ['status', 'created_at'],
        ]);

        $this->ensureIndexes('audit_logs', [
            'audit_logs_timestamp_utc_index' => ['timestamp_utc'],
            'audit_logs_category_index' => ['category'],
            'audit_logs_status_index' => ['status'],
            'audit_logs_category_timestamp_index' => ['category', 'timestamp_utc'],
        ]);

        $this->ensureIndexes('events', [
            'events_event_date_index' => ['event_date'],
            'events_is_active_index' => ['is_active'],
            'events_active_event_date_index' => ['is_active', 'event_date'],
        ]);

        $this->ensureIndexes('resources', [
            'resources_is_active_index' => ['is_active'],
            'resources_category_index' => ['category'],
            'resources_active_sort_order_index' => ['is_active', 'sort_order'],
        ]);

        $this->ensureIndexes('church_feed_items', [
            'church_feed_items_published_at_index' => ['published_at'],
            'church_feed_items_slug_published_index' => ['church_slug', 'published_at'],
        ]);

        $this->ensureIndexes('event_rsvps', [
            'event_rsvps_email_index' => ['email'],
            'event_rsvps_created_at_index' => ['created_at'],
        ]);

        $this->ensureIndexes('portal_documents', [
            'portal_documents_status_index' => ['status'],
            'portal_documents_created_at_index' => ['created_at'],
        ]);

        $this->ensureIndexes('purchase_proposals', [
            'purchase_proposals_status_index' => ['status'],
            'purchase_proposals_created_at_index' => ['created_at'],
        ]);

        $this->ensureIndexes('vendors', [
            'vendors_status_index' => ['status'],
            'vendors_is_active_index' => ['is_active'],
        ]);

        $this->ensureIndexes('portal_alerts', [
            'portal_alerts_severity_index' => ['severity'],
            'portal_alerts_dispatched_at_index' => ['dispatched_at'],
            'portal_alerts_created_at_index' => ['created_at'],
        ]);

        $this->ensureIndexes('board_resolutions', [
            'board_resolutions_status_index' => ['status'],
        ]);

        $this->ensureIndexes('admins', [
            'admins_is_active_index' => ['is_active'],
            'admins_last_login_at_index' => ['last_login_at'],
        ]);
    }

    public function down(): void
    {
        foreach ([
            'users' => [
                'users_role_index',
                'users_is_active_index',
                'users_enrollment_status_index',
                'users_last_login_at_index',
                'users_role_is_active_index',
            ],
            'applications' => [
                'applications_status_index',
                'applications_role_index',
                'applications_created_at_index',
                'applications_email_index',
                'applications_status_created_at_index',
            ],
            'contact_messages' => [
                'contact_messages_status_index',
                'contact_messages_created_at_index',
                'contact_messages_email_index',
            ],
            'donations' => [
                'donations_status_index',
                'donations_created_at_index',
                'donations_email_index',
                'donations_status_created_at_index',
            ],
            'audit_logs' => [
                'audit_logs_timestamp_utc_index',
                'audit_logs_category_index',
                'audit_logs_status_index',
                'audit_logs_category_timestamp_index',
            ],
            'events' => [
                'events_event_date_index',
                'events_is_active_index',
                'events_active_event_date_index',
            ],
            'resources' => [
                'resources_is_active_index',
                'resources_category_index',
                'resources_active_sort_order_index',
            ],
            'church_feed_items' => [
                'church_feed_items_published_at_index',
                'church_feed_items_slug_published_index',
            ],
            'event_rsvps' => [
                'event_rsvps_email_index',
                'event_rsvps_created_at_index',
            ],
            'portal_documents' => [
                'portal_documents_status_index',
                'portal_documents_created_at_index',
            ],
            'purchase_proposals' => [
                'purchase_proposals_status_index',
                'purchase_proposals_created_at_index',
            ],
            'vendors' => [
                'vendors_status_index',
                'vendors_is_active_index',
            ],
            'portal_alerts' => [
                'portal_alerts_severity_index',
                'portal_alerts_dispatched_at_index',
                'portal_alerts_created_at_index',
            ],
            'board_resolutions' => [
                'board_resolutions_status_index',
            ],
            'admins' => [
                'admins_is_active_index',
                'admins_last_login_at_index',
            ],
        ] as $table => $indexes) {
            $this->dropNamedIndexes($table, $indexes);
        }
    }

    /**
     * @param  array<string, list<string>>  $indexes
     */
    private function ensureIndexes(string $table, array $indexes): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }

        $existing = $this->existingIndexNames($table);
        $columns = Schema::getColumnListing($table);

        Schema::table($table, function (Blueprint $blueprint) use ($indexes, $existing, $columns) {
            foreach ($indexes as $name => $cols) {
                if (in_array($name, $existing, true)) {
                    continue;
                }

                foreach ($cols as $col) {
                    if (! in_array($col, $columns, true)) {
                        continue 2;
                    }
                }

                $blueprint->index($cols, $name);
            }
        });
    }

    /**
     * @param  list<string>  $names
     */
    private function dropNamedIndexes(string $table, array $names): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }

        $existing = $this->existingIndexNames($table);

        Schema::table($table, function (Blueprint $blueprint) use ($names, $existing) {
            foreach ($names as $name) {
                if (in_array($name, $existing, true)) {
                    $blueprint->dropIndex($name);
                }
            }
        });
    }

    /**
     * @return list<string>
     */
    private function existingIndexNames(string $table): array
    {
        try {
            return collect(Schema::getIndexes($table))
                ->pluck('name')
                ->filter()
                ->unique()
                ->values()
                ->all();
        } catch (\Throwable) {
            return [];
        }
    }
};
