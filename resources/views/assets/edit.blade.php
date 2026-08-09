<x-layout title="Edit Asset">
    <x-card>
        <form method="POST" action="{{ route('assets.update', $asset) }}" class="space-y-5 max-w-2xl">
            @csrf
            @method('PUT')
            @include('assets._form')
            <div class="flex gap-3">
                <x-button type="submit">Save Changes</x-button>
                <a href="{{ route('assets.index') }}"><x-button type="button" variant="secondary">Cancel</x-button></a>
            </div>
        </form>
    </x-card>
</x-layout>
