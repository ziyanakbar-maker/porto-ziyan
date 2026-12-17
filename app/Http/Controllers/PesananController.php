<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Throwable;

class PesananController extends Controller
{
    private string $baseUrl = 'https://emsifa.github.io/api-wilayah-indonesia/api';

    public function create(): View
    {
        $provinsi = [];
        $apiError = false;

        try {
            $res = Http::timeout(5)->get("{$this->baseUrl}/provinces.json");
            if ($res->successful() && is_array($res->json())) {
                $provinsi = $res->json();
            } else {
                $apiError = true;
            }
        } catch (Throwable) {
            $apiError = true;
        }

        return view('pesan', [
            'pribadi' => Profile::current(),
            'provinsi' => $provinsi,
            'apiError' => $apiError,
        ]);
    }

    public function kota(string $idProvinsi): JsonResponse
    {
        if (! preg_match('/^\d+$/', $idProvinsi)) {
            return response()->json([]);
        }

        try {
            $res = Http::timeout(5)->get("{$this->baseUrl}/regencies/{$idProvinsi}.json");

            return response()->json(
                $res->successful() && is_array($res->json()) ? $res->json() : []
            );
        } catch (Throwable) {
            return response()->json([]);
        }
    }
}
