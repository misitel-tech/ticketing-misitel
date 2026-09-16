@php $asset = $asset ?? null; @endphp
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <x-input label="Code GA" name="code_ga" required value="{{ old('code_ga', $asset->code_ga ?? '') }}" />
    <x-input label="Asset Name" name="asset_name" required value="{{ old('asset_name', $asset->asset_name ?? '') }}" />
    <x-input label="Category" name="category" value="{{ old('category', $asset->category ?? '') }}" />
        {{-- hardware --}}
    <x-input label="RAM" name="ram" placeholder="8GB/16GB" value="{{ old('ram', $asset->ram ?? '') }}" />
    <x-input label="Storage" name="storage" placeholder="250GB/512GB" value="{{ old('storage', $asset->storage ?? '') }}" />
        {{-- detail lainnya --}}
    <x-input label="Serial Number" name="serial_number" value="{{ old('serial_number', $asset->serial_number ?? '') }}" />
    <x-input label="Location" name="location" value="{{ old('location', $asset->location ?? '') }}" />
    <x-input label="PIC (Nama Penerima)" name="pic_name" value="{{ old('pic_name', $asset->pic_name ?? '') }}" placeholder="Nama yang menerima/memegang aset ini" />
    @if (isset($asset) && $asset->isDisposed())
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
            <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-500">
                This asset is marked as Disposal. Use "Restore to Active" on the asset detail page to change this.
            </div>
            <input type="hidden" name="status" value="retired">
        </div>
    @else
        <x-select label="Status" name="status" required
            :options="['active' => 'Active', 'in_repair' => 'In Repair', 'pending_verification' => 'Pending Verification']"
            :selected="$asset->status ?? 'active'" />
    @endif
    <x-input label="Purchase Date" name="purchase_date" type="date" value="{{ old('purchase_date', optional($asset->purchase_date ?? null)->format('Y-m-d')) }}" />
    <x-input label="Warranty End Date" name="warranty_end_date" type="date" value="{{ old('warranty_end_date', optional($asset->warranty_end_date ?? null)->format('Y-m-d')) }}" />
    <x-input label="Purchase Price (Rp)" name="purchase_price" type="number" step="0.01" min="0"
        value="{{ old('purchase_price', $asset->purchase_price ?? '') }}" />
    <x-input label="Useful Life (years)" name="useful_life_years" type="number" min="1" max="20"
        value="{{ old('useful_life_years', $asset->useful_life_years ?? 4) }}" />
</div>
<x-textarea label="Notes" name="notes" rows="3">{{ old('notes', $asset->notes ?? '') }}</x-textarea>
