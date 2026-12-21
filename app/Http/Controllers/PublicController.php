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
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;

class PublicController extends Controller
{
    private function sharedData(): array
    {
        $settings = SiteSetting::allAsArray();
        $projects = Project::orderByRaw("CASE status WHEN 'available' THEN 1 WHEN 'in_progress' THEN 2 WHEN 'upcoming' THEN 3 ELSE 4 END")->orderBy('deadline')->get();
        $activeProjects = $projects->whereIn('status', ['available', 'in_progress']);
        $nearestDeadline = $activeProjects->sortBy('deadline')->first();

        $stats = [
            'available_projects' => $projects->where('status', 'available')->count(),
            'total_projects' => $projects->count(),
            'upcoming_tasks' => UpcomingTask::whereIn('status', ['upcoming', 'in_progress'])->count(),
            'team_count' => TeamMember::where('is_active', true)->count(),
            'resolved_queries' => Query::whereIn('status', ['answered', 'resolved'])->count(),
            'nearest_days_left' => $nearestDeadline ? $nearestDeadline->days_left : 0,
            'subscribers' => Subscriber::count(),
        ];

        $notifications = [
            'projects' => $projects->take(3),
            'tasks' => UpcomingTask::latest()->take(3)->get(),
            'queries' => Query::whereIn('status', ['answered', 'resolved'])->latest()->take(2)->get(),
        ];

        return compact('settings', 'stats', 'notifications');
    }

    public function index(): View
    {
        $data = $this->sharedData();
        $data['featuredProjects'] = Project::orderByDesc('is_featured')->latest()->take(3)->get();
        $data['trustedTeam'] = TeamMember::where('type', 'trusted_team')->where('is_active', true)->orderBy('sort_order')->get();
        return view('home', $data);
    }

    public function projects(): View
    {
        $data = $this->sharedData();
        $data['projects'] = Project::with('tasks')
            ->orderByRaw("CASE status WHEN 'available' THEN 1 WHEN 'in_progress' THEN 2 WHEN 'upcoming' THEN 3 ELSE 4 END")
            ->orderBy('deadline')
            ->get();
        return view('pages.projects', $data);
    }

    public function tasks(): View
    {
        $data = $this->sharedData();
        $data['upcomingTasks'] = UpcomingTask::with('project')
            ->orderByRaw("CASE status WHEN 'in_progress' THEN 1 WHEN 'upcoming' THEN 2 ELSE 3 END")
            ->orderBy('due_date')
            ->get();
        return view('pages.tasks', $data);
    }

    public function team(): View
    {
        $data = $this->sharedData();
        $data['ourTeam'] = TeamMember::where('type', 'our_team')->where('is_active', true)->orderBy('sort_order')->get();
        $data['trustedTeam'] = TeamMember::where('type', 'trusted_team')->where('is_active', true)->orderBy('sort_order')->get();
        return view('pages.team', $data);
    }

    public function vendor(): View
    {
        $data = $this->sharedData();
        return view('pages.vendor', $data);
    }

    public function support(): View
    {
        $data = $this->sharedData();
        $data['projects'] = Project::orderBy('title')->get();
        $data['queries'] = Query::where('is_public', true)->latest()->take(20)->get();
        $data['feedbacks'] = Feedback::where('is_approved', true)->latest()->take(20)->get();
        return view('pages.support', $data);
    }

    public function storeVendor(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'experience' => ['required', 'string', 'max:120'],
            'team_size' => ['required', 'string', 'max:60'],
            'skills' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $vendor = VendorApplication::create($validated);
        GoogleSheetSyncService::appendRow('VendorApplications', [
            $vendor->id, $vendor->name, $vendor->email, $vendor->whatsapp,
            $vendor->experience, $vendor->team_size, $vendor->skills, $vendor->message,
            $vendor->status, $vendor->admin_note, optional($vendor->created_at)->toDateTimeString(),
        ]);

        return redirect()->route('vendor.index')
            ->with('vendor_success', 'Thank you! Your vendor application has been submitted. Our admin team will review it and reach out on WhatsApp.');
    }

    public function checkVendorStatus(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if ($q === '') {
            return response()->json(['found' => false, 'message' => 'Please enter your email or WhatsApp number.']);
        }

        $application = VendorApplication::where('email', 'like', '%' . $q . '%')
            ->orWhere('whatsapp', 'like', '%' . $q . '%')
            ->latest()
            ->first();

        if (!$application) {
            return response()->json(['found' => false, 'message' => 'No vendor application found matching that email or WhatsApp number.']);
        }

        return response()->json([
            'found' => true,
            'name' => $application->name,
            'status' => ucfirst($application->status),
            'team_size' => $application->team_size,
            'admin_note' => $application->admin_note,
            'submitted_at' => $application->created_at->format('d M Y'),
        ]);
    }

    public function storeQuery(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'contact' => ['required', 'string', 'max:120'],
            'project_name' => ['nullable', 'string', 'max:180'],
            'question' => ['required', 'string', 'max:1500'],
        ]);

        $query = Query::create([
            'name' => $validated['name'],
            'contact' => $validated['contact'],
            'project_name' => $validated['project_name'] ?: 'General Inquiry',
            'question' => $validated['question'],
            'status' => 'pending',
            'is_public' => true,
        ]);
        GoogleSheetSyncService::appendRow('Queries', [
            $query->id, $query->name, $query->contact, $query->project_name,
            $query->question, $query->admin_answer, $query->status, 'Yes',
            optional($query->created_at)->toDateTimeString(),
        ]);

        return redirect()->route('support.index')
            ->with('query_success', 'Your query has been posted! An admin will answer and mark it resolved shortly.');
    }

    public function storeFeedback(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'role' => ['nullable', 'string', 'max:120'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $fb = Feedback::create([
            'name' => $validated['name'],
            'role' => $validated['role'] ?: 'Community Member',
            'rating' => $validated['rating'],
            'message' => $validated['message'],
            'is_approved' => true,
        ]);
        GoogleSheetSyncService::appendRow('Feedbacks', [
            $fb->id, $fb->name, $fb->role, $fb->rating, $fb->message, 'Yes',
            optional($fb->created_at)->toDateTimeString(),
        ]);

        return redirect()->route('support.index')
            ->with('feedback_success', 'Thank you for your feedback! It is now live on our feedback wall.');
    }

    public function storeSubscribe(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'mobile' => ['required', 'string', 'max:30'],
        ]);

        $sub = Subscriber::create($validated);
        GoogleSheetSyncService::appendRow('Subscribers', [
            $sub->id, $sub->email, $sub->mobile, optional($sub->created_at)->toDateTimeString(),
        ]);

        return back()->with('subscribe_success', 'Subscribed! You will receive upcoming project & task updates on your Email and WhatsApp.');
    }

    public function media(string $filename)
    {
        $safe = basename($filename);
        $candidates = [
            base_path('Img/' . $safe),
            public_path('img/' . $safe),
            base_path('img/' . $safe),
            base_path($safe),
        ];

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return Response::file($path, [
                    'Cache-Control' => 'no-cache, must-revalidate',
                ]);
            }
        }

        // Fallback to any Logo.* in Img/ or public/img/
        foreach ([base_path('Img'), public_path('img')] as $dir) {
            if (is_dir($dir)) {
                foreach (scandir($dir) as $f) {
                    if (preg_match('/^logo.*\.(jpe?g|png|webp|jfif|svg)$/i', $f) && is_file($dir . DIRECTORY_SEPARATOR . $f)) {
                        return Response::file($dir . DIRECTORY_SEPARATOR . $f, [
                            'Cache-Control' => 'no-cache, must-revalidate',
                        ]);
                    }
                }
            }
        }

        abort(404);
    }
}
