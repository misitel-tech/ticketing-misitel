<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class LocationController extends Controller
{
    private const CACHE_TTL = 3600; // 1 hour
    
    /**
     * Get all unique provinsi from active vendors
     */
    public function getProvinsi(): JsonResponse
    {
        $provinsi = Cache::remember('vendor_provinsi', self::CACHE_TTL, function () {
            return Vendor::query()
                ->where('is_active', true)
                ->whereNotNull('provinsi')
                ->distinct()
                ->orderBy('provinsi')
                ->pluck('provinsi')
                ->values()
                ->toArray();
        });

        return response()->json($provinsi);
    }

    /**
     * Get kota by provinsi from active vendors
     */
    public function getKota(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'provinsi' => 'required|string|max:100'
        ]);

        $provinsi = $validated['provinsi'];
        
        $kota = Cache::remember("vendor_kota_{$provinsi}", self::CACHE_TTL, function () use ($provinsi) {
            return Vendor::query()
                ->where('is_active', true)
                ->where('provinsi', $provinsi)
                ->whereNotNull('kota')
                ->distinct()
                ->orderBy('kota')
                ->pluck('kota')
                ->values()
                ->toArray();
        });

        return response()->json($kota);
    }

    /**
     * Get vendors filtered by location
     */
    public function getVendorsByLocation(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'provinsi' => 'nullable|string|max:100',
            'kota' => 'nullable|string|max:100'
        ]);

        $vendors = Vendor::query()
            ->where('is_active', true)
            ->when($validated['provinsi'] ?? null, fn($query, $provinsi) => $query->where('provinsi', $provinsi))
            ->when($validated['kota'] ?? null, fn($query, $kota) => $query->where('kota', $kota))
            ->select(['id', 'name', 'address', 'phone', 'provinsi', 'kota', 'kecamatan'])
            ->orderBy('name')
            ->get();

        return response()->json($vendors);
    }
}