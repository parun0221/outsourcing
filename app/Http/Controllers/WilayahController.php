<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WilayahController extends Controller
{
    // Ambil daftar provinsi
    public function getProvinces()
    {
        $response = Http::get('https://emsifa.github.io/api-wilayah-indonesia/api/provinces.json');

        if ($response->successful()) {
            return response()->json($response->json());
        }

        return response()->json(['error' => 'Gagal mengambil data provinsi'], 500);
    }

    // Ambil daftar kabupaten/kota berdasarkan provinsi
    public function getRegencies($provinceId)
    {
        $url = "https://emsifa.github.io/api-wilayah-indonesia/api/regencies/{$provinceId}.json";
        $response = Http::get($url);

        if ($response->successful()) {
            return response()->json($response->json());
        }

        return response()->json(['error' => 'Gagal mengambil data kabupaten/kota'], 500);
    }
}
