<x-layout title="New Ticket">
    <x-card>
        <form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data" class="space-y-5 max-w-2xl">
            @csrf
            <x-input label="Title" name="title" required value="{{ old('title') }}" placeholder="Short summary of the issue" />

            <x-select label="Related Asset" name="asset_id" placeholder="-- Select asset (optional) --"
                :options="$assets->pluck('asset_name', 'id')" />

            <x-select label="Priority" name="priority" required
                :options="['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent']"
                selected="medium" />

            <x-textarea label="Description" name="description" required rows="5" placeholder="Describe the issue in detail">{{ old('description') }}</x-textarea>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Photo(s) of the damage</label>
                <input type="file" name="photos[]" multiple accept="image/*" class="w-full text-sm rounded-lg border-gray-300">
                <p class="text-xs text-gray-400 mt-1">Up to 5 images, max 4MB each.</p>
                @error('photos.*')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex gap-3">
                <x-button type="submit">Submit Ticket</x-button>
                <a href="{{ route('tickets.index') }}"><x-button type="button" variant="secondary">Cancel</x-button></a>
            </div>
        </form>
    </x-card>
</x-layout>
