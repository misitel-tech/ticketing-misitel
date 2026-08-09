@php $asset = $asset ?? null; @endphp
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <x-input label="Asset Code" name="asset_code" required value="{{ old('asset_code', $asset->asset_code ?? '') }}" />
    <x-input label="Asset Name" name="asset_name" required value="{{ old('asset_name', $asset->asset_name ?? '') }}" />
    <x-input label="Category" name="category" value="{{ old('category', $asset->category ?? '') }}" />
    <x-input label="Brand" name="brand" value="{{ old('brand', $asset->brand ?? '') }}" />
    <x-input label="Model" name="model" value="{{ old('model', $asset->model ?? '') }}" />
    <x-input label="Serial Number" name="serial_number" value="{{ old('serial_number', $asset->serial_number ?? '') }}" />
    <x-input label="Location" name="location" value="{{ old('location', $asset->location ?? '') }}" />
    <x-select label="Status" name="status" required
        :options="['active' => 'Active', 'in_repair' => 'In Repair', 'retired' => 'Retired']"
        :selected="$asset->status ?? 'active'" />
    <x-input label="Purchase Date" name="purchase_date" type="date" value="{{ old('purchase_date', optional($asset->purchase_date ?? null)->format('Y-m-d')) }}" />
    <x-input label="Warranty End Date" name="warranty_end_date" type="date" value="{{ old('warranty_end_date', optional($asset->warranty_end_date ?? null)->format('Y-m-d')) }}" />
</div>
<x-textarea label="Notes" name="notes" rows="3">{{ old('notes', $asset->notes ?? '') }}</x-textarea>
