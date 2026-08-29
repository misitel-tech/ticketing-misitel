<x-layout title="Procurement Dashboard">
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <x-stat-card label="Waiting Procurement" :value="$stats['waiting_procurement']" color="orange" icon="truck" />
        <x-stat-card label="Sent to Vendor" :value="$stats['sent_to_vendor']" color="purple" icon="truck" />
        <x-stat-card label="Waiting Vendor" :value="$stats['waiting_vendor']" color="purple" icon="clock" />
        <x-stat-card label="Item Returned" :value="$stats['item_returned']" color="teal" icon="inbox" />
    </div>

    <x-card padding="false">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
            <h2 class="font-semibold text-slate-800">Vendor Ticket Queue</h2>
            <form method="GET">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search ticket #..." class="rounded-lg border-slate-300 text-sm">
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 text-slate-500 text-xs font-semibold uppercase tracking-wide">
                    <tr>
                        <th class="px-5 py-3 text-left">Ticket #</th>
                        <th class="px-5 py-3 text-left">Requester</th>
                        <th class="px-5 py-3 text-left">Vendor</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        <th class="px-5 py-3 text-left">Expected Return</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($tickets as $ticket)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-3 font-medium text-slate-800">{{ $ticket->ticket_number }}</td>
                            <td class="px-5 py-3">{{ $ticket->user->name ?? '-' }}</td>
                            <td class="px-5 py-3">{{ $ticket->vendorProcess->vendor_name ?? '-' }}</td>
                            <td class="px-5 py-3"><x-badge :color="$ticket->statusBadgeColor()">{{ ucwords(str_replace('_',' ',$ticket->status)) }}</x-badge></td>
                            <td class="px-5 py-3 text-slate-500">{{ optional($ticket->vendorProcess?->expected_return_date)->format('d M Y') ?? '-' }}</td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('tickets.show', $ticket) }}" class="text-primary-600 hover:underline">Manage</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-slate-400">No vendor tickets found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $tickets->links() }}</div>
    </x-card>
</x-layout>
