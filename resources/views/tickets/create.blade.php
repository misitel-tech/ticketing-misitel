<x-layout title="New Ticket">
    <x-card>
        <form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data" class="space-y-5 max-w-2xl"
            x-data="{
                assets: {{ Illuminate\Support\Js::from($assets->mapWithKeys(fn ($a) => [$a->id => [
                    'code' => $a->asset_code,
                    'name' => $a->asset_name,
                    'brand' => $a->brand,
                    'model' => $a->model,
                    'category' => $a->category,
                    'status' => $a->status,
                ]])) }},
                assetId: '{{ old('asset_id') }}',
                get asset() { return this.assets[this.assetId] ?? null }
            }">
            @csrf
            <x-input label="Title" name="title" required value="{{ old('title') }}" placeholder="Short summary of the issue" />

            <div>
                <label for="asset_id" class="block text-sm font-medium text-slate-700 mb-1">Related Asset</label>
                <select name="asset_id" id="asset_id" x-model="assetId"
                    class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm">
                    <option value="">-- Select asset (optional) --</option>
                    @foreach ($assets as $asset)
                        <option value="{{ $asset->id }}" @selected(old('asset_id') == $asset->id)>
                            {{ $asset->asset_code }} &mdash; {{ $asset->brand ?? 'No Brand' }}{{ $asset->model ? ' ' . $asset->model : '' }} ({{ $asset->asset_name }})
                        </option>
                    @endforeach
                </select>
                @error('asset_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror

                {{-- Live preview of the selected asset's codeGA / brand, pulled from the dropdown above --}}
                <div x-show="asset" x-cloak class="mt-2 rounded-lg border border-primary-100 bg-primary-50 px-3 py-2.5 text-xs text-slate-700 grid grid-cols-2 gap-x-4 gap-y-1">
                    <div><span class="text-slate-500">Kode Aset (codeGA):</span> <span class="font-semibold text-slate-900" x-text="asset?.code"></span></div>
                    <div><span class="text-slate-500">Merk / Model:</span> <span class="font-semibold text-slate-900" x-text="(asset?.brand || '-') + ' ' + (asset?.model || '')"></span></div>
                    <div><span class="text-slate-500">Kategori:</span> <span class="font-medium text-slate-800" x-text="asset?.category || '-'"></span></div>
                    <div><span class="text-slate-500">Status:</span> <span class="font-medium text-slate-800" x-text="asset?.status"></span></div>
                </div>
            </div>

            <x-select label="Priority" name="priority" required
                :options="['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent']"
                selected="medium" />

            <x-textarea label="Description" name="description" required rows="5" placeholder="Describe the issue in detail">{{ old('description') }}</x-textarea>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Photo(s) of the damage</label>
                <input type="file" name="photos[]" multiple accept="image/*" class="w-full text-sm rounded-lg border-slate-300">
                <p class="text-xs text-slate-400 mt-1">Up to 5 images, max 4MB each.</p>
                @error('photos.*')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex gap-3">
                <x-button type="submit">Submit Ticket</x-button>
                <a href="{{ route('tickets.index') }}"><x-button type="button" variant="secondary">Cancel</x-button></a>
            </div>
        </form>
    </x-card>
</x-layout>
