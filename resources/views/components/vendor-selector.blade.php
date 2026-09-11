@props([
    'name' => 'vendor_id',
    'selectedVendor' => null,
    'selectedProvinsi' => null,
    'selectedKota' => null,
    'required' => false,
    'showFullAddress' => true,
    'label' => 'Select Vendor',
    'class' => ''
])

<div 
    x-data="createVendorSelector({
        initialProvinsi: '{{ $selectedProvinsi }}',
        initialKota: '{{ $selectedKota }}', 
        initialVendor: '{{ $selectedVendor }}',
        showFullAddress: {{ $showFullAddress ? 'true' : 'false' }},
        onVendorSelected: (vendor) => {
            // Update hidden input
            const input = $refs.vendorInput;
            if (input) {
                input.value = vendor ? vendor.id : '';
                input.dispatchEvent(new Event('change'));
            }
            
            // Dispatch custom event
            $dispatch('vendor-selected', vendor);
        }
    })"
    x-init="init()"
    @vendor-selector-error.window="
        $dispatch('notify', { 
            type: 'error', 
            message: $event.detail.message 
        })
    "
    class="space-y-4 {{ $class }}"
>
    <!-- Hidden Input for Form Submission -->
    <input 
        type="hidden" 
        name="{{ $name }}" 
        x-ref="vendorInput"
        :value="selectedVendor"
        {{ $required ? 'required' : '' }}
    />
    
    <!-- Provinsi Selection -->
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-2">
            Provinsi <span class="text-red-500">*</span>
        </label>
        <select 
            x-model="selectedProvinsi"
            @change="loadKota()"
            class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm"
            required
        >
            <option value="">Pilih Provinsi</option>
            <template x-for="provinsi in provinsiList" :key="provinsi">
                <option :value="provinsi" x-text="provinsi"></option>
            </template>
        </select>
    </div>
    
    <!-- Kota Selection -->
    <div x-show="selectedProvinsi" x-transition.opacity.duration.200ms>
        <label class="block text-sm font-medium text-slate-700 mb-2">
            Kota <span class="text-red-500">*</span>
        </label>
        <div class="relative">
            <select 
                x-model="selectedKota"
                @change="loadVendors()"
                :disabled="loadingKota || kotaList.length === 0"
                class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm disabled:bg-slate-50 disabled:text-slate-400"
                required
            >
                <option value="" x-text="loadingKota ? 'Loading kota...' : (kotaList.length === 0 ? 'No kota available' : 'Pilih Kota')"></option>
                <template x-for="kota in kotaList" :key="kota">
                    <option :value="kota" x-text="kota"></option>
                </template>
            </select>
            
            <!-- Loading Indicator -->
            <div x-show="loadingKota" class="absolute inset-y-0 right-0 flex items-center pr-3">
                <svg class="animate-spin h-4 w-4 text-primary-500" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
        </div>
    </div>
    
    <!-- Vendor Selection -->
    <div x-show="selectedKota" x-transition.opacity.duration.200ms>
        <label class="block text-sm font-medium text-slate-700 mb-2">
            {{ $label }} <span class="text-red-500">*</span>
        </label>
        <div class="relative">
            <select 
                x-model="selectedVendor"
                @change="onVendorChange()"
                :disabled="loadingVendors || vendorList.length === 0"
                class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm disabled:bg-slate-50 disabled:text-slate-400"
                required
            >
                <option value="" x-text="
                    loadingVendors ? 'Loading vendors...' : 
                    (vendorList.length === 0 ? 'No vendors available in this location' : 'Pilih Vendor')
                "></option>
                <template x-for="vendor in vendorList" :key="vendor.id">
                    <option :value="vendor.id" x-text="formatVendorDisplay(vendor)"></option>
                </template>
            </select>
            
            <!-- Loading Indicator -->
            <div x-show="loadingVendors" class="absolute inset-y-0 right-0 flex items-center pr-3">
                <svg class="animate-spin h-4 w-4 text-primary-500" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
        </div>
        
        <!-- Vendor Count Info -->
        <p class="text-xs text-slate-500 mt-1" x-show="!loadingVendors && vendorList.length > 0">
            <span x-text="vendorList.length"></span> vendor(s) available in <span x-text="selectedKota"></span>
        </p>
    </div>
    
    <!-- Selected Vendor Info -->
    <div x-show="getSelectedVendor()" x-transition.opacity.duration.200ms class="p-4 bg-slate-50 rounded-lg border">
        <template x-if="getSelectedVendor()">
            <div>
                <h4 class="font-medium text-slate-900 mb-2" x-text="getSelectedVendor()?.name"></h4>
                <div class="space-y-1 text-sm text-slate-600">
                    <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 mt-0.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span x-text="getSelectedVendor()?.address"></span>
                    </div>
                    <div class="flex items-center gap-2" x-show="getSelectedVendor()?.phone">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21L6.696 11h-.002l-.01.003L6.67 11a1 1 0 01-1.178-.93L5 9.5V5z"/>
                        </svg>
                        <span x-text="getSelectedVendor()?.phone"></span>
                    </div>
                </div>
            </div>
        </template>
    </div>
</div>