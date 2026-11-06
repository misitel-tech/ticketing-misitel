<?php

namespace App\Http\Controllers;

use App\Models\AssetBast;
use App\Models\Ticket;
use App\Models\VendorProcess;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function redirect()
    {
        $user = auth()->user();

        return match (true) {
            $user->isIt() => redirect()->route('dashboard.it'),
            $user->isProcurement() => redirect()->route('dashboard.procurement'),
            $user->isGa() => redirect()->route('dashboard.ga'),
            $user->isAccounting() => redirect()->route('accounting.asset-requests.index'),
            $user->isHr() => redirect()->route('replacement-requests.index'), // HR uses user dashboard for now
            default => redirect()->route('dashboard.user'),
        };
    }

    public function user(Request $request)
    {
        $userId = auth()->id();

        $statusCounts = Ticket::where('user_id', $userId)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $stats = [
            'total' => (int) $statusCounts->sum(),
            'open' => (int) ($statusCounts['open'] ?? 0),
            'in_progress' => (int) (
                ($statusCounts['in_progress'] ?? 0)
                + ($statusCounts['internal_repair'] ?? 0)
                + ($statusCounts['waiting_procurement'] ?? 0)
                + ($statusCounts['sent_to_vendor'] ?? 0)
                + ($statusCounts['waiting_vendor'] ?? 0)
                + ($statusCounts['item_returned'] ?? 0)
            ),
            'completed' => (int) (
                ($statusCounts['completed'] ?? 0)
                + ($statusCounts['closed'] ?? 0)
            ),
        ];

        $tickets = Ticket::with(['asset'])
            ->where('user_id', $userId)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Get pending BAST signatures for recipient (NEW!)
        $pendingBasts = AssetBast::with(['assetCodeRequest', 'issuedBy'])
            ->where('recipient_id', $userId)
            ->where('status', 'pending_recipient_sign')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard.user', compact('stats', 'tickets', 'pendingBasts'));
    }

    public function it(Request $request)
    {
        $statusCounts = Ticket::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $stats = [
            'total' => (int) $statusCounts->sum(),
            'open' => (int) ($statusCounts['open'] ?? 0),
            'in_progress' => (int) ($statusCounts['in_progress'] ?? 0),
            'internal_repair' => (int) ($statusCounts['internal_repair'] ?? 0),
            'waiting_procurement' => (int) ($statusCounts['waiting_procurement'] ?? 0),
            'completed' => (int) ($statusCounts['completed'] ?? 0),
            'closed' => (int) ($statusCounts['closed'] ?? 0),
        ];

        $tickets = Ticket::with(['user', 'asset'])
            ->search($request->query('search'))
            ->status($request->query('status'))
            ->priority($request->query('priority'))
            ->dateRange($request->query('from'), $request->query('to'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.it', compact('stats', 'tickets'));
    }

    public function procurement(Request $request)
    {
        $procStatuses = ['waiting_procurement', 'sent_to_vendor', 'waiting_vendor', 'item_returned'];
        $statusCounts = Ticket::whereIn('status', $procStatuses)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $stats = [
            'waiting_procurement' => (int) ($statusCounts['waiting_procurement'] ?? 0),
            'sent_to_vendor' => (int) ($statusCounts['sent_to_vendor'] ?? 0),
            'waiting_vendor' => (int) ($statusCounts['waiting_vendor'] ?? 0),
            'item_returned' => (int) ($statusCounts['item_returned'] ?? 0),
        ];

        $tickets = Ticket::with(['user', 'asset', 'vendorProcess'])
            ->whereIn('status', ['waiting_procurement', 'sent_to_vendor', 'waiting_vendor', 'item_returned'])
            ->search($request->query('search'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.procurement', compact('stats', 'tickets'));
    }
}
