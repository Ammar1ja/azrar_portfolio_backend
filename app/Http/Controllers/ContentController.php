<?php

namespace App\Http\Controllers;

use App\Models\House;
use App\Models\Setting;

class ContentController extends Controller
{
    /**
     * Public, read-only site content. Mirrors the original api.php shape
     * so the front-end mapping stays simple.
     */
    public function index()
    {
        $hub = [
            'eyebrow' => Setting::get('hub_eyebrow', 'Azrar · Selected Work'),
            'title_html' => Setting::get('hub_title_html', 'Two houses,<br>one <em>standard</em>.'),
            'sub' => Setting::get('hub_sub', 'A curated hub for sharing selected work with clients.'),
            'footer' => Setting::get('footer_text', '© AZRAR'),
        ];

        $houses = [];
        $all = House::with('services.projects')
            ->orderBy('sort_order')->orderBy('id')->get();

        foreach ($all as $h) {
            $houses[$h->id] = [
                'id' => $h->id,
                'name' => $h->name,
                'eyebrow' => $h->eyebrow,
                'intro' => $h->intro,
                'services' => $h->services->map(fn ($s) => [
                    'id' => 'svc'.$s->id,
                    'title' => $s->title,
                    'desc' => $s->descr,
                    'projects' => $s->projects->map(fn ($p) => [
                        'title' => $p->title,
                        'tag' => $p->tag,
                        'category' => $p->category,
                        'year' => $p->year,
                        'desc' => $p->descr,
                        'lead' => $p->lead,
                        'img' => $this->imageUrl($p->img),
                        'video' => $p->video,
                        'url' => $p->url,
                    ])->all(),
                ])->all(),
            ];
        }

        return response()
            ->json(['hub' => $hub, 'houses' => $houses])
            ->header('Cache-Control', 'no-store');
    }

    /**
     * Full URLs (e.g. Unsplash) pass through unchanged. Uploaded files are
     * returned as an absolute URL under the backend's public path
     * (APP_URL + /storage/...) so they resolve correctly even though the
     * front-end is served from the domain root and the backend from /backend.
     */
    private function imageUrl(string $img): string
    {
        if ($img === '' || str_starts_with($img, 'http://') || str_starts_with($img, 'https://')) {
            return $img;
        }

        // Absolute URL built from APP_URL, e.g.
        // https://portfolio.azrarsolutions.com/backend/storage/<file>. The
        // front-end is served from the domain root, so a bare /storage/... path
        // would wrongly resolve there instead of under /backend.
        return asset('storage/'.ltrim($img, '/'));
    }
}
