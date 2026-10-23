<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetBast;
use App\Models\AssetCodeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BastController extends Controller
{
    /**
     * Show BAST creation form (for IT after code is generated)
     */
    public function create(AssetCodeRequest $codeRequest)
    {
        // Check if user is IT staff
        if (auth()->user()->role !== 'it') {
            abort(403, 'Hanya IT staff yang dapat membuat BAST');
        }

        if (!$codeRequest->canCreateBast()) {
            return back()->with('error', 'BAST tidak dapat dibuat untuk request ini. Pastikan code sudah di-generate oleh GA.');
        }

        // Check if BAST already exists
        $existingBast = AssetBast::where('asset_code_request_id', $codeRequest->id)->first();
        if ($existingBast) {
            return redirect()->route('bast.show', $existingBast);
        }

        $codeRequest->load(['recipient', 'requestedBy']);

        return view('bast.create', compact('codeRequest'));
    }

    /**
     * Store BAST document
     */
    public function store(Request $request, AssetCodeRequest $codeRequest)
    {
        // Check if user is IT staff
        if (auth()->user()->role !== 'it') {
            abort(403, 'Hanya IT staff yang dapat membuat BAST');
        }

        if (!$codeRequest->canCreateBast()) {
            return back()->with('error', 'BAST tidak dapat dibuat untuk request ini');
        }

        // Validate input
        $validated = $request->validate([
            'asset_merk' => ['nullable', 'string', 'max:255'],
            'asset_type' => ['nullable', 'string', 'max:255'],
            'asset_ram' => ['nullable', 'string', 'max:255'],
            'asset_storage' => ['nullable', 'string', 'max:255'],
            'asset_color' => ['nullable', 'string', 'max:255'],
            'asset_purpose' => ['required', 'string', 'max:255'],
            'asset_coding' => ['required', 'string', 'max:255'],
        ]);

        try {
            DB::beginTransaction();

            // Generate document number: XX/BAST/IT/MM/YYYY
            $now = now();
            $lastBast = AssetBast::whereYear('created_at', $now->year)
                ->whereMonth('created_at', $now->month)
                ->count();
            
            // Convert month number to Roman numeral or use abbreviated month name
            $monthAbbrev = $now->format('M'); // JAN, FEB, MAR, etc.
            $docNumber = sprintf(
                '%02d/BAST/IT/%s/%d',
                $lastBast + 1,
                strtoupper($monthAbbrev),
                $now->year
            );

            // Create BAST record with draft status
            $bast = AssetBast::create([
                'asset_code_request_id' => $codeRequest->id,
                'code_ga' => $codeRequest->code_ga,
                'asset_merk' => $validated['asset_merk'],
                'asset_type' => $validated['asset_type'],
                'asset_ram' => $validated['asset_ram'],
                'asset_storage' => $validated['asset_storage'],
                'asset_color' => $validated['asset_color'],
                'asset_purpose' => $validated['asset_purpose'],
                'asset_coding' => $validated['asset_coding'],
                'document_number' => $docNumber,
                'recipient_id' => $codeRequest->recipient_id,
                'issued_by_id' => auth()->id(),
                'status' => 'draft',
            ]);

            DB::commit();

            return redirect()
                ->route('bast.show', $bast)
                ->with('success', 'BAST berhasil disimpan. Anda dapat preview, edit, atau download dokumentnya.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error creating BAST: ' . $e->getMessage(), ['exception' => $e, 'trace' => $e->getTraceAsString()]);
            return back()->with('error', 'Gagal membuat BAST: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Show BAST detail
     */
    public function show(AssetBast $bast)
    {
        // Allow IT staff or the recipient to view BAST
        if (auth()->user()->role === 'it' || auth()->id() === $bast->recipient_id) {
            $bast->load(['assetCodeRequest', 'recipient', 'issuedBy', 'asset']);
            return view('bast.show', compact('bast'));
        }

        abort(403, 'Anda tidak memiliki akses untuk melihat BAST ini');
    }

    /**
     * Show BAST edit form
     */
    public function edit(AssetBast $bast)
    {
        // Only IT can edit draft BAST
        if (auth()->user()->role !== 'it') {
            abort(403, 'Hanya IT staff yang dapat mengedit BAST');
        }

        if ($bast->status !== 'draft') {
            return back()->with('error', 'BAST tidak dapat diedit jika status bukan draft');
        }

        $bast->load(['assetCodeRequest', 'recipient']);

        return view('bast.edit', compact('bast'));
    }

    /**
     * Update BAST document
     */
    public function update(Request $request, AssetBast $bast)
    {
        // Only IT can update draft BAST
        if (auth()->user()->role !== 'it') {
            abort(403, 'Hanya IT staff yang dapat mengubah BAST');
        }

        if ($bast->status !== 'draft') {
            return back()->with('error', 'BAST tidak dapat diubah jika status bukan draft');
        }

        // Validate input
        $validated = $request->validate([
            'asset_merk' => ['nullable', 'string', 'max:255'],
            'asset_type' => ['nullable', 'string', 'max:255'],
            'asset_ram' => ['nullable', 'string', 'max:255'],
            'asset_storage' => ['nullable', 'string', 'max:255'],
            'asset_color' => ['nullable', 'string', 'max:255'],
            'asset_purpose' => ['required', 'string', 'max:255'],
            'asset_coding' => ['required', 'string', 'max:255'],
        ]);

        try {
            $bast->update($validated);

            return redirect()
                ->route('bast.show', $bast)
                ->with('success', 'BAST berhasil diperbarui');
        } catch (\Exception $e) {
            \Log::error('Error updating BAST: ' . $e->getMessage(), ['exception' => $e]);
            return back()->with('error', 'Gagal mengubah BAST: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Start IT signing process (change status from draft to pending_it_sign)
     */
    public function signItStart(AssetBast $bast)
    {
        // Only IT can start signing
        if (auth()->user()->role !== 'it') {
            abort(403, 'Hanya IT staff yang dapat memulai penandatanganan');
        }

        if ($bast->status !== 'draft') {
            return back()->with('error', 'BAST harus dalam status draft untuk mulai penandatanganan');
        }

        try {
            $bast->update(['status' => 'pending_it_sign']);

            return redirect()
                ->route('bast.sign-it', $bast)
                ->with('success', 'Silakan tanda tangan BAST sebagai IT staff');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memulai proses penandatanganan: ' . $e->getMessage());
        }
    }

    /**
     * Show IT signing form
     */
    public function signItForm(AssetBast $bast)
    {
        // Only IT staff can sign
        if (auth()->user()->role !== 'it') {
            abort(403, 'Hanya IT staff yang dapat menandatangani BAST');
        }

        if (!$bast->canSignByIt()) {
            return back()->with('error', 'BAST tidak dapat ditandatangani oleh IT saat ini');
        }

        $bast->load(['assetCodeRequest', 'recipient']);

        return view('bast.sign-it', compact('bast'));
    }

    /**
     * Process IT signature
     */
    public function signIt(Request $request, AssetBast $bast)
    {
        // Only IT staff can sign
        if (auth()->user()->role !== 'it') {
            abort(403, 'Hanya IT staff yang dapat menandatangani BAST');
        }

        if (!$bast->canSignByIt()) {
            return back()->with('error', 'BAST tidak dapat ditandatangani oleh IT saat ini');
        }

        $validated = $request->validate([
            'signature_method' => ['required', 'in:typed,canvas'],
            'signature_name' => ['required', 'string', 'max:255'],
            'signature_canvas' => ['nullable', 'string'], // Base64 canvas image
        ]);

        try {
            DB::beginTransaction();

            $signatureData = null;
            if ($validated['signature_method'] === 'canvas' && $validated['signature_canvas']) {
                $signatureData = $validated['signature_canvas'];
            }

            $bast->update([
                'signed_by_it_name' => $validated['signature_name'],
                'signed_by_it_signature' => $signatureData,
                'signed_by_it_at' => now(),
                'status' => 'pending_recipient_sign',
            ]);

            DB::commit();

            return redirect()
                ->route('bast.sign-recipient-form', $bast)
                ->with('success', 'Tanda tangan IT berhasil disimpan. Silakan minta penerima untuk menandatangani.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan tanda tangan: ' . $e->getMessage());
        }
    }

    /**
     * Show recipient signing form (public link for recipient)
     */
    public function signRecipientForm(AssetBast $bast)
    {
        // Recipient or IT staff can access signing form
        if (auth()->check() && auth()->id() !== $bast->recipient_id && auth()->user()->role !== 'it') {
            abort(403, 'Anda tidak memiliki akses untuk menandatangani BAST ini');
        }

        if (!$bast->canSignByRecipient()) {
            return back()->with('error', 'BAST tidak dapat ditandatangani oleh penerima saat ini');
        }

        $bast->load(['assetCodeRequest', 'issuedBy']);

        return view('bast.sign-recipient', compact('bast'));
    }

    /**
     * Process recipient signature
     */
    public function signRecipient(Request $request, AssetBast $bast)
    {
        // Recipient or IT staff can sign BAST
        if (auth()->check() && auth()->id() !== $bast->recipient_id && auth()->user()->role !== 'it') {
            abort(403, 'Anda tidak memiliki akses untuk menandatangani BAST ini');
        }

        if (!$bast->canSignByRecipient()) {
            return back()->with('error', 'BAST tidak dapat ditandatangani oleh penerima saat ini');
        }

        $validated = $request->validate([
            'signature_method' => ['required', 'in:typed,canvas'],
            'signature_name' => ['required', 'string', 'max:255'],
            'signature_canvas' => ['nullable', 'string'], // Base64 canvas image
        ]);

        try {
            DB::beginTransaction();

            $signatureData = null;
            if ($validated['signature_method'] === 'canvas' && $validated['signature_canvas']) {
                $signatureData = $validated['signature_canvas'];
            }

            // Create asset when both signatures are complete
            $asset = Asset::create([
                'code_ga' => $bast->code_ga,
                'asset_name' => $bast->assetCodeRequest->asset_name,
                'category' => $bast->assetCodeRequest->category,
                'serial_number' => $bast->assetCodeRequest->serial_number,
                'status' => 'active',
                'pic_name' => $bast->recipient->name,
            ]);

            $bast->update([
                'asset_id' => $asset->id,
                'signed_by_recipient_name' => $validated['signature_name'],
                'signed_by_recipient_signature' => $signatureData,
                'signed_by_recipient_at' => now(),
                'status' => 'completed',
            ]);

            // Update code request status to completed
            $bast->assetCodeRequest->update(['status' => 'completed']);

            DB::commit();

            return redirect()
                ->route('bast.show', $bast)
                ->with('success', 'BAST berhasil ditandatangani dan asset telah terdaftar di sistem!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan tanda tangan: ' . $e->getMessage());
        }
    }

    /**
     * Generate PDF BAST document
     */
    public function downloadPdf(AssetBast $bast)
    {
        // Allow IT staff or the recipient to download PDF
        if (auth()->user()->role === 'it' || auth()->id() === $bast->recipient_id) {
            $bast->load(['assetCodeRequest', 'recipient', 'issuedBy']);
            return view('bast.pdf', compact('bast'));
        }

        abort(403, 'Anda tidak memiliki akses untuk melihat PDF BAST ini');
    }
}
