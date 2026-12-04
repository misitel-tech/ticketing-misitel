<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AssetDisposalController extends Controller
{
    /**
     * Display list of disposal requests
     */
    public function index(Request $request)
    {
        $status = $request->get('status', 'pending');

        $disposals = Asset::query()
            ->when($status !== 'all', fn($q) => $q->where('disposal_status', $status))
            ->whereNotNull('disposal_status')
            ->with(['disposalRequestedBy', 'disposalApprovedBy'])
            ->latest('disposal_requested_at')
            ->paginate(20);

        return view('ga.disposals.index', compact('disposals', 'status'));
    }

    /**
     * Show disposal request form
     */
    public function create(Asset $asset)
    {
        // Only IT can request disposal
        abort_unless(auth()->user()->isIt(), 403);

        return view('ga.disposals.create', compact('asset'));
    }

    /**
     * Store disposal request
     */
    public function store(Request $request, Asset $asset)
    {
        // Only IT can request disposal
        abort_unless(auth()->user()->isIt(), 403);

        $validated = $request->validate([
            'disposal_reason' => ['required', 'string', Rule::in(['Rusak Parah', 'Hilang', 'Tidak Ekonomis', 'Expired', 'Lainnya'])],
            'disposal_reason_detail' => ['required', 'string', 'max:1000'],
            'disposal_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        // Upload disposal document if provided
        if ($request->hasFile('disposal_document')) {
            $path = $request->file('disposal_document')->store('disposal-documents', 'public');
            $validated['disposal_document_path'] = $path;
        }

        // Update asset
        $asset->update([
            'disposal_status' => 'pending',
            'disposal_reason' => $validated['disposal_reason'],
            'disposal_reason_detail' => $validated['disposal_reason_detail'],
            'disposal_document_path' => $validated['disposal_document_path'] ?? null,
            'disposal_requested_by' => auth()->id(),
            'disposal_requested_at' => now(),
        ]);

        app(\App\Services\EmailNotificationService::class)->notifyRole(
            role: 'ga',
            subject: 'Request Approval Disposal Aset - ' . $asset->code_ga,
            title: 'Pengajuan Disposal Aset',
            greeting: 'Halo Tim GA,',
            bodyMessage: 'Tim IT mengajukan permohonan approval disposal untuk aset berikut:',
            details: [
                'Code GA' => $asset->code_ga,
                'Nama Aset' => $asset->asset_name,
                'Alasan' => $validated['disposal_reason'],
                'Diajukan Oleh (IT)' => auth()->user()->name,
            ],
            actionText: 'Review Pengajuan Disposal',
            actionUrl: route('ga.disposals.show', $asset),
        );

        return redirect()
            ->route('assets.show', $asset)
            ->with('success', 'Disposal request submitted successfully. Waiting for GA approval.');
    }

    /**
     * Show disposal request detail
     */
    public function show(Asset $asset)
    {
        abort_unless($asset->disposal_status, 404, 'No disposal request found');

        $asset->load(['disposalRequestedBy', 'disposalApprovedBy']);

        return view('ga.disposals.show', compact('asset'));
    }

    /**
     * Approve disposal request
     */
    public function approve(Asset $asset)
    {
        // Only GA can approve
        abort_unless(auth()->user()->isGa(), 403);

        abort_unless($asset->disposal_status === 'pending', 400, 'Asset disposal is not pending');

        $asset->update([
            'status' => 'retired',
            'disposal_status' => 'approved',
            'disposal_approved_by' => auth()->id(),
            'disposal_approved_at' => now(),
            'disposal_date' => now(),
        ]);

        app(\App\Services\EmailNotificationService::class)->notifyRole(
            role: 'it',
            subject: 'Disposal Aset Disetujui GA - ' . $asset->code_ga,
            title: 'Pengajuan Disposal Disetujui',
            greeting: 'Halo Tim IT,',
            bodyMessage: 'Tim GA telah menyetujui pengajuan disposal aset berikut. Status aset kini berubah menjadi Disposal (Retired).',
            details: [
                'Code GA' => $asset->code_ga,
                'Nama Aset' => $asset->asset_name,
                'Disetujui Oleh (GA)' => auth()->user()->name,
            ],
            actionText: 'Lihat Detail Aset',
            actionUrl: route('assets.show', $asset),
        );

        return redirect()
            ->route('ga.disposals.show', $asset)
            ->with('success', 'Disposal approved. Asset status changed to retired.');
    }

    /**
     * Reject disposal request
     */
    public function reject(Request $request, Asset $asset)
    {
        // Only GA can reject
        abort_unless(auth()->user()->isGa(), 403);

        abort_unless($asset->disposal_status === 'pending', 400, 'Asset disposal is not pending');

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $asset->update([
            'disposal_status' => 'rejected',
            'disposal_rejection_reason' => $validated['rejection_reason'],
            'disposal_approved_by' => auth()->id(),
            'disposal_approved_at' => now(),
        ]);

        app(\App\Services\EmailNotificationService::class)->notifyRole(
            role: 'it',
            subject: 'Disposal Aset Ditolak GA - ' . $asset->code_ga,
            title: 'Pengajuan Disposal Ditolak',
            greeting: 'Halo Tim IT,',
            bodyMessage: 'Tim GA menolak pengajuan disposal aset berikut:',
            details: [
                'Code GA' => $asset->code_ga,
                'Nama Aset' => $asset->asset_name,
                'Alasan Penolakan' => $validated['rejection_reason'],
                'Ditolak Oleh (GA)' => auth()->user()->name,
            ],
            actionText: 'Lihat Detail Aset',
            actionUrl: route('assets.show', $asset),
        );

        return redirect()
            ->route('ga.disposals.show', $asset)
            ->with('success', 'Disposal request rejected.');
    }
};