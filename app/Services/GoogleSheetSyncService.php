<?php

namespace App\Services;

use App\Models\Feedback;
use App\Models\Project;
use App\Models\Query;
use App\Models\SiteSetting;
use App\Models\Subscriber;
use App\Models\TeamMember;
use App\Models\UpcomingTask;
use App\Models\VendorApplication;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleSheetSyncService
{
    public static function getWebhookUrl(): ?string
    {
        $url = SiteSetting::getValue('google_sheet_webhook_url');
        return $url ? trim($url) : null;
    }

    public static function syncFullDatabase(): array
    {
        $url = self::getWebhookUrl();
        if (!$url) {
            return ['ok' => false, 'message' => 'Google Sheet Web App URL is not configured yet in Settings.'];
        }

        $data = [
            'Projects' => Project::orderBy('id')->get()->map(fn ($p) => [
                $p->id,
                $p->title,
                $p->category,
                $p->status,
                optional($p->start_date)->format('Y-m-d'),
                optional($p->end_date)->format('Y-m-d'),
                optional($p->deadline)->format('Y-m-d'),
                $p->whatsapp_group_link,
                $p->community_name,
                $p->positions_info,
                $p->description,
                optional($p->updated_at)->toDateTimeString(),
            ])->values()->all(),

            'UpcomingTasks' => UpcomingTask::orderBy('id')->get()->map(fn ($t) => [
                $t->id,
                $t->project_id,
                $t->title,
                optional($t->due_date)->format('Y-m-d'),
                $t->priority,
                $t->status,
                $t->description,
                optional($t->updated_at)->toDateTimeString(),
            ])->values()->all(),

            'TeamMembers' => TeamMember::orderBy('id')->get()->map(fn ($m) => [
                $m->id,
                $m->name,
                $m->role,
                $m->type,
                $m->image,
                $m->bio,
                $m->sort_order,
                $m->is_active ? 'Yes' : 'No',
                optional($m->updated_at)->toDateTimeString(),
            ])->values()->all(),

            'VendorApplications' => VendorApplication::orderBy('id')->get()->map(fn ($v) => [
                $v->id,
                $v->name,
                $v->email,
                $v->whatsapp,
                $v->experience,
                $v->team_size,
                $v->skills,
                $v->message,
                $v->status,
                $v->admin_note,
                optional($v->created_at)->toDateTimeString(),
            ])->values()->all(),

            'Queries' => Query::orderBy('id')->get()->map(fn ($q) => [
                $q->id,
                $q->name,
                $q->contact,
                $q->project_name,
                $q->question,
                $q->admin_answer,
                $q->status,
                $q->is_public ? 'Yes' : 'No',
                optional($q->created_at)->toDateTimeString(),
            ])->values()->all(),

            'Feedbacks' => Feedback::orderBy('id')->get()->map(fn ($f) => [
                $f->id,
                $f->name,
                $f->role,
                $f->rating,
                $f->message,
                $f->is_approved ? 'Yes' : 'No',
                optional($f->created_at)->toDateTimeString(),
            ])->values()->all(),

            'Subscribers' => Subscriber::orderBy('id')->get()->map(fn ($s) => [
                $s->id,
                $s->email,
                $s->mobile,
                optional($s->created_at)->toDateTimeString(),
            ])->values()->all(),

            'SiteSettings' => SiteSetting::orderBy('id')->get()->map(fn ($s) => [
                $s->key,
                $s->value,
                optional($s->updated_at)->toDateTimeString(),
            ])->values()->all(),
        ];

        try {
            $response = Http::timeout(10)->post($url, [
                'action' => 'full_sync',
                'data' => $data,
            ]);

            if ($response->successful()) {
                $json = $response->json();
                if (is_array($json) && ($json['status'] ?? '') === 'ok') {
                    return ['ok' => true, 'message' => 'Full database synced to Google Sheet successfully!'];
                }
                if (str_contains($response->body(), 'accounts.google.com')) {
                    return ['ok' => false, 'message' => 'Google Apps Script requires login. In Apps Script -> Deploy -> Manage deployments -> set "Who has access" to "Anyone".'];
                }
                return ['ok' => false, 'message' => 'Unexpected response from Google Apps Script.'];
            }

            return ['ok' => false, 'message' => 'Google Sheet responded with HTTP ' . $response->status()];
        } catch (\Throwable $e) {
            Log::warning('Google Sheet full sync failed: ' . $e->getMessage());
            return ['ok' => false, 'message' => 'Sync failed: ' . $e->getMessage()];
        }
    }

    public static function appendRow(string $sheet, array $row): void
    {
        $url = self::getWebhookUrl();
        if (!$url) {
            return;
        }

        try {
            Http::timeout(5)->post($url, [
                'action' => 'append_row',
                'sheet' => $sheet,
                'row' => $row,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Google Sheet append failed: ' . $e->getMessage());
        }
    }
}
