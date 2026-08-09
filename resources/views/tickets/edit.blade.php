<x-layout title="Edit Ticket">
    <x-card>
        <form method="POST" action="{{ route('tickets.update', $ticket) }}" enctype="multipart/form-data" class="space-y-5 max-w-2xl">
            @csrf
            @method('PUT')
            <x-input label="Title" name="title" required value="{{ old('title', $ticket->title) }}" />

            <x-select label="Related Asset" name="asset_id" placeholder="-- Select asset (optional) --"
                :options="$assets->pluck('asset_name', 'id')" :selected="$ticket->asset_id" />

            <x-select label="Priority" name="priority" required
                :options="['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent']"
                :selected="$ticket->priority" />

            <x-textarea label="Description" name="description" required rows="5">{{ old('description', $ticket->description) }}</x-textarea>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Add more photos</label>
                <input type="file" name="photos[]" multiple accept="image/*" class="w-full text-sm rounded-lg border-gray-300">
            </div>

            <div class="flex gap-3">
                <x-button type="submit">Save Changes</x-button>
                <a href="{{ route('tickets.show', $ticket) }}"><x-button type="button" variant="secondary">Cancel</x-button></a>
            </div>
        </form>
    </x-card>
</x-layout>
