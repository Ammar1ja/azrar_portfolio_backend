<?php

namespace Database\Seeders;

use App\Models\House;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Admin user for the back-office portal ----
        User::updateOrCreate(
            ['email' => 'azrarmedia@gmail.com'],
            [
                'name' => 'Azrar Admin',
                'password' => Hash::make('Ahmed1ja@'),
            ],
        );

        // ---- Hub / landing page text ----
        Setting::put('hub_eyebrow', 'Azrar · Selected Work');
        Setting::put('hub_title_html', 'Two houses,<br>one <em>standard</em>.');
        Setting::put('hub_sub', 'A curated hub for sharing selected work with clients. Choose a house to begin.');
        Setting::put('footer_text', '© AZRAR · CONFIDENTIAL — FOR INVITED CLIENTS ONLY');

        // Seed content only once.
        if (House::count() > 0) {
            return;
        }

        $studio = House::create([
            'id' => 'studio',
            'name' => 'Azrar Studio',
            'eyebrow' => 'Azrar Studio · Creative',
            'intro' => 'Animation, film, and immersive web experiences crafted frame by frame.',
            'sort_order' => 1,
        ]);

        $solutions = House::create([
            'id' => 'solutions',
            'name' => 'Azrar Solutions',
            'eyebrow' => 'Azrar Solutions · Technology',
            'intro' => 'AI, ERP, VR, and digital transformation built for the next decade.',
            'sort_order' => 2,
        ]);

        $vid = 'https://player.vimeo.com/video/76979871?title=0&byline=0&portrait=0';

        // ---------- STUDIO ----------
        $s = $this->service($studio, 'Immersive Web', 'Scroll-driven, cinematic WebGL experiences.', 1);
        $this->project($s, [
            'title' => 'Jordan Undersea', 'tag' => 'Immersive Web', 'category' => 'Scroll-driven WebGL', 'year' => '2026',
            'descr' => 'A frame-scrubbed dive through the Red Sea off Aqaba.',
            'lead' => 'A canvas-based frame-sequence experience that lets visitors scroll beneath the surface of the Red Sea, built on real footage shot in Aqaba.',
            'img' => 'https://images.unsplash.com/photo-1518837695005-2083093ee35b?w=1200&q=80', 'video' => $vid, 'url' => 'https://azrarmedia.com', 'sort_order' => 1,
        ]);
        $this->project($s, [
            'title' => 'Matrix Drinks', 'tag' => 'Immersive Web', 'category' => 'Energy Drink Launch', 'year' => '2025',
            'descr' => 'An eight-section scroll narrative for an energy drink brand.',
            'lead' => 'A high-velocity Three.js scroll story spanning eight sections, choreographed to introduce a new energy drink with kinetic motion and bold type.',
            'img' => 'https://images.unsplash.com/photo-1622543925917-763c34d1a86e?w=1200&q=80', 'video' => $vid, 'url' => 'https://azrarmedia.com', 'sort_order' => 2,
        ]);
        $this->project($s, [
            'title' => 'Aqaba Marine Reserve', 'tag' => 'Immersive Web', 'category' => 'Awareness Experience', 'year' => '2025',
            'descr' => 'Real video layered with WebGL particles.',
            'lead' => 'An environmental awareness site that composites live reef footage with WebGL particle systems to make conservation feel tangible.',
            'img' => 'https://images.unsplash.com/photo-1546026423-cc4642628d2b?w=1200&q=80', 'video' => $vid, 'url' => 'https://azrarmedia.com', 'sort_order' => 3,
        ]);

        $s = $this->service($studio, 'Film & Brand Films', 'Cinematic identity and brand films.', 2);
        $this->project($s, [
            'title' => 'Medical Care Alliance', 'tag' => 'Brand Film', 'category' => 'Identity Film', 'year' => '2025',
            'descr' => 'A bilingual brand identity film for a prosthetics provider.',
            'lead' => 'A cinematic brand film developed end to end — bilingual shooting script, storyboard, and reference mapping.',
            'img' => 'https://images.unsplash.com/photo-1631815588090-d4bfec5b1ccb?w=1200&q=80', 'video' => $vid, 'url' => 'https://azrarmedia.com', 'sort_order' => 1,
        ]);

        $this->service($studio, 'Animation & Motion', '2D/3D animation, VFX, motion graphics.', 3);

        $s = $this->service($studio, 'E-commerce & 3D', 'Interactive product experiences and stores.', 4);
        $this->project($s, [
            'title' => 'SEAcare Studio', 'tag' => 'E-commerce · 3D', 'category' => 'Dead Sea Skincare', 'year' => '2024',
            'descr' => 'A full store with an interactive 3D product studio.',
            'lead' => 'An e-commerce experience pairing a polished storefront with a real-time 3D product studio for a Dead Sea skincare brand.',
            'img' => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=1200&q=80', 'video' => $vid, 'url' => 'https://azrarmedia.com', 'sort_order' => 1,
        ]);

        // ---------- SOLUTIONS ----------
        $s = $this->service($solutions, 'VR Training', 'Immersive safety and skills simulations.', 1);
        $this->project($s, [
            'title' => 'NWC Safety Training', 'tag' => 'VR Simulation', 'category' => 'Confined Space Training', 'year' => '2024',
            'descr' => 'A VR confined-space safety simulation with a holographic HUD.',
            'lead' => 'A VR training simulation interface — holographic HUD overlays composited onto real VR captures — produced for the National Water Company.',
            'img' => 'https://images.unsplash.com/photo-1593508512255-86ab42a8e620?w=1200&q=80', 'video' => $vid, 'url' => 'https://azrarsolutions.com', 'sort_order' => 1,
        ]);
        $this->service($solutions, 'Applied AI', 'Practical AI tools and automation.', 2);
        $this->service($solutions, 'ERP', 'Enterprise resource planning systems.', 3);
        $this->service($solutions, 'Digital Transformation', 'End-to-end modernization programs.', 4);
    }

    private function service(House $house, string $title, string $descr, int $order): Service
    {
        return $house->services()->create([
            'title' => $title,
            'descr' => $descr,
            'sort_order' => $order,
        ]);
    }

    private function project(Service $service, array $data): Project
    {
        return $service->projects()->create($data);
    }
}
