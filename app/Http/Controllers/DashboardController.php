<?php

namespace App\Http\Controllers;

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
            default => redirect()->route('dashboard.user'),
        };
    }

    public function user(Request $request)
    {
        $userId = auth()->id();

        $stats = [
            'total' => Ticket::where('user_id', $userId)->count(),
            'open' => Ticket::where('user_id', $userId)->where('status', 'open')->count(),
            'in_progress' => Ticket::where('user_id', $userId)->whereIn('status', ['in_progress', 'internal_repair', 'waiting_procurement', 'sent_to_vendor', 'waiting_vendor', 'item_returned'])->count(),
            'completed' => Ticket::where('user_id', $userId)->whereIn('status', ['completed', 'closed'])->count(),
        ];

        $tickets = Ticket::with(['asset'])
            ->where('user_id', $userId)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.user', compact('stats', 'tickets'));
    }

    public function it(Request $request)
    {
        $stats = [
            'total' => Ticket::count(),
            'open' => Ticket::where('status', 'open')->count(),
            'in_progress' => Ticket::where('status', 'in_progress')->count(),
            'internal_repair' => Ticket::where('status', 'internal_repair')->count(),
            'waiting_procurement' => Ticket::where('status', 'waiting_procurement')->count(),
            'completed' => Ticket::where('status', 'completed')->count(),
            'closed' => Ticket::where('status', 'closed')->count(),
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
        $stats = [
            'waiting_procurement' => Ticket::where('status', 'waiting_procurement')->count(),
            'sent_to_vendor' => Ticket::where('status', 'sent_to_vendor')->count(),
            'waiting_vendor' => Ticket::where('status', 'waiting_vendor')->count(),
            'item_returned' => Ticket::where('status', 'item_returned')->count(),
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
