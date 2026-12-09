<?php

namespace App\Http\Controllers;

use App\Models\AssetDataRequest;
use App\Mail\AssetDataCompletedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AssetDataRequestController extends Controller
{
    /**
     * Display a listing of pending asset data requests for Accounting
     */
    public function index(Request $request)
    {
        // Only accounting role can view
        if (auth()->user()->role !== 'accounting') {
            abort(403, 'Unauthorized');
        }

        $status = $request->query('status', 'pending');
        $requests = AssetDataRequest::with(['ticket', 'asset', 'requestedBy'])
            ->when($status, fn($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15);

        $statusCounts = AssetDataRequest::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        return view('accounting.asset-data-requests.index', [
            'requests' => $requests,
            'status' => $status,
            'stats' => [
                'pending' => (int) ($statusCounts['pending'] ?? 0),
                'completed' => (int) ($statusCounts['completed'] ?? 0),
            ],
        ]);
    }

    /**
     * Show form to edit asset data request
     */
    public function edit(AssetDataRequest $assetDataRequest)
    {
        // Only accounting role can edit
        if (auth()->user()->role !== 'accounting') {
            abort(403, 'Unauthorized');
        }

        $assetDataRequest->load(['ticket', 'asset', 'requestedBy']);

        return view('accounting.asset-data-requests.edit', [
            'assetDataRequest' => $assetDataRequest,
            'isEditing' => false,
        ]);
    }

    /**
     * Show form to edit (change) already completed request
     */
    public function editCompleted(AssetDataRequest $assetDataRequest)
    {
        if (auth()->user()->role !== 'accounting') {
            abort(403, 'Unauthorized');
        }

        if ($assetDataRequest->status !== 'completed') {
            return back()->with('error', 'Hanya request yang sudah completed bisa diedit kembali');
        }

        $assetDataRequest->load(['ticket', 'asset', 'requestedBy']);

        return view('accounting.asset-data-requests.edit', [
            'assetDataRequest' => $assetDataRequest,
            'isEditing' => true,
        ]);
    }

    /**
     * Update asset data and mark as completed
     */
    public function update(Request $request, AssetDataRequest $assetDataRequest)
    {
        // Only accounting role can update
        if (auth()->user()->role !== 'accounting') {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'purchase_date' => 'required|date',
            'warranty_date' => 'required|date',
            'purchase_price' => 'required|numeric|min:0',
        ]);

        try {
            $isUpdate = $assetDataRequest->status === 'completed';

            // Update asset with the new data
            $assetDataRequest->asset->update([
                'purchase_date' => $validated['purchase_date'],
                'warranty_end_date' => $validated['warranty_date'],
                'purchase_price' => $validated['purchase_price'],
            ]);

            // If this is a re-edit of completed request, don't change status
            if (!$isUpdate) {
                $assetDataRequest->markAsCompleted();
                $assetDataRequest->update(['accounting_id' => auth()->id()]);
                
                // Send email to IT (Zimbra group email MAIL_GROUP_IT, or fallback to active IT users)
                try {
                    foreach (app(\App\Services\EmailNotificationService::class)->getRecipientsByRole('it') as $email) {
                        Mail::to($email)->queue(new AssetDataCompletedMail($assetDataRequest));
                    }
                } catch (\Throwable $mailError) {
                    \Log::error('Failed to send AssetDataCompleted email: ' . $mailError->getMessage());
                }
                
                $message = 'Data aset berhasil disimpan dan IT telah diberitahu.';
            } else {
                // Just update the timestamp when re-editing
                $assetDataRequest->update([
                    'updated_at' => now(),
                    'accounting_id' => auth()->id(),
                ]);
                
                $message = 'Data aset berhasil diperbarui.';
            }

            return redirect()
                ->route('accounting.asset-requests.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            \Log::error('Error updating asset data: ' . $e->getMessage());
            return back()
                ->with('error', 'Gagal memperbarui data aset: ' . $e->getMessage())
                ->withInput();
        }
    }
}
