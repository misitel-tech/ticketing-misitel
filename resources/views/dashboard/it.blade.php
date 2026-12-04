<x-layout title="IT Dashboard">
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-7 gap-3 mb-6">
        <x-stat-card label="Total" :value="$stats['total']" color="blue" icon="ticket" />
        <x-stat-card label="Open" :value="$stats['open']" color="blue" icon="inbox" />
        <x-stat-card label="In Progress" :value="$stats['in_progress']" color="yellow" icon="clock" />
        <x-stat-card label="Internal Repair" :value="$stats['internal_repair']" color="indigo" icon="desktop" />
        <x-stat-card label="Waiting Proc." :value="$stats['waiting_procurement']" color="orange" icon="truck" />
        <x-stat-card label="Completed" :value="$stats['completed']" color="green" icon="check" />
        <x-stat-card label="Closed" :value="$stats['closed']" color="gray" icon="lock" />
    </div>

    <x-card padding="false">
        <div class="px-5 py-4 border-b border-slate-100">
           <!-- awal -->
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:flex lg:flex-wrap gap-3 items-end">
              <div class="sm:col-span-2 lg:flex-1 lg:min-w-[180px]">
                  <label class="block text-xs text-slate-500 mb-1">Search</label>
                  <input type="text" name="search" value="{{ request('search') }}" placeholder="Ticket # or title" class="w-full rounded-lg border-slate-300 text-sm">
              </div>
              <div>
                  <label class="block text-xs text-slate-500 mb-1">Status</label>
                  <select name="status" class="w-full lg:w-auto rounded-lg border-slate-300 text-sm">
                      <option value="">All</option>
                      @foreach (\App\Models\Ticket::STATUSES as $status)
                          <option value="{{ $status }}" @selected(request('status') == $status)>{{ ucwords(str_replace('_',' ',$status)) }}</option>
                      @endforeach
                  </select>
              </div>
              <div>
                  <label class="block text-xs text-slate-500 mb-1">Priority</label>
                  <select name="priority" class="w-full lg:w-auto rounded-lg border-slate-300 text-sm">
                      <option value="">All</option>
                      @foreach (\App\Models\Ticket::PRIORITIES as $priority)
                          <option value="{{ $priority }}" @selected(request('priority') == $priority)>{{ ucfirst($priority) }}</option>
                      @endforeach
                  </select>
              </div>
              <div>
                  <label class="block text-xs text-slate-500 mb-1">From</label>
                  <input type="date" name="from" value="{{ request('from') }}" class="w-full lg:w-auto rounded-lg border-slate-300 text-sm">
              </div>
              <div>
                  <label class="block text-xs text-slate-500 mb-1">To</label>
                  <input type="date" name="to" value="{{ request('to') }}" class="w-full lg:w-auto rounded-lg border-slate-300 text-sm">
              </div>
              <x-button type="submit" variant="secondary" class="w-full sm:w-auto">Filter</x-button>
          </form>
           <!-- Akhir -->
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 text-slate-500 text-xs font-semibold uppercase tracking-wide">
                    <tr>
                        <th class="px-5 py-3 text-left">Ticket #</th>
                        <th class="px-5 py-3 text-left">Requester</th>
                        <th class="px-5 py-3 text-left">Title</th>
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
                            <td class="px-5 py-3">{{ $ticket->user->name ?? '-' }}</td>
                            <td class="px-5 py-3">{{ $ticket->title }}</td>
                            <td class="px-5 py-3"><x-badge :color="$ticket->priorityBadgeColor()">{{ ucfirst($ticket->priority) }}</x-badge></td>
                            <td class="px-5 py-3"><x-badge :color="$ticket->statusBadgeColor()">{{ ucwords(str_replace('_',' ',$ticket->status)) }}</x-badge></td>
                            <td class="px-5 py-3 text-slate-500">{{ $ticket->created_at->format('d M Y') }}</td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('tickets.show', $ticket) }}" class="text-primary-600 hover:underline">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-8 text-center text-slate-400">No tickets found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $tickets->links() }}</div>
    </x-card>
</x-layout>
