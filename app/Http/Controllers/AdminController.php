<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Project;
use App\Models\Query;
use App\Models\SiteSetting;
use App\Models\Subscriber;
use App\Models\TeamMember;
use App\Models\UpcomingTask;
use App\Models\VendorApplication;
use App\Services\GoogleSheetSyncService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            return view('admin.login');
        }

        $settings = SiteSetting::allAsArray();
        $projects = Project::with('tasks')->latest()->get();
        $tasks = UpcomingTask::with('project')->latest()->get();
        $teamMembers = TeamMember::orderBy('type')->orderBy('sort_order')->get();
        $vendors = VendorApplication::latest()->get();
        $queries = Query::latest()->get();
        $feedbacks = Feedback::latest()->get();
        $subscribers = Subscriber::latest()->get();

        // Discover available images in Img/ and public/img/
        $availableImages = [];
        foreach ([base_path('Img'), public_path('img')] as $dir) {
            if (is_dir($dir)) {
                foreach (scandir($dir) as $file) {
                    if ($file !== '.' && $file !== '..' && preg_match('/\.(jpe?g|png|gif|webp|jfif|svg)$/i', $file)) {
                        $availableImages[$file] = $file;
                    }
                }
            }
        }
        $availableImages = array_values($availableImages);

        $stats = [
            'projects' => $projects->count(),
            'tasks' => $tasks->count(),
            'vendors_pending' => $vendors->where('status', 'pending')->count(),
            'vendors_total' => $vendors->count(),
            'queries_pending' => $queries->where('status', 'pending')->count(),
            'queries_resolved' => $queries->whereIn('status', ['answered', 'resolved'])->count(),
            'team' => $teamMembers->count(),
            'feedbacks' => $feedbacks->count(),
            'subscribers' => $subscribers->count(),
        ];

        return view('admin.dashboard', compact(
            'settings',
            'projects',
            'tasks',
            'teamMembers',
            'vendors',
            'queries',
            'feedbacks',
            'subscribers',
            'availableImages',
            'stats'
        ));
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            if (!Auth::user()->is_admin) {
                Auth::logout();
                return back()->withErrors(['email' => 'This account does not have admin access.'])->withInput();
            }
            $request->session()->regenerate();
            return redirect()->route('admin.index')->with('success', 'Welcome back to the Admin Control Center!');
        }

        return back()->withErrors(['email' => 'Invalid email or password. Use admin@gmail.com / admin.'])->withInput();
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.index')->with('success', 'Logged out safely.');
    }

    private function ensureAdmin(): void
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            abort(403, 'Unauthorized');
        }
    }

    // --- Projects ---
    public function storeProject(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:2000'],
            'status' => ['required', 'in:available,upcoming,in_progress,completed'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date'],
            'deadline' => ['required', 'date'],
            'whatsapp_group_link' => ['nullable', 'string', 'max:500'],
            'community_name' => ['nullable', 'string', 'max:120'],
            'positions_info' => ['nullable', 'string', 'max:120'],
            'is_featured' => ['nullable', 'boolean'],
        ]);
        $data['is_featured'] = $request->boolean('is_featured');
        Project::create($data);

        return redirect()->to(route('admin.index') . '#projects')->with('success', 'Project created successfully.');
    }

    public function updateProject(Request $request, Project $project): RedirectResponse
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:2000'],
            'status' => ['required', 'in:available,upcoming,in_progress,completed'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date'],
            'deadline' => ['required', 'date'],
            'whatsapp_group_link' => ['nullable', 'string', 'max:500'],
            'community_name' => ['nullable', 'string', 'max:120'],
            'positions_info' => ['nullable', 'string', 'max:120'],
        ]);
        $data['is_featured'] = $request->boolean('is_featured');
        $project->update($data);

        return redirect()->to(route('admin.index') . '#projects')->with('success', 'Project updated successfully.');
    }

    public function deleteProject(Project $project): RedirectResponse
    {
        $this->ensureAdmin();
        $project->delete();
        return redirect()->to(route('admin.index') . '#projects')->with('success', 'Project deleted.');
    }

    // --- Upcoming Tasks ---
    public function storeTask(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'project_id' => ['nullable', 'exists:projects,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:1000'],
            'due_date' => ['nullable', 'date'],
            'priority' => ['required', 'in:low,medium,high'],
            'status' => ['required', 'in:upcoming,in_progress,completed'],
        ]);
        UpcomingTask::create($data);

        return redirect()->to(route('admin.index') . '#tasks')->with('success', 'Upcoming task added.');
    }

    public function updateTask(Request $request, UpcomingTask $task): RedirectResponse
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'status' => ['required', 'in:upcoming,in_progress,completed'],
            'priority' => ['required', 'in:low,medium,high'],
        ]);
        $task->update($data);

        return redirect()->to(route('admin.index') . '#tasks')->with('success', 'Task status updated.');
    }

    public function deleteTask(UpcomingTask $task): RedirectResponse
    {
        $this->ensureAdmin();
        $task->delete();
        return redirect()->to(route('admin.index') . '#tasks')->with('success', 'Task deleted.');
    }

    // --- Team & Trusted Team ---
    public function storeTeam(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'role' => ['required', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:300'],
            'type' => ['required', 'in:our_team,trusted_team'],
            'image_name' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $image = $data['image_name'] ?? null;
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            if (!is_dir(public_path('img'))) {
                mkdir(public_path('img'), 0755, true);
            }
            $file->move(public_path('img'), $filename);
            $image = $filename;
        }

        TeamMember::create([
            'name' => $data['name'],
            'role' => $data['role'],
            'bio' => $data['bio'] ?? null,
            'type' => $data['type'],
            'image' => $image ?: null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => true,
        ]);

        return redirect()->to(route('admin.index') . '#team')->with('success', 'Team member added.');
    }

    public function deleteTeam(TeamMember $team): RedirectResponse
    {
        $this->ensureAdmin();
        $team->delete();
        return redirect()->to(route('admin.index') . '#team')->with('success', 'Team member removed.');
    }

    // --- Vendor Applications ---
    public function updateVendor(Request $request, VendorApplication $vendor): RedirectResponse
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);
        $vendor->update($data);

        return redirect()->to(route('admin.index') . '#vendors')->with('success', 'Vendor application updated.');
    }

    public function deleteVendor(VendorApplication $vendor): RedirectResponse
    {
        $this->ensureAdmin();
        $vendor->delete();
        return redirect()->to(route('admin.index') . '#vendors')->with('success', 'Vendor application deleted.');
    }

    // --- Queries ---
    public function answerQuery(Request $request, Query $query): RedirectResponse
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'admin_answer' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:pending,answered,resolved'],
            'is_public' => ['nullable', 'boolean'],
        ]);
        $query->update([
            'admin_answer' => $data['admin_answer'],
            'status' => $data['status'],
            'is_public' => $request->boolean('is_public'),
        ]);

        return redirect()->to(route('admin.index') . '#queries')->with('success', 'Query response saved.');
    }

    public function deleteQuery(Query $query): RedirectResponse
    {
        $this->ensureAdmin();
        $query->delete();
        return redirect()->to(route('admin.index') . '#queries')->with('success', 'Query deleted.');
    }

    // --- Feedback ---
    public function toggleFeedback(Feedback $feedback): RedirectResponse
    {
        $this->ensureAdmin();
        $feedback->update(['is_approved' => !$feedback->is_approved]);
        return redirect()->to(route('admin.index') . '#feedbacks')->with('success', 'Feedback visibility updated.');
    }

    public function deleteFeedback(Feedback $feedback): RedirectResponse
    {
        $this->ensureAdmin();
        $feedback->delete();
        return redirect()->to(route('admin.index') . '#feedbacks')->with('success', 'Feedback deleted.');
    }

    // --- Subscribers ---
    public function deleteSubscriber(Subscriber $subscriber): RedirectResponse
    {
        $this->ensureAdmin();
        $subscriber->delete();
        return redirect()->to(route('admin.index') . '#subscribers')->with('success', 'Subscriber removed.');
    }

    public function exportSubscribers()
    {
        $this->ensureAdmin();
        $rows = Subscriber::latest()->get(['id', 'email', 'mobile', 'created_at']);
        $csv = "ID,Email,Mobile,Subscribed At\n";
        foreach ($rows as $row) {
            $csv .= "{$row->id},\"{$row->email}\",\"{$row->mobile}\",\"{$row->created_at}\"\n";
        }
        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="subscribers.csv"',
        ]);
    }

    // --- Site Settings & Web Updates ---
    public function updateSettings(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        $keys = [
            'site_name',
            'brand_subtitle',
            'ticker_text',
            'whatsapp_number',
            'instagram_handle',
            'support_email',
            'footer_text',
            'testing_notice',
            'hero_slide_1_title',
            'hero_slide_1_desc',
            'hero_slide_2_title',
            'hero_slide_2_desc',
            'hero_slide_3_title',
            'hero_slide_3_desc',
            'google_sheet_webhook_url',
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                SiteSetting::updateOrCreate(['key' => $key], ['value' => (string) $request->input($key)]);
            }
        }

        if ($request->hasFile('logo_upload')) {
            $file = $request->file('logo_upload');
            $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            if (!is_dir(public_path('img'))) {
                mkdir(public_path('img'), 0755, true);
            }
            $file->move(public_path('img'), $filename);
            SiteSetting::updateOrCreate(['key' => 'logo_file'], ['value' => $filename]);
        }

        return redirect()->to(route('admin.index') . '#settings')->with('success', 'Website settings updated live!');
    }

    public function syncGoogleSheet(): RedirectResponse
    {
        $this->ensureAdmin();
        $result = GoogleSheetSyncService::syncFullDatabase();
        if ($result['ok']) {
            return redirect()->to(route('admin.index') . '#settings')->with('success', $result['message']);
        }
        return redirect()->to(route('admin.index') . '#settings')->withErrors(['sheet' => $result['message']]);
    }
}
