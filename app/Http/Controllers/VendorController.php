<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $vendors = Vendor::when($request->query('search'), fn ($q, $search) => 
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
        $provinsiList = Vendor::distinct()->pluck('provinsi')->filter()->sort()->values();
        $kotaList = Vendor::distinct()->pluck('kota')->filter()->sort()->values();

        return view('vendors.index', compact('vendors', 'provinsiList', 'kotaList'));
    }

    public function create()
    {
        return view('vendors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:vendors'],
            'address' => ['required', 'string', 'max:1000'],
            'provinsi' => ['required', 'string', 'max:100'],
            'kota' => ['required', 'string', 'max:100'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'kode_pos' => ['nullable', 'string', 'max:10'],
            'phone' => ['required', 'string', 'max:20'],
            'is_active' => ['boolean'],
        ]);

        Vendor::create($validated);

        return redirect()->route('vendors.index')
            ->with('success', 'Vendor created successfully.');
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

    public function update(Request $request, Vendor $vendor)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:vendors,name,' . $vendor->id],
            'address' => ['required', 'string', 'max:1000'],
            'provinsi' => ['required', 'string', 'max:100'],
            'kota' => ['required', 'string', 'max:100'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'kode_pos' => ['nullable', 'string', 'max:10'],
            'phone' => ['required', 'string', 'max:20'],
            'is_active' => ['boolean'],
        ]);

        $vendor->update($validated);

        return redirect()->route('vendors.show', $vendor)
            ->with('success', 'Vendor updated successfully.');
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
            ->with('success', 'Vendor deleted successfully.');
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        
        $vendors = Vendor::where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('contact_person', 'like', "%{$query}%");
            })
            ->limit(10)
            ->get(['id', 'name', 'address', 'contact_person', 'phone']);

        return response()->json($vendors);
    }
}