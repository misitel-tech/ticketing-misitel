<x-layout title="Add New Vendor">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Add New Vendor</h1>
            <p class="text-slate-500 mt-1">Create a new vendor for procurement and repair processes</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="px-8 py-6 border-b border-slate-200">
                <h2 class="text-lg font-medium text-slate-900">Vendor Information</h2>
            </div>

            <form method="POST" action="{{ route('vendors.store') }}" class="px-8 py-6 space-y-5">
                @csrf

                <div class="grid grid-cols-2 gap-5">
                    <x-input label="Vendor Name *" name="name" required value="{{ old('name') }}" />
                    <x-input label="Vendor Type *" name="vendor_type" required as="select">
                        <option value="">Select Type</option>
                        <option value="general" {{ old('vendor_type') === 'general' ? 'selected' : '' }}>General</option>
                        <option value="repair" {{ old('vendor_type') === 'repair' ? 'selected' : '' }}>Repair</option>
                        <option value="procurement" {{ old('vendor_type') === 'procurement' ? 'selected' : '' }}>Procurement</option>
                    </x-input>
                </div>

                <x-textarea label="Address *" name="address" required rows="3" value="{{ old('address') }}" />

                <div class="grid grid-cols-2 gap-5">
                    <x-input label="Contact Person" name="contact_person" value="{{ old('contact_person') }}" />
                    <x-input label="Phone Number" name="phone" type="tel" value="{{ old('phone') }}" />
                </div>

                <x-input label="Email Address" name="email" type="email" value="{{ old('email') }}" />

                <div class="pt-5 border-t border-slate-200">
                    <label class="flex items-center space-x-3">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} 
                               class="rounded border-slate-300 text-primary-600">
                        <span class="text-sm font-medium text-slate-700">Active Vendor</span>
                    </label>
                    <p class="text-xs text-slate-400 mt-1">Inactive vendors won't appear in dropdown selections.</p>
                </div>

                <x-textarea label="Notes" name="notes" rows="3" value="{{ old('notes') }}" 
                    placeholder="Additional information about the vendor..." />

                <div class="flex gap-3 pt-4 border-t border-slate-200">
                    <x-button type="submit">Create Vendor</x-button>
                    <a href="{{ route('vendors.index') }}"><x-button type="button" variant="secondary">Cancel</x-button></a>
                </div>
            </form>
        </div>
    </div>
</x-layout>