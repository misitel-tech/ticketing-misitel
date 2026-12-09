<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\AssetBast;
use App\Models\AssetCodeRequest;
use App\Events\AssetBastCompleted;
use App\Mail\BastReadyForSigningMail;
use App\Helpers\StatusColorMap;
use App\Helpers\RomanNumeral;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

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

            // Generate document number: XX/BAST/IT/IX/YYYY (with Roman numeral month)
            $now = now();
            $lastBast = AssetBast::whereYear('created_at', $now->year)
                ->whereMonth('created_at', $now->month)
                ->count();
            
            // Convert month number to Roman numeral
            $monthRoman = RomanNumeral::fromMonth($now->month);
            $docNumber = sprintf(
                '%02d/BAST/IT/%s/%d',
                $lastBast + 1,
                $monthRoman,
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
            $badgeColorMap = StatusColorMap::get();
            
            return view('bast.show', compact('bast', 'badgeColorMap'));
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

            // Send email to recipient to sign BAST
            try {
              Mail::to($bast->recipient->email)->queue(new BastReadyForSigningMail($bast));
          } catch (\Throwable $mailError) {
              \Log::error('Failed to send BAST signing email: ' . $mailError->getMessage());
          }

            \Log::info('BAST ready for recipient signature', [
                'bast_id' => $bast->id,
                'recipient_id' => $bast->recipient_id,
                'recipient_email' => $bast->recipient->email,
                'code_ga' => $bast->code_ga,
            ]);

            return redirect()
                ->route('bast.show', $bast)
                ->with('success', 'Tanda tangan IT berhasil disimpan. Email telah dikirim ke penerima untuk menandatangani.');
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
                'asset_merk' => $bast->asset_merk,
                'asset_type' => $bast->asset_type,
                'ram' => $bast->asset_ram,
                'storage' => $bast->asset_storage,
                'asset_color' => $bast->asset_color,
                'location' => $bast->recipient->branch_id ?? 'Tidak Ditentukan',
                'pic_name' => $bast->recipient->name,
                'status' => 'active',
            ]);

            // Create asset assignment record (link asset to recipient)
            AssetAssignment::create([
                'asset_id' => $asset->id,
                'user_id' => $bast->recipient_id,
                'assigned_by' => auth()->id(), // GA staff who issued BAST
                'assigned_at' => now(),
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

            // Dispatch event to trigger notifications and logging
            DB::commit();

          // Dispatch event SETELAH commit agar gangguan email tidak me-rollback TTD & pendaftaran aset
          try {
              AssetBastCompleted::dispatch($bast, $asset);
          } catch (\Throwable $mailError) {
              \Log::error('Failed to dispatch AssetBastCompleted email: ' . $mailError->getMessage());
          }

            return redirect()
                ->route('bast.show', $bast)
                ->with('success', 'BAST berhasil ditandatangani dan asset telah terdaftar di sistem!');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error in BAST signing - asset creation failed', [
                'bast_id' => $bast->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'Gagal menyimpan tanda tangan: ' . $e->getMessage());
        }
    }

    /**
     * Generate PDF BAST document
     */
    public function downloadPdf(AssetBast $bast){
        if (in_array(auth()
            ->user()->role, ['it', 'ga']) || auth()->id() === $bast->recipient_id) {
            $bast->load(['assetCodeRequest', 'recipient', 'issuedBy']);
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('bast.pdf', compact('bast'));
            $fileName = 'BAST-' .str_replace('/', '-', $bast->document_number . '.pdf');
            
            return  $pdf->download($fileName);
            }
            abort(403, 'Anad todal memiliki akses untuk melihat BAST');
    }

    /**
     * Show user's BAST history (pending + completed)
     */
    public function userHistory(Request $request)
    {
        $userId = auth()->id();

        // User's own BAST records only
        $basts = AssetBast::with(['assetCodeRequest', 'issuedBy'])
            ->where('recipient_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        $statusCounts = AssetBast::where('recipient_id', $userId)
         ->selectRaw('status, count(*) as count')
         ->groupBy('status')
         ->pluck('count', 'status');

        $stats = [
            'total' => (int) $statusCounts->sum(),
            'pending' => (int) ($statusCounts['pending_recipient_sign'] ?? 0),
            'completed' => (int) ($statusCounts['completed'] ?? 0),
        ];

        return view('bast.user-history', compact('basts', 'stats'));
    }

    /**
     * Show BAST tracking dashboard (IT and GA only)
     */
    public function tracking(Request $request)
    {
        // Get all BASTs with related data
        $query = AssetBast::with(['assetCodeRequest', 'issuedBy', 'recipient']);
        
        // Optional filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('assetCodeRequest', function ($q) use ($search) {
                $q->where('asset_name', 'like', "%$search%");
            })->orWhereHas('recipient', function ($q) use ($search) {
                $q->where('name', 'like', "%$search%");
            })->orWhere('document_number', 'like', "%$search%")
              ->orWhere('code_ga', 'like', "%$search%");
        }

        $basts = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        // Stats
        $statusCounts = AssetBast::selectRaw('status, count(*) as count')
        ->groupBy('status')
        ->pluck('count', 'status');

        $stats = [
            'total' => (int) $statusCounts->sum(),
            'pending_it_sign' => (int) ($statusCounts ['pending_it_sign'] ?? 0),
            'pending_recipient_sign' => (int) ($statusCounts ['pending_recipient_sign'] ?? 0),
            'completed' => (int) ($statusCounts ['completed'] ?? 0),
        ];

        // Status options for filter
        $statusOptions = [
            'draft' => 'Draft',
            'pending_it_sign' => 'Waiting IT Signature',
            'pending_recipient_sign' => 'Waiting Recipient Signature',
            'completed' => 'Completed',
        ];

        return view('bast.tracking', compact('basts', 'stats', 'statusOptions'));
    }

    /**
     * Show single BAST with full form for user to sign
     */
    public function userShow(AssetBast $bast)
    {
        // Verify user is the recipient
        if (auth()->id() !== $bast->recipient_id) {
            abort(403, 'Anda tidak memiliki akses ke BAST ini');
        }

        $bast->load(['assetCodeRequest', 'issuedBy', 'recipient']);

        return view('bast.user-show', compact('bast'));
    }
}
