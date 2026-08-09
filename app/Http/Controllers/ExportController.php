<?php

namespace App\Http\Controllers;

use App\Exports\TicketsExport;
use App\Exports\VendorReportExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function tickets(Request $request)
    {
        $filters = $request->only(['status', 'priority', 'from', 'to', 'department', 'division']);

        return Excel::download(new TicketsExport($filters), 'ticket-report-' . now()->format('Ymd_His') . '.xlsx');
    }

    public function vendors(Request $request)
    {
        $filters = $request->only(['from', 'to']);

        return Excel::download(new VendorReportExport($filters), 'vendor-report-' . now()->format('Ymd_His') . '.xlsx');
    }
}
