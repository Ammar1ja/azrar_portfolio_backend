<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\House;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $houses = House::with('services.projects')
            ->orderBy('sort_order')->orderBy('id')->get();

        $settings = [
            'hub_eyebrow' => Setting::get('hub_eyebrow'),
            'hub_title_html' => Setting::get('hub_title_html'),
            'hub_sub' => Setting::get('hub_sub'),
            'footer_text' => Setting::get('footer_text'),
        ];

        return view('admin.dashboard', compact('houses', 'settings'));
    }

    public function saveText(Request $request)
    {
        $data = $request->validate([
            'hub_eyebrow' => ['nullable', 'string', 'max:255'],
            'hub_title_html' => ['nullable', 'string', 'max:500'],
            'hub_sub' => ['nullable', 'string', 'max:1000'],
            'footer_text' => ['nullable', 'string', 'max:500'],
        ]);

        foreach ($data as $key => $value) {
            Setting::put($key, trim((string) $value));
        }

        return back()->with('status', 'Main page text saved.');
    }

    public function saveHouse(Request $request, House $house)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'eyebrow' => ['required', 'string', 'max:160'],
            'intro' => ['required', 'string'],
        ]);

        $house->update($data);

        return back()->with('status', 'House description saved.');
    }

    public function addService(Request $request, House $house)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'descr' => ['nullable', 'string', 'max:400'],
        ]);

        $house->services()->create([
            'title' => $data['title'],
            'descr' => $data['descr'] ?? '',
            'sort_order' => ((int) $house->services()->max('sort_order')) + 1,
        ]);

        return back()->with('status', 'Service added.');
    }

    public function editService(Request $request, Service $service)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'descr' => ['nullable', 'string', 'max:400'],
        ]);

        $service->update(['title' => $data['title'], 'descr' => $data['descr'] ?? '']);

        return back()->with('status', 'Service updated.');
    }

    public function deleteService(Service $service)
    {
        $service->delete();

        return back()->with('status', 'Service deleted (and its projects).');
    }

    public function addProject(Request $request, Service $service)
    {
        $data = $this->validateProject($request);
        $data['img'] = $this->storeUpload($request) ?? '';
        $data['service_id'] = $service->id;
        $data['sort_order'] = ((int) $service->projects()->max('sort_order')) + 1;

        Project::create($data);

        return back()->with('status', 'Project added.');
    }

    public function editProject(Request $request, Project $project)
    {
        $data = $this->validateProject($request);

        if ($img = $this->storeUpload($request)) {
            // Remove the previous local upload, if any.
            if ($project->img && ! str_starts_with($project->img, 'http')) {
                Storage::disk('public')->delete($project->img);
            }
            $data['img'] = $img;
        }

        $project->update($data);

        return back()->with('status', 'Project updated.');
    }

    public function deleteProject(Project $project)
    {
        if ($project->img && ! str_starts_with($project->img, 'http')) {
            Storage::disk('public')->delete($project->img);
        }
        $project->delete();

        return back()->with('status', 'Project deleted.');
    }

    private function validateProject(Request $request): array
    {
        $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'tag' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:160'],
            'year' => ['nullable', 'string', 'max:12'],
            'descr' => ['nullable', 'string', 'max:600'],
            'lead' => ['nullable', 'string'],
            'video' => ['nullable', 'string', 'max:400'],
            'url' => ['nullable', 'string', 'max:400'],
            'image' => ['nullable', 'image', 'max:6144'],
        ]);

        // Only real columns, with nulls coalesced to '' (columns are NOT NULL).
        $fields = ['title', 'tag', 'category', 'year', 'descr', 'lead', 'video', 'url'];
        $out = [];
        foreach ($fields as $f) {
            $out[$f] = trim((string) $request->input($f, ''));
        }

        return $out;
    }

    private function storeUpload(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        // storage/app/public/uploads/...  (served via /storage symlink)
        return $request->file('image')->store('uploads', 'public');
    }
}
