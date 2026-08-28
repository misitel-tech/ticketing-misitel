<x-layout title="Asset {{ $asset->asset_code }}">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1 space-y-6">
            <x-card title="Asset Details">
                <dl class="space-y-3 text-sm">
                    <div><dt class="text-gray-500">Code</dt><dd class="font-medium">{{ $asset->asset_code }}</dd></div>
                    <div><dt class="text-gray-500">Name</dt><dd class="font-medium">{{ $asset->asset_name }}</dd></div>
                    <div><dt class="text-gray-500">Category</dt><dd class="font-medium">{{ $asset->category ?? '-' }}</dd></div>
                    <div><dt class="text-gray-500">Brand / Model</dt><dd class="font-medium">{{ $asset->brand }} {{ $asset->model }}</dd></div>
                    <div><dt class="text-gray-500">Serial Number</dt><dd class="font-medium">{{ $asset->serial_number ?? '-' }}</dd></div>
                    <div><dt class="text-gray-500">Location</dt><dd class="font-medium">{{ $asset->location ?? '-' }}</dd></div>
                    <div><dt class="text-gray-500">Warranty Until</dt><dd class="font-medium">{{ optional($asset->warranty_end_date)->format('d M Y') ?? '-' }}</dd></div>
                    <div><dt class="text-gray-500">Status</dt><dd><x-badge color="green">{{ ucwords(str_replace('_',' ',$asset->status)) }}</x-badge></dd></div>
                </dl>
                <a href="{{ route('assets.edit', $asset) }}" class="inline-block mt-4 text-primary-600 text-sm hover:underline">Edit Asset</a>
            </x-card>

            <x-card title="Book Value (MBV)">
                @if ($asset->purchase_price)
                    <dl class="space-y-3 text-sm">
                        <div><dt class="text-gray-500">Purchase Price</dt><dd class="font-medium">Rp {{ number_format($asset->purchase_price, 0, ',', '.') }}</dd></div>
                        <div><dt class="text-gray-500">Useful Life</dt><dd class="font-medium">{{ $asset->useful_life_years }} years</dd></div>
                        <div>
                            <dt class="text-gray-500">Current Book Value</dt>
                            <dd class="font-bold text-lg text-gray-900">Rp {{ number_format($asset->bookValue(), 0, ',', '.') }}</dd>
                        </div>
                    </dl>
                    <p class="text-xs text-gray-400 mt-3">Straight-line depreciation. Used to flag when a vendor's repair quote exceeds what the asset is still worth.</p>
                @else
                    <p class="text-sm text-gray-400">No purchase price recorded — edit this asset to add it, so book value can be calculated automatically.</p>
                @endif
            </x-card>

            <x-card title="Current Holder">
                @if ($asset->currentAssignment)
                    <div class="text-sm space-y-2 mb-4">
                        <div><span class="text-gray-500">Held by:</span> <span class="font-medium">{{ $asset->currentAssignment->user->name }}</span></div>
                        <div><span class="text-gray-500">Since:</span> {{ $asset->currentAssignment->assigned_at->format('d M Y') }}</div>
                        @if ($asset->currentAssignment->condition_out)
                            <div><span class="text-gray-500">Condition at handover:</span> {{ $asset->currentAssignment->condition_out }}</div>
                        @endif
                    </div>
                    <form method="POST" action="{{ route('assets.return', $asset) }}" class="space-y-3">
                        @csrf
                        <x-input label="Condition on Return" name="condition_in" placeholder="e.g. Good, minor scratches" />
                        <x-textarea label="Notes" name="notes" rows="2" />
                        <x-button type="submit" variant="secondary" class="w-full">Mark as Returned</x-button>
                    </form>
                @else
                    <p class="text-sm text-gray-400 mb-4">Unassigned — currently in IT storage.</p>
                    <form method="POST" action="{{ route('assets.assign', $asset) }}" class="space-y-3">
                        @csrf
                        <x-select label="Assign to" name="user_id" placeholder="-- Select employee --"
                            :options="\App\Models\User::orderBy('name')->pluck('name', 'id')" required />
                        <x-input label="Assigned Date" name="assigned_at" type="date" value="{{ now()->format('Y-m-d') }}" required />
                        <x-input label="Condition at Handover" name="condition_out" placeholder="e.g. New, good condition" />
                        <x-button type="submit" class="w-full">Assign Asset</x-button>
                    </form>
                @endif
            </x-card>

            @if ($asset->assignments->count() > 1 || ($asset->assignments->count() === 1 && $asset->currentAssignment === null))
                <x-card title="Assignment History" padding="false">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                                <tr>
                                    <th class="px-4 py-2 text-left">Employee</th>
                                    <th class="px-4 py-2 text-left">From</th>
                                    <th class="px-4 py-2 text-left">Until</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($asset->assignments as $assignment)
                                    <tr>
                                        <td class="px-4 py-2">{{ $assignment->user->name }}</td>
                                        <td class="px-4 py-2 text-gray-500">{{ $assignment->assigned_at->format('d M Y') }}</td>
                                        <td class="px-4 py-2 text-gray-500">{{ $assignment->returned_at?->format('d M Y') ?? 'Active' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </x-card>
            @endif
        </div>

        <x-card title="Ticket History" class="lg:col-span-2" padding="false">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                        <tr>
                            <th class="px-5 py-3 text-left">Ticket #</th>
                            <th class="px-5 py-3 text-left">Title</th>
                            <th class="px-5 py-3 text-left">Status</th>
                            <th class="px-5 py-3 text-left">Created</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($asset->tickets as $ticket)
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-3 font-medium"><a href="{{ route('tickets.show', $ticket) }}" class="text-primary-600 hover:underline">{{ $ticket->ticket_number }}</a></td>
                                <td class="px-5 py-3">{{ $ticket->title }}</td>
                                <td class="px-5 py-3"><x-badge :color="$ticket->statusBadgeColor()">{{ ucwords(str_replace('_',' ',$ticket->status)) }}</x-badge></td>
                                <td class="px-5 py-3 text-gray-500">{{ $ticket->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">No tickets recorded for this asset.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>
</x-layout>
