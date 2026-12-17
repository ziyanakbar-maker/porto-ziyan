<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Throwable;

class PortfolioController extends Controller
{
    public function home(): View
    {
        $pribadi = Profile::current();
        $portofolio = Project::query()->ordered()->get();
        $featured = $portofolio->where('is_featured', true)->values();
        $pendidikan = Education::query()->ordered()->get();
        $spesialisasi = Skill::query()->category('spesialisasi')->ordered()->get();
        $metodologi = Skill::query()->category('metodologi')->ordered()->get();
        $pengalaman = Experience::query()->ordered()->get();

        $suhu = null;
        $kecepatanAngin = null;

        try {
            $res = Http::timeout(5)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => -6.21,
                'longitude' => 106.85,
                'current' => 'temperature_2m,wind_speed_10m',
            ]);

            if ($res->successful()) {
                $suhu = $res->json('current.temperature_2m');
                $kecepatanAngin = $res->json('current.wind_speed_10m');
            }
        } catch (Throwable) {
            $suhu = null;
            $kecepatanAngin = null;
        }

        return view('portfolio.home', [
            'pribadi' => $pribadi,
            'portofolio' => $portofolio,
            'featured' => $featured,
            'pendidikan' => $pendidikan,
            'spesialisasi' => $spesialisasi,
            'metodologi' => $metodologi,
            'pengalaman' => $pengalaman,
            'suhu' => $suhu,
            'kecepatanAngin' => $kecepatanAngin,
        ]);
    }

    public function projects(): View
    {
        return view('portfolio.projects', [
            'pribadi' => Profile::current(),
            'portofolio' => Project::query()->ordered()->get(),
        ]);
    }
}
