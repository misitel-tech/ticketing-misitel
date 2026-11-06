<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\AssetCodeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GaDashboardController extends Controller
{
    /**
     * Display GA dashboard with overview and pending actions
     */
    public function index()
    {
        // Statistics
        $assetCounts = Asset::selectRaw("COUNT(*) as total_assets, SUM(CASE WHEN disposal_status = 'pending' THEN 1 ELSE 0 END)
        as pending_disposal, SUM(CASE WHEN status = 'active' AND disposal_status IS NULL THEN 1 ELSE 0 END) as active_assets,
        SUM(CASE WHEN status = 'retired' AND disposal_status = 'approved' THEN 1 ELSE 0 END) as retired_assets")->first();

        $stats = [
            'total_assets' => (int) ($assetCounts->total_assets ?? 0),
            'pending_disposal' => (int) ($assetCounts->pending_disposal ?? 0),
            'pending_code_requests' => AssetCodeRequest::where('status', 'pending')->count(),
            'active_assets' => (int) ($assetCounts->active_assets ?? 0),
            'retired_assets' => (int) ($assetCounts->retired_assets ?? 0),
        ];

        // Pending disposal requests
        $pendingDisposals = Asset::where('disposal_status', 'pending')
            ->with(['disposalRequestedBy'])
            ->latest('disposal_requested_at')
            ->limit(10)
            ->get();

        // Pending asset code requests
        $pendingCodeRequests = AssetCodeRequest::where('status', 'pending')
            ->with(['recipient', 'requestedBy'])
            ->latest()
            ->limit(5)
            ->get();

        // Recent asset activities (assignments, disposals, etc)
        $recentActivities = $this->getRecentActivities();

        // Assets by location stats
        $assetsByLocation = Asset::select('location', DB::raw('count(*) as total'))
            ->whereNotNull('location')
            ->groupBy('location')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return view('ga.dashboard', compact(
            'stats',
            'pendingDisposals',
            'pendingCodeRequests',
            'recentActivities',
            'assetsByLocation'
        ));
    }

    /**
     * Get recent asset activities for dashboard
     */
    protected function getRecentActivities()
    {
        $activities = collect();

        // Recent asset assignments
        $assignments = AssetAssignment::with(['asset', 'user'])
            ->latest()
            ->limit(5)
            ->get()
            ->map(function ($assignment) {
                return [
                    'type' => 'assignment',
                    'icon' => '✅',
                    'message' => "Asset {$assignment->asset->asset_name} assigned to {$assignment->user->name}",
                    'time' => $assignment->created_at,
                ];
            });

        // Recent disposed assets
        $disposed = Asset::where('status', 'retired')
            ->whereNotNull('disposed_at')
            ->latest('disposed_at')
            ->limit(5)
            ->get()
            ->map(function ($asset) {
                return [
                    'type' => 'disposal',
                    'icon' => '🗑️',
                    'message' => "{$asset->asset_name} ({$asset->code_ga}) disposed",
                    'time' => $asset->disposed_at,
                ];
            });

        return $activities
            ->merge($assignments)
            ->merge($disposed)
            ->sortByDesc('time')
            ->take(10);
    }
}
