<x-layout title="My Dashboard">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-stat-card label="Total Tickets" :value="$stats['total']" color="blue" icon="ticket" />
        <x-stat-card label="Open" :value="$stats['open']" color="orange" icon="inbox" />
        <x-stat-card label="In Progress" :value="$stats['in_progress']" color="yellow" icon="clock" />
        <x-stat-card label="Completed" :value="$stats['completed']" color="green" icon="check" />
    </div>

    <x-card padding="false">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
            <h2 class="font-semibold text-slate-800">My Ticket History</h2>
            <a href="{{ route('tickets.create') }}">
                <x-button>+ New Ticket</x-button>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 text-slate-500 text-xs font-semibold uppercase tracking-wide">
                    <tr>
                        <th class="px-5 py-3 text-left">Ticket #</th>
                        <th class="px-5 py-3 text-left">Title</th>
                        <th class="px-5 py-3 text-left">Asset</th>
                        <th class="px-5 py-3 text-left">Priority</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        <th class="px-5 py-3 text-left">Created</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($tickets as $ticket)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-3 font-medium text-slate-800">{{ $ticket->ticket_number }}</td>
                            <td class="px-5 py-3">{{ $ticket->title }}</td>
                            <td class="px-5 py-3">{{ $ticket->asset->asset_name ?? '-' }}</td>
                            <td class="px-5 py-3"><x-badge :color="$ticket->priorityBadgeColor()">{{ ucfirst($ticket->priority) }}</x-badge></td>
                            <td class="px-5 py-3"><x-badge :color="$ticket->statusBadgeColor()">{{ ucwords(str_replace('_',' ',$ticket->status)) }}</x-badge></td>
                            <td class="px-5 py-3 text-slate-500">{{ $ticket->created_at->format('d M Y') }}</td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('tickets.show', $ticket) }}" class="text-primary-600 hover:underline">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-8 text-center text-slate-400">No tickets yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $tickets->links() }}</div>
    </x-card>
</x-layout>
