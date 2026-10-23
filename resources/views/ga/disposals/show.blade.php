<x-layout title="Disposal Request Detail">
    <div class="max-w-4xl">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Disposal Request Detail</h2>
                <p class="text-slate-600 text-sm mt-1">{{ $asset->code_ga }} - {{ $asset->asset_name }}</p>
            </div>
            <div>
                @if($asset->disposal_status === 'pending')
                    <x-badge color="yellow">Pending Approval</x-badge>
                @elseif($asset->disposal_status === 'approved')
                    <x-badge color="green">Approved</x-badge>
                @elseif($asset->disposal_status === 'rejected')
                    <x-badge color="red">Rejected</x-badge>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            {{-- Asset Information --}}
            <x-card title="Asset Information">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-slate-500">Code GA</dt>
                        <dd class="font-medium text-slate-900">{{ $asset->code_ga }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Asset Name</dt>
                        <dd class="font-medium text-slate-900">{{ $asset->asset_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Category</dt>
                        <dd class="font-medium text-slate-900">{{ $asset->category ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Location</dt>
                        <dd class="font-medium text-slate-900">{{ $asset->location ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Current Status</dt>
                        <dd class="font-medium text-slate-900">{{ ucfirst($asset->status) }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Serial Number</dt>
                        <dd class="font-medium text-slate-900">{{ $asset->serial_number ?? '-' }}</dd>
                    </div>
                </dl>
            </x-card>

            {{-- Disposal Request Information --}}
            <x-card title="Disposal Request">
                <dl class="grid grid-cols-1 gap-4 text-sm">
                    <div>
                        <dt class="text-slate-500 mb-1">Disposal Reason</dt>
                        <dd class="font-medium text-slate-900">{{ $asset->disposal_reason }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 mb-1">Detailed Explanation</dt>
                        <dd class="text-slate-800 whitespace-pre-line">{{ $asset->disposal_reason_detail }}</dd>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <dt class="text-slate-500">Requested By</dt>
                            <dd class="font-medium text-slate-900">{{ $asset->disposalRequestedBy?->name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Requested Date</dt>
                            <dd class="font-medium text-slate-900">{{ $asset->disposal_requested_at?->format('d M Y, H:i') ?? '-' }}</dd>
                        </div>
                    </div>
                    @if($asset->disposal_document_path)
                        <div>
                            <dt class="text-slate-500 mb-2">Supporting Document (BA Barang Rusak)</dt>
                            <dd>
                                <a href="{{ asset('storage/' . $asset->disposal_document_path) }}" 
                                   target="_blank"
                                   class="inline-flex items-center gap-2 px-3 py-2 bg-slate-100 hover:bg-slate-200 rounded-lg text-sm transition-colors">
                                    <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                    </svg>
                                    Download Document
                                </a>
                            </dd>
                        </div>
                    @endif
                </dl>
            </x-card>

            {{-- Approval Status --}}
            @if($asset->disposal_status !== 'pending')
                <x-card title="Approval Information">
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <dt class="text-slate-500">Status</dt>
                            <dd class="font-medium text-slate-900">{{ ucfirst($asset->disposal_status) }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">{{ $asset->disposal_status === 'approved' ? 'Approved' : 'Rejected' }} By</dt>
                            <dd class="font-medium text-slate-900">{{ $asset->disposalApprovedBy?->name ?? '-' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-slate-500">{{ $asset->disposal_status === 'approved' ? 'Approved' : 'Rejected' }} Date</dt>
                            <dd class="font-medium text-slate-900">{{ $asset->disposal_approved_at?->format('d M Y, H:i') ?? '-' }}</dd>
                        </div>
                        @if($asset->disposal_status === 'rejected' && $asset->disposal_rejection_reason)
                            <div class="sm:col-span-2">
                                <dt class="text-slate-500 mb-1">Rejection Reason</dt>
                                <dd class="text-slate-800 whitespace-pre-line bg-red-50 border border-red-200 rounded-lg p-3">{{ $asset->disposal_rejection_reason }}</dd>
                            </div>
                        @endif
                    </dl>
                </x-card>
            @endif

            {{-- Actions (Only for pending requests by GA) --}}
            @if($asset->disposal_status === 'pending' && auth()->user()->isGa())
                <x-card title="GA Actions">
                    <div class="flex gap-3">
                        <form method="POST" action="{{ route('ga.disposals.approve', $asset) }}" class="flex-1">
                            @csrf @method('PATCH')
                            <button type="submit" 
                                    onclick="return confirm('Are you sure you want to approve this disposal request? Asset status will be changed to RETIRED.')"
                                    class="w-full px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors font-medium">
                                ✓ Approve Disposal
                            </button>
                        </form>
                        
                        <button type="button"
                                @click="$refs.rejectModal.showModal()"
                                class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors font-medium">
                            ✗ Reject Request
                        </button>
                    </div>

                    {{-- Reject Modal --}}
                    <dialog x-ref="rejectModal" class="rounded-lg p-6 backdrop:bg-black/50 max-w-md">
                        <form method="POST" action="{{ route('ga.disposals.reject', $asset) }}">
                            @csrf @method('PATCH')
                            <h3 class="text-lg font-semibold text-slate-900 mb-4">Reject Disposal Request</h3>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-slate-700 mb-2">Rejection Reason *</label>
                                <textarea name="rejection_reason" 
                                          rows="4" 
                                          required
                                          class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500"
                                          placeholder="Explain why this disposal request is rejected..."></textarea>
                            </div>
                            <div class="flex gap-3">
                                <button type="button" 
                                        @click="$refs.rejectModal.close()"
                                        class="flex-1 px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg transition-colors">
                                    Cancel
                                </button>
                                <button type="submit" 
                                        class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors">
                                    Confirm Reject
                                </button>
                            </div>
                        </form>
                    </dialog>
                </x-card>
            @endif

            {{-- Back Button --}}
            <div>
                <a href="{{ route('ga.disposals.index') }}">
                    <x-button type="button" variant="secondary">← Back to Disposal List</x-button>
                </a>
            </div>
        </div>
    </div>
</x-layout>
