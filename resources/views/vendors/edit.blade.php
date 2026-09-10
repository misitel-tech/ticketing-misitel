<x-layout title="Edit Vendor">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Edit Vendor</h1>
            <p class="text-slate-500 mt-1">Update vendor information</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="px-8 py-6 border-b border-slate-200">
                <h2 class="text-lg font-medium text-slate-900">Vendor Information</h2>
            </div>

            <form method="POST" action="{{ route('vendors.update', $vendor) }}" class="px-8 py-6 space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-2 gap-5">
                    <x-input label="Vendor Name *" name="name" required value="{{ old('name', $vendor->name) }}" />
                    <x-input label="Phone Number *" name="phone" type="tel" required value="{{ old('phone', $vendor->phone) }}" />
                </div>

                <x-textarea label="Address *" name="address" required rows="3" value="{{ old('address', $vendor->address) }}" />

                <div class="grid grid-cols-2 gap-5">
                    <x-input label="Provinsi *" name="provinsi" required value="{{ old('provinsi', $vendor->provinsi) }}" 
                        placeholder="e.g. DKI Jakarta" />
                    <x-input label="Kota *" name="kota" required value="{{ old('kota', $vendor->kota) }}" 
                        placeholder="e.g. Jakarta Pusat" />
                </div>

                <div class="grid grid-cols-2 gap-5">
                    <x-input label="Kecamatan" name="kecamatan" value="{{ old('kecamatan', $vendor->kecamatan) }}" 
                        placeholder="e.g. Menteng" />
                    <x-input label="Kode Pos" name="kode_pos" value="{{ old('kode_pos', $vendor->kode_pos) }}" 
                        placeholder="e.g. 12345" />
                </div>

                <div class="pt-5 border-t border-slate-200">
                    <label class="flex items-center space-x-3">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $vendor->is_active) ? 'checked' : '' }} 
                               class="rounded border-slate-300 text-primary-600">
                        <span class="text-sm font-medium text-slate-700">Active Vendor</span>
                    </label>
                    <p class="text-xs text-slate-400 mt-1">Inactive vendors won't appear in dropdown selections.</p>
                </div>

                <div class="flex gap-3 pt-4 border-t border-slate-200">
                    <x-button type="submit">Update Vendor</x-button>
                    <a href="{{ route('vendors.show', $vendor) }}"><x-button type="button" variant="secondary">Cancel</x-button></a>
                </div>
            </form>
        </div>
    </div>
</x-layout>