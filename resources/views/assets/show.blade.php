<x-layout title="Asset {{ $asset->code_ga }}">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1 space-y-6">
            <x-card title="Asset Details">
                <dl class="space-y-3 text-sm">
                    {{-- ASSET --}}
                    <div><dt class="text-slate-500">Code GA</dt><dd class="font-medium">{{ $asset->code_ga }}</dd></div>
                    <div><dt class="text-slate-500">Asset Name</dt><dd class="font-medium">{{ $asset->asset_name }}</dd></div>
                    <div><dt class="text-slate-500">Category</dt><dd class="font-medium">{{ $asset->category ?? '-' }}</dd></div>
                    {{-- Detail RAM & Storage --}}
                    <div><dt class="text-slate-500">RAM</dt><dd class="font-medium text-slate-800">{{ $asset->ram ?? '-' }}</dd></div>
                    <div><dt class="text-slate-500">Storage</dt><dd class="font-medium text-slate-800">{{ $asset->storage ?? '-' }}</dd></div>
                    <div><dt class="text-slate-500">Serial Number</dt><dd class="font-medium">{{ $asset->serial_number ?? '-' }}</dd></div>
                    {{-- DETAIL --}}
                    <div><dt class="text-slate-500">PIC (Penerima Barang)</dt>
                        <dd class="font-medium">
                            {{ $asset->pic_name ?: '-' }}
                            @unless ($asset->pic_name)
                                <span class="text-xs text-slate-400 italic font-normal">(Unassigned)</span>
                            @endunless
                        </dd>
                    </div>
                    <div><dt class="text-slate-500">Location</dt><dd class="font-medium">{{ $asset->location ?? '-' }}</dd></div>
                    <div>
                        <dt class="text-slate-500">Warranty Until</dt>
                        <dd>
                            @if ($asset->warranty_end_date)
                                <span class="inline-flex items-center gap-1 rounded-full px-2 py-1 text-xs font-medium {{ $asset->isUnderWarranty() ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $asset->isUnderWarranty() ? '✓' : '✗' }} {{ $asset->warranty_end_date->format('d M Y') }}
                                </span>
                            @else
                                <span class="font-medium text-slate-400">-</span>
                            @endif
                        </dd>
                    </div>
                    <div><dt class="text-slate-500">Status</dt><dd>
                        <x-badge :color="$asset->status === 'active' ? 'green' : ($asset->status === 'in_repair' ? 'orange' : 'red')">
                            {{ $asset->status === 'retired' ? 'Disposal' : ucwords(str_replace('_',' ',$asset->status)) }}
                        </x-badge>
                    </dd></div>
                </dl>
                <div class="flex items-center gap-4 mt-4">
                    <a href="{{ route('assets.edit', $asset) }}" class="text-primary-600 text-sm hover:underline">Edit Asset</a>
                    <button type="button" class="text-red-600 text-sm hover:underline" x-data @click="$dispatch('open-modal-delete-asset')">Delete Asset</button>
                </div>
            </x-card>

            <x-modal id="delete-asset" title="Delete this asset?">
                <p class="text-sm text-slate-600 mb-5">
                    You're about to permanently delete <span class="font-medium text-slate-900">{{ $asset->code_ga }} — {{ $asset->asset_name }}</span>.
                    This can't be undone, and any linked tickets will keep referencing a deleted asset.
                </p>
                <form method="POST" action="{{ route('assets.destroy', $asset) }}" class="flex justify-end gap-3">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="px-4 py-2 rounded-lg text-sm font-medium bg-slate-100 hover:bg-slate-200 border border-slate-300 text-slate-700" @click="open = false">Cancel</button>
                    <x-button type="submit" variant="danger">Yes, delete asset</x-button>
                </form>
            </x-modal>

            <x-card title="Book Value (MBV)">
                @if ($asset->purchase_price)
                    <dl class="space-y-3 text-sm">
                        <div><dt class="text-slate-500">Purchase Price</dt><dd class="font-medium">Rp {{ number_format($asset->purchase_price, 0, ',', '.') }}</dd></div>
                        <div><dt class="text-slate-500">Useful Life</dt><dd class="font-medium">{{ $asset->useful_life_years }} years</dd></div>
                        <div>
                            <dt class="text-slate-500">Current Book Value</dt>
                            <dd class="font-bold text-lg text-slate-900">Rp {{ number_format($asset->bookValue(), 0, ',', '.') }}</dd>
                        </div>
                    </dl>
                    <p class="text-xs text-slate-400 mt-3">Straight-line depreciation. Used to flag when a vendor's repair quote exceeds what the asset is still worth.</p>
                @else
                    <p class="text-sm text-slate-400">No purchase price recorded — edit this asset to add it, so book value can be calculated automatically.</p>
                @endif
            </x-card>

            <x-card title="Current Holder">
                @if ($asset->currentAssignment)
                    <div class="text-sm space-y-2 mb-4">
                        <div><span class="text-slate-500">Held by:</span> <span class="font-medium">{{ $asset->currentAssignment->user->name }}</span></div>
                        <div><span class="text-slate-500">Since:</span> {{ $asset->currentAssignment->assigned_at->format('d M Y') }}</div>
                        @if ($asset->currentAssignment->condition_out)
                            <div><span class="text-slate-500">Condition at handover:</span> {{ $asset->currentAssignment->condition_out }}</div>
                        @endif
                    </div>
                    <form method="POST" action="{{ route('assets.return', $asset) }}" class="space-y-3">
                        @csrf
                        <x-input label="Condition on Return" name="condition_in" placeholder="e.g. Good, minor scratches" />
                        <x-textarea label="Notes" name="notes" rows="2" />
                        <x-button type="submit" variant="secondary" class="w-full">Mark as Returned</x-button>
                    </form>
                @else
                    <p class="text-sm text-slate-400 mb-4">Unassigned — currently in IT storage.</p>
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
                            <thead class="bg-slate-50/80 text-slate-500 text-xs font-semibold uppercase tracking-wide">
                                <tr>
                                    <th class="px-4 py-2 text-left">Employee</th>
                                    <th class="px-4 py-2 text-left">From</th>
                                    <th class="px-4 py-2 text-left">Until</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($asset->assignments as $assignment)
                                    <tr>
                                        <td class="px-4 py-2">{{ $assignment->user->name }}</td>
                                        <td class="px-4 py-2 text-slate-500">{{ $assignment->assigned_at->format('d M Y') }}</td>
                                        <td class="px-4 py-2 text-slate-500">{{ $assignment->returned_at?->format('d M Y') ?? 'Active' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </x-card>
            @endif

            <x-card title="Disposal" id="dispose">
                {{-- GA Approval Workflow Status --}}
                @if($asset->disposal_status)
                    <div class="mb-4 p-3 rounded-lg {{ $asset->disposal_status === 'pending' ? 'bg-yellow-50 border border-yellow-200' : ($asset->disposal_status === 'approved' ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200') }}">
                        <div class="flex items-center gap-2 mb-2">
                            @if($asset->disposal_status === 'pending')
                                <span class="text-yellow-700 font-semibold">⏳ Pending GA Approval</span>
                            @elseif($asset->disposal_status === 'approved')
                                <span class="text-green-700 font-semibold">✓ Approved by GA</span>
                            @else
                                <span class="text-red-700 font-semibold">✗ Rejected by GA</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-600">
                            Requested by <strong>{{ $asset->disposalRequestedBy?->name ?? 'Unknown' }}</strong> 
                            on {{ $asset->disposal_requested_at?->format('d M Y') }}
                        </p>
                        @if($asset->disposal_status !== 'pending')
                            <p class="text-xs text-slate-600 mt-1">
                                {{ $asset->disposal_status === 'approved' ? 'Approved' : 'Rejected' }} by 
                                <strong>{{ $asset->disposalApprovedBy?->name ?? 'Unknown' }}</strong>
                                on {{ $asset->disposal_approved_at?->format('d M Y') }}
                            </p>
                        @endif
                        <a href="{{ route('ga.disposals.show', $asset) }}" class="text-xs text-primary-600 hover:underline mt-2 inline-block">
                            View Disposal Request Details →
                        </a>
                    </div>
                @endif

                @if ($asset->isDisposed())
                    <dl class="space-y-3 text-sm">
                        <div><dt class="text-slate-500">Disposed On</dt><dd class="font-medium">{{ $asset->disposed_at?->format('d M Y, H:i') ?? '-' }}</dd></div>
                        <div><dt class="text-slate-500">Disposed By</dt><dd class="font-medium">{{ $asset->disposedBy->name ?? '-' }}</dd></div>
                        <div><dt class="text-slate-500">Reason</dt><dd class="font-medium whitespace-pre-line">{{ $asset->disposal_reason ?? '-' }}</dd></div>
                    </dl>
                    
                    @if(auth()->user()->isIt())
                        <form method="POST" action="{{ route('assets.restore', $asset) }}" class="mt-4"
                            onsubmit="return confirm('Restore this asset back to Active status?');">
                            @csrf
                            <x-button type="submit" variant="secondary" class="w-full">Restore to Active</x-button>
                        </form>
                    @endif
                @else
                    {{-- NEW: Request GA Approval Flow --}}
                    @if(auth()->user()->isIt() && !$asset->disposal_status)
                        <p class="text-sm text-slate-500 mb-4">Request disposal approval from GA for assets that need to be retired.</p>
                        <a href="{{ route('assets.disposal.create', $asset) }}">
                            <x-button variant="danger" class="w-full">Request Disposal Approval</x-button>
                        </a>
                    @endif

                    {{-- OLD: Direct Disposal (Fallback) --}}
                    @if(auth()->user()->isIt() && !$asset->disposal_status)
                        <div class="mt-4 pt-4 border-t border-slate-200">
                            <p class="text-xs text-slate-400 mb-3">Or mark as disposed directly (bypass GA approval):</p>
                            <form method="POST" action="{{ route('assets.dispose', $asset) }}" class="space-y-3">
                                @csrf
                                <x-textarea label="Disposal Reason" name="disposal_reason" required rows="2" placeholder="e.g. Rusak berat, biaya perbaikan tidak ekonomis" />
                                <x-button type="submit" variant="secondary" class="w-full text-sm">Quick Disposal (No Approval)</x-button>
                            </form>
                        </div>
                    @endif
                @endif
            </x-card>
        </div>

        <x-card title="Ticket History" class="lg:col-span-2" padding="false">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50/80 text-slate-500 text-xs font-semibold uppercase tracking-wide">
                        <tr>
                            <th class="px-5 py-3 text-left">Ticket #</th>
                            <th class="px-5 py-3 text-left">Title</th>
                            <th class="px-5 py-3 text-left">Status</th>
                            <th class="px-5 py-3 text-left">Created</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($asset->tickets as $ticket)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-5 py-3 font-medium"><a href="{{ route('tickets.show', $ticket) }}" class="text-primary-600 hover:underline">{{ $ticket->ticket_number }}</a></td>
                                <td class="px-5 py-3">{{ $ticket->title }}</td>
                                <td class="px-5 py-3"><x-badge :color="$ticket->statusBadgeColor()">{{ ucwords(str_replace('_',' ',$ticket->status)) }}</x-badge></td>
                                <td class="px-5 py-3 text-slate-500">{{ $ticket->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-8 text-center text-slate-400">No tickets recorded for this asset.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>
</x-layout>
