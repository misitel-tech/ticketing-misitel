<x-layout title="Replacement Request #{{ $replacementRequest->id }}">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <x-card title="Request Details">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-slate-500">Ticket</dt><dd class="font-medium">
                        <a href="{{ route('tickets.show', $replacementRequest->ticket) }}" class="text-primary-600 hover:underline">{{ $replacementRequest->ticket->ticket_number }}</a>
                    </dd></div>
                    <div><dt class="text-slate-500">Asset</dt><dd class="font-medium">{{ $replacementRequest->asset->asset_name }}</dd></div>
                    <div><dt class="text-slate-500">Requested By</dt><dd class="font-medium">{{ $replacementRequest->requestedBy->name }}</dd></div>
                    <div><dt class="text-slate-500">Requested At</dt><dd class="font-medium">{{ $replacementRequest->created_at->format('d M Y, H:i') }}</dd></div>
                    <div><dt class="text-slate-500">Book Value (at request)</dt><dd class="font-medium">Rp {{ number_format($replacementRequest->book_value_at_request ?? 0, 0, ',', '.') }}</dd></div>
                    <div><dt class="text-slate-500">Vendor Quote</dt><dd class="font-medium">Rp {{ number_format($replacementRequest->vendor_quote_cost ?? 0, 0, ',', '.') }}</dd></div>
                    @if ($replacementRequest->estimated_replacement_cost)
                        <div><dt class="text-slate-500">Est. Replacement Cost</dt><dd class="font-medium">Rp {{ number_format($replacementRequest->estimated_replacement_cost, 0, ',', '.') }}</dd></div>
                    @endif
                    <div class="sm:col-span-2"><dt class="text-slate-500">Reason</dt><dd class="font-medium whitespace-pre-line">{{ $replacementRequest->reason }}</dd></div>
                </dl>
            </x-card>

            @if ($replacementRequest->approvedBy)
                <x-card title="Approval">
                    <p class="text-sm">
                        <span class="font-medium">{{ ucfirst($replacementRequest->status) }}</span> by
                        {{ $replacementRequest->approvedBy->name }} on {{ $replacementRequest->approved_at->format('d M Y, H:i') }}
                    </p>
                    @if ($replacementRequest->notes)
                        <p class="text-sm text-slate-500 mt-2">{{ $replacementRequest->notes }}</p>
                    @endif
                </x-card>
            @endif
        </div>

        <div class="space-y-6">
            <x-card title="Status">
                <x-badge :color="$replacementRequest->statusBadgeColor()">{{ ucfirst($replacementRequest->status) }}</x-badge>

                @if ($replacementRequest->status === 'pending' && (auth()->user()->isIt() || auth()->user()->isProcurement()))
                    <div class="mt-4 space-y-3">
                        <form method="POST" action="{{ route('replacement-requests.approve', $replacementRequest) }}">
                            @csrf @method('PATCH')
                            <x-button type="submit" class="w-full">Approve</x-button>
                        </form>
                        <form method="POST" action="{{ route('replacement-requests.reject', $replacementRequest) }}">
                            @csrf @method('PATCH')
                            <x-textarea label="Reason for rejection (optional)" name="notes" rows="2" class="mb-2" />
                            <x-button type="submit" variant="danger" class="w-full">Reject</x-button>
                        </form>
                    </div>
                @endif

                @if ($replacementRequest->status === 'approved' && auth()->user()->isProcurement())
                    <form method="POST" action="{{ route('replacement-requests.purchased', $replacementRequest) }}" class="mt-4">
                        @csrf @method('PATCH')
                        <x-button type="submit" class="w-full">Mark as Purchased</x-button>
                    </form>
                @endif
            </x-card>
        </div>
    </div>
</x-layout>
