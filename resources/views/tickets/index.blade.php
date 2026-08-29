<x-layout title="Tickets">
    <x-card padding="false">
        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 border-b border-slate-100">
            <form method="GET" class="flex flex-wrap gap-3 items-end">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search ticket # or title" class="rounded-lg border-slate-300 text-sm">
                <select name="status" class="rounded-lg border-slate-300 text-sm">
                    <option value="">All Status</option>
                    @foreach (\App\Models\Ticket::STATUSES as $status)
                        <option value="{{ $status }}" @selected(request('status') == $status)>{{ ucwords(str_replace('_',' ',$status)) }}</option>
                    @endforeach
                </select>
                <select name="priority" class="rounded-lg border-slate-300 text-sm">
                    <option value="">All Priority</option>
                    @foreach (\App\Models\Ticket::PRIORITIES as $priority)
                        <option value="{{ $priority }}" @selected(request('priority') == $priority)>{{ ucfirst($priority) }}</option>
                    @endforeach
                </select>
                <input type="date" name="from" value="{{ request('from') }}" class="rounded-lg border-slate-300 text-sm">
                <input type="date" name="to" value="{{ request('to') }}" class="rounded-lg border-slate-300 text-sm">
                <x-button type="submit" variant="secondary">Filter</x-button>
            </form>
            <a href="{{ route('tickets.create') }}">
                <x-button>+ New Ticket</x-button>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 text-slate-500 text-xs font-semibold uppercase tracking-wide">
                    <tr>
                        <th class="px-5 py-3 text-left">Ticket #</th>
                        @unless (auth()->user()->isUser())
                            <th class="px-5 py-3 text-left">Requester</th>
                        @endunless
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
                            @unless (auth()->user()->isUser())
                                <td class="px-5 py-3">{{ $ticket->user->name ?? '-' }}</td>
                            @endunless
                            <td class="px-5 py-3">{{ $ticket->title }}</td>
                            <td class="px-5 py-3">
                                @if ($ticket->asset)
                                    <div class="font-medium text-slate-800">{{ $ticket->asset->asset_code }}</div>
                                    <div class="text-xs text-slate-500">{{ $ticket->asset->brand }} {{ $ticket->asset->model }}</div>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-5 py-3"><x-badge :color="$ticket->priorityBadgeColor()">{{ ucfirst($ticket->priority) }}</x-badge></td>
                            <td class="px-5 py-3"><x-badge :color="$ticket->statusBadgeColor()">{{ ucwords(str_replace('_',' ',$ticket->status)) }}</x-badge></td>
                            <td class="px-5 py-3 text-slate-500">{{ $ticket->created_at->format('d M Y') }}</td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('tickets.show', $ticket) }}" class="text-primary-600 hover:underline">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-5 py-8 text-center text-slate-400">No tickets found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $tickets->links() }}</div>
    </x-card>
</x-layout>
