<x-layout title="Vendor Process - {{ $ticket->ticket_number }}">
    <x-card title="Update Vendor Process for {{ $ticket->ticket_number }}">
        <form method="POST" action="{{ route('vendor.update', $ticket) }}" class="space-y-5 max-w-xl">
            @csrf
            @method('PATCH')
            <x-input label="Actual Return Date" name="actual_return_date" type="date" required value="{{ old('actual_return_date', now()->format('Y-m-d')) }}" />
            <x-input label="Repair Cost" name="repair_cost" type="number" step="0.01" min="0" value="{{ old('repair_cost', $vendorProcess->repair_cost ?? '') }}" />
            <x-textarea label="Vendor Notes" name="vendor_notes" rows="3">{{ old('vendor_notes', $vendorProcess->vendor_notes ?? '') }}</x-textarea>
            <div class="flex gap-3">
                <x-button type="submit">Mark Item Returned</x-button>
                <a href="{{ route('tickets.show', $ticket) }}"><x-button type="button" variant="secondary">Cancel</x-button></a>
            </div>
        </form>
    </x-card>
</x-layout>
