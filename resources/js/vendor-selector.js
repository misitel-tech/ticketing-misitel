// Vendor Selector Component with Cascading Dropdowns
window.createVendorSelector = function(options = {}) {
    return {
        // Data
        provinsiList: [],
        kotaList: [],
        vendorList: [],
        
        // Selected values
        selectedProvinsi: options.initialProvinsi || '',
        selectedKota: options.initialKota || '',
        selectedVendor: options.initialVendor || '',
        
        // Loading states
        loadingKota: false,
        loadingVendors: false,
        
        // Options
        onVendorSelected: options.onVendorSelected || (() => {}),
        showFullAddress: options.showFullAddress !== false,
        
        // Initialize
        async init() {
            await this.loadProvinsi();
            
            // If initial values provided, load dependent data
            if (this.selectedProvinsi) {
                await this.loadKota();
                if (this.selectedKota) {
                    await this.loadVendors();
                }
            }
        },
        
        // Load provinsi list
        async loadProvinsi() {
            try {
                const response = await axios.get('/api/locations/provinsi');
                this.provinsiList = response.data;
            } catch (error) {
                console.error('Error loading provinsi:', error);
                this.$dispatch('vendor-selector-error', { 
                    message: 'Failed to load provinsi data' 
                });
            }
        },
        
        // Load kota when provinsi changes
        async loadKota() {
            if (!this.selectedProvinsi) {
                this.kotaList = [];
                this.selectedKota = '';
                this.vendorList = [];
                this.selectedVendor = '';
                return;
            }
            
            this.loadingKota = true;
            this.selectedKota = '';
            this.vendorList = [];
            this.selectedVendor = '';
            
            try {
                const response = await axios.get('/api/locations/kota', {
                    params: { provinsi: this.selectedProvinsi }
                });
                this.kotaList = response.data;
            } catch (error) {
                console.error('Error loading kota:', error);
                this.kotaList = [];
                this.$dispatch('vendor-selector-error', { 
                    message: 'Failed to load kota data' 
                });
            } finally {
                this.loadingKota = false;
            }
        },
        
        // Load vendors when kota changes
        async loadVendors() {
            if (!this.selectedKota) {
                this.vendorList = [];
                this.selectedVendor = '';
                return;
            }
            
            this.loadingVendors = true;
            this.selectedVendor = '';
            
            try {
                const response = await axios.get('/api/vendors/by-location', {
                    params: { 
                        provinsi: this.selectedProvinsi,
                        kota: this.selectedKota 
                    }
                });
                this.vendorList = response.data;
                
                // If only one vendor, auto-select it
                if (this.vendorList.length === 1) {
                    this.selectedVendor = this.vendorList[0].id;
                    this.onVendorChange();
                }
            } catch (error) {
                console.error('Error loading vendors:', error);
                this.vendorList = [];
                this.$dispatch('vendor-selector-error', { 
                    message: 'Failed to load vendor data' 
                });
            } finally {
                this.loadingVendors = false;
            }
        },
        
        // Handle vendor selection change
        onVendorChange() {
            if (!this.selectedVendor) {
                this.onVendorSelected(null);
                return;
            }
            
            const vendor = this.vendorList.find(v => v.id == this.selectedVendor);
            if (vendor) {
                this.onVendorSelected(vendor);
                
                // Dispatch event for external listeners
                this.$dispatch('vendor-changed', {
                    vendor: vendor,
                    formData: {
                        vendor_id: vendor.id,
                        vendor_name: vendor.name,
                        vendor_address: vendor.address,
                        vendor_phone: vendor.phone
                    }
                });
            }
        },
        
        // Get selected vendor data
        getSelectedVendor() {
            if (!this.selectedVendor) return null;
            return this.vendorList.find(v => v.id == this.selectedVendor);
        },
        
        // Format vendor display text
        formatVendorDisplay(vendor) {
            if (!vendor) return '';
            
            let display = vendor.name;
            if (this.showFullAddress && vendor.address) {
                display += ` - ${vendor.address}`;
            }
            if (vendor.phone) {
                display += ` (${vendor.phone})`;
            }
            return display;
        },
        
        // Reset all selections
        reset() {
            this.selectedProvinsi = '';
            this.selectedKota = '';
            this.selectedVendor = '';
            this.kotaList = [];
            this.vendorList = [];
        }
    }
}