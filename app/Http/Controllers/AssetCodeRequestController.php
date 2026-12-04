<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAssetCodeRequestRequest;
use App\Models\AssetCodeRequest;
use App\Models\User;
use App\Services\AssetCodeGenerator;
use App\Helpers\StatusColorMap;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssetCodeRequestController extends Controller
{
    /**
     * Display list of asset code requests (IT staff view)
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', AssetCodeRequest::class);

        $query = AssetCodeRequest::with(['recipient', 'requestedBy', 'approvedBy'])
            ->where('requested_by_id', auth()->id());

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $requests = $query->latest()->paginate(15);
        $statusColorMap = StatusColorMap::get();

        return view('asset-code-requests.index', compact('requests', 'statusColorMap'));
    }

    /**
     * Show create form for code request
     */
    public function create()
    {
        $this->authorize('create', AssetCodeRequest::class);

        $users = User::select(['id','name','department', 'email'])
            ->where('status_active', true)
            ->orderBy('name')
            ->get();

        $categories = [
            'Laptop',
            'Desktop',
            'Monitor',
            'Keyboard',
            'Mouse',
            'Printer',
            'Scanner',
            'Other',
        ];

        return view('asset-code-requests.create', compact('users', 'categories'));
    }

    /**
     * Store code request
     */
    public function store(StoreAssetCodeRequestRequest $request)
    {
        $this->authorize('create', AssetCodeRequest::class);

        $codeRequest = AssetCodeRequest::create([
            'asset_name' => $request->asset_name,
            'category' => $request->category,
            'serial_number' => $request->serial_number,
            'recipient_id' => $request->recipient_id,
            'requested_by_id' => auth()->id(),
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

                app(\App\Services\EmailNotificationService::class)->notifyRole(
            role: 'ga',
            subject: 'Request Code Asset Baru - ' . $codeRequest->asset_name,
            title: 'Permintaan Code Asset Baru',
            greeting: 'Halo Tim GA,',
            bodyMessage: 'Tim IT mengajukan permintaan generate Code GA untuk aset baru berikut:',
            details: [
                'Nama Aset' => $codeRequest->asset_name,
                'Kategori' => $codeRequest->category,
                'Serial Number' => $codeRequest->serial_number ?? '-',
                'Diminta Oleh (IT)' => auth()->user()->name,
            ],
            actionText: 'Proses Generate Code',
            actionUrl: route('asset-code-requests.pending-approvals'),
        );

        return redirect()
            ->route('asset-code-requests.show', $codeRequest)
            ->with('success', 'Permintaan code asset berhasil dibuat');
    }

    /**
     * Show code request detail
     */
    public function show(AssetCodeRequest $codeRequest)
    {
        $this->authorize('view', $codeRequest);

        $codeRequest->load(['recipient', 'requestedBy', 'approvedBy', 'bast']);
        $badgeColorMap = StatusColorMap::get();

        return view('asset-code-requests.show', compact('codeRequest', 'badgeColorMap'));
    }

    /**
     * GA: Show pending code requests (simplified - no approval step)
     */
    public function pendingApprovals(Request $request)
    {
        $this->authorize('approvePending', AssetCodeRequest::class);

        $query = AssetCodeRequest::with(['recipient', 'requestedBy'])
            ->where('status', 'pending')
            ->latest();

        $requests = $query->paginate(15);

        return view('asset-code-requests.pending-approvals', compact('requests'));
    }

    /**
     * GA: Generate unique code_ga (direct - no approval needed)
     */
    public function generateCode(AssetCodeRequest $codeRequest, AssetCodeGenerator $generator)
    {
        $this->authorize('generateCode', $codeRequest);

        if ($codeRequest->status !== 'pending') {
            return back()->with('error', 'Code sudah di-generate atau request sudah diproses');
        }

        try {
            $code = $generator->generateUnique($codeRequest->category);
            
            $codeRequest->update([
                'code_ga' => $code,
                'status' => 'generated',
                'approved_by_id' => auth()->id(),
                'approved_at' => now(),
            ]);

                        app(\App\Services\EmailNotificationService::class)->notifyRole(
                role: 'it',
                subject: 'Code Asset Berhasil Di-generate - ' . $code,
                title: 'Code Asset Siap untuk BAST',
                greeting: 'Halo Tim IT,',
                bodyMessage: 'Tim GA telah menyelesaikan generate Code GA. Silakan lanjutkan proses pembuatan BAST.',
                details: [
                    'Code GA' => $code,
                    'Nama Aset' => $codeRequest->asset_name,
                    'Kategori' => $codeRequest->category,
                    'Diproses Oleh (GA)' => auth()->user()->name,
                ],
                actionText: 'Lihat Detail & Buat BAST',
                actionUrl: route('asset-code-requests.show', $codeRequest),
            );

            return back()->with('success', "Code '{$code}' berhasil di-generate. Lanjut ke BAST!");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal generate code: ' . $e->getMessage());
        }
    }

    /**
     * IT: Reject code request (cancel)
     */
    public function cancel(AssetCodeRequest $codeRequest)
    {
        $this->authorize('cancel', $codeRequest);

        if ($codeRequest->status === 'completed') {
            return back()->with('error', 'Request yang sudah selesai tidak dapat dibatalkan');
        }

        $codeRequest->update(['status' => 'cancelled']);

        return back()->with('success', 'Permintaan code asset berhasil dibatalkan');
    }
}
