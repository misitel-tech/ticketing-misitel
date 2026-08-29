<x-layout title="Ajukan Penggantian - {{ $ticket->ticket_number }}">
    <x-card title="Replacement Request for {{ $ticket->ticket_number }}">
        <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 mb-5 text-sm space-y-1">
            <div><span class="text-slate-500">Asset:</span> <span class="font-medium">{{ $ticket->asset->asset_name }}</span></div>
            <div><span class="text-slate-500">Current Book Value:</span> <span class="font-medium">Rp {{ number_format($ticket->asset->bookValue() ?? 0, 0, ',', '.') }}</span></div>
            <div><span class="text-slate-500">Vendor Quote:</span> <span class="font-medium">Rp {{ number_format($ticket->vendorProcess->repair_cost ?? 0, 0, ',', '.') }}</span></div>
        </div>

        <form method="POST" action="{{ route('replacement-requests.store', $ticket) }}" class="space-y-5 max-w-xl">
            @csrf
            <x-textarea label="Reason" name="reason" required rows="4"
                placeholder="Explain why replacement is recommended over repair">{{ old('reason') }}</x-textarea>

            <x-input label="Estimated Replacement Cost (optional)" name="estimated_replacement_cost" type="number" step="0.01" min="0"
                value="{{ old('estimated_replacement_cost') }}" />

            <div class="flex gap-3">
                <x-button type="submit">Submit Request</x-button>
                <a href="{{ route('tickets.show', $ticket) }}"><x-button type="button" variant="secondary">Cancel</x-button></a>
            </div>
        </form>
    </x-card>
</x-layout>
