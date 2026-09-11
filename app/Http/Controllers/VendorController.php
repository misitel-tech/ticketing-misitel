<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVendorRequest;
use App\Http\Requests\UpdateVendorRequest;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $vendors = Vendor::query()
            ->when($request->query('search'), fn ($q, $search) => 
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
            )
            ->when($request->query('provinsi'), fn ($q, $provinsi) => $q->where('provinsi', $provinsi))
            ->when($request->query('kota'), fn ($q, $kota) => $q->where('kota', $kota))
            ->when($request->has('active'), fn ($q) => $q->where('is_active', true))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        // Get unique provinsi dan kota untuk dropdown filter
        $provinsiList = Vendor::query()->distinct()->pluck('provinsi')->filter()->sort()->values();
        $kotaList = Vendor::query()->distinct()->pluck('kota')->filter()->sort()->values();

        return view('vendors.index', compact('vendors', 'provinsiList', 'kotaList'));
    }

    public function create()
    {
        return view('vendors.create');
    }

    public function store(StoreVendorRequest $request)
    {
        Vendor::create($request->validated());

        return redirect()->route('vendors.index')
            ->with('success', 'Vendor berhasil ditambahkan.');
    }

    public function show(Vendor $vendor)
    {
        $vendor->load('vendorProcesses.ticket');
        return view('vendors.show', compact('vendor'));
    }

    public function edit(Vendor $vendor)
    {
        return view('vendors.edit', compact('vendor'));
    }

    public function update(UpdateVendorRequest $request, Vendor $vendor)
    {
        $vendor->update($request->validated());

        return redirect()->route('vendors.show', $vendor)
            ->with('success', 'Vendor berhasil diupdate.');
    }

    public function destroy(Vendor $vendor)
    {
        DB::transaction(function () use ($vendor) {
            // Update vendor processes to keep vendor_name and vendor_address
            $vendor->vendorProcesses()->update([
                'vendor_name' => $vendor->name,
                'vendor_address' => $vendor->address,
            ]);

            $vendor->delete();
        });

        return redirect()->route('vendors.index')
            ->with('success', 'Vendor berhasil dihapus.');
    }

    public function search(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:1|max:100'
        ]);
        
        $query = $request->input('q');
        
        $vendors = Vendor::query()
            ->where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('phone', 'like', "%{$query}%");
            })
            ->limit(10)
            ->get(['id', 'name', 'address', 'phone']);

        return response()->json($vendors);
    }
}