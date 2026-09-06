<x-layout title="Replacement Requests">
    <x-card padding="false">
        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 border-b border-slate-100">
            <form method="GET" class="flex flex-wrap gap-3">
                <select name="status" class="rounded-lg border-slate-300 text-sm" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    @foreach (\App\Models\ReplacementRequest::STATUSES as $status)
                        <option value="{{ $status }}" @selected(request('status') == $status)>{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 text-slate-500 text-xs font-semibold uppercase tracking-wide">
                    <tr>
                        <th class="px-5 py-3 text-left">Ticket #</th>
                        <th class="px-5 py-3 text-left">Asset</th>
                        <th class="px-5 py-3 text-left">Requested By</th>
                        <th class="px-5 py-3 text-left">Book Value</th>
                        <th class="px-5 py-3 text-left">Vendor Quote</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($requests as $req)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-3 font-medium">{{ $req->ticket->ticket_number }}</td>
                            <td class="px-5 py-3">{{ $req->asset->asset_name }}</td>
                            <td class="px-5 py-3">{{ $req->requestedBy->name }}</td>
                            <td class="px-5 py-3">{{ $req->book_value_at_request ? 'Rp '.number_format($req->book_value_at_request, 0, ',', '.') : '-' }}</td>
                            <td class="px-5 py-3">{{ $req->vendor_quote_cost ? 'Rp '.number_format($req->vendor_quote_cost, 0, ',', '.') : '-' }}</td>
                            <td class="px-5 py-3"><x-badge :color="$req->statusBadgeColor()">{{ $req->statusLabel() }}</x-badge></td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('replacement-requests.show', $req) }}" class="text-primary-600 hover:underline">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-8 text-center text-slate-400">No replacement requests found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $requests->links() }}</div>
    </x-card>
</x-layout>
