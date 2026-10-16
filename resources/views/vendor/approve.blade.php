<x-layout title="Vendor Consultation - {{ $ticket->ticket_number }}">
    <div class="max-w-2xl mx-auto">
        <x-card>
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-slate-900 mb-2">Vendor Consultation Result</h2>
                <p class="text-sm text-slate-600">Ticket: <span class="font-medium">{{ $ticket->ticket_number }}</span></p>
                <p class="text-sm text-slate-600">Asset: <span class="font-medium">{{ $ticket->asset->asset_name ?? 'N/A' }}</span></p>
            </div>

            <!-- Vendor Info -->
            <div class="bg-slate-50 rounded-lg p-4 mb-6">
                <h3 class="font-medium text-slate-900 mb-3">Assigned Vendor</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="font-medium text-slate-700">Name:</span> 
                        <span class="text-slate-900">{{ $vendorProcess->vendor_name }}</span>
                    </div>
                    @if($vendorProcess->vendor->phone ?? null)
                        <div>
                            <span class="font-medium text-slate-700">Phone:</span> 
                            <a href="tel:{{ $vendorProcess->vendor->phone }}" class="text-primary-600 hover:underline">{{ $vendorProcess->vendor->phone }}</a>
                        </div>
                    @endif
                    @if($vendorProcess->vendor_address)
                        <div class="sm:col-span-2">
                            <span class="font-medium text-slate-700">Address:</span>
                            <span class="text-slate-900">{{ $vendorProcess->vendor_address }}</span>
                        </div>
                    @endif
                    <div>
                        <span class="font-medium text-slate-700">Sent Date:</span> 
                        <span class="text-slate-900">{{ $vendorProcess->sent_date->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Approval Form -->
            <form method="POST" action="{{ route('vendor.confirm', $ticket) }}" class="space-y-4">
                @csrf
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-input 
                        label="Repair Cost (Rp)" 
                        name="repair_cost" 
                        type="number" 
                        step="1000" 
                        min="0"
                        required 
                        placeholder="5000000"
                        value="{{ old('repair_cost') }}" 
                    />
                    
                    <x-input 
                        label="Estimated Days" 
                        name="estimated_days" 
                        type="number" 
                        min="1"
                        required 
                        placeholder="7"
                        value="{{ old('estimated_days') }}" 
                    />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-input 
                        label="Expected Return Date" 
                        name="expected_return_date" 
                        type="date" 
                        value="{{ old('expected_return_date') }}" 
                    />
                </div>

                <x-textarea 
                    label="Vendor Notes" 
                    name="vendor_notes" 
                    rows="3"
                    placeholder="Results from vendor consultation, repair scope, conditions, etc."
                >{{ old('vendor_notes') }}</x-textarea>

                <div class="flex flex-col sm:flex-row gap-3 pt-4">
                    <x-button type="submit" class="flex-1">
                        ✅ Approve & Start Repair
                    </x-button>
                    <button type="button" onclick="showCancelForm()" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg">
                        ❌ Cancel Vendor
                    </button>
                </div>
            </form>

            <!-- Cancel Form (Hidden by default) -->
            <div id="cancelForm" class="hidden mt-6 border-t pt-6">
                <form method="POST" action="{{ route('vendor.cancel', $ticket) }}">
                    @csrf
                    <h3 class="font-medium text-red-900 mb-3">Cancel Vendor Assignment</h3>
                    <x-textarea 
                        label="Cancellation Reason" 
                        name="cancel_reason" 
                        rows="3"
                        required
                        placeholder="e.g., Price too high, vendor cannot handle, not available, etc."
                    ></x-textarea>
                    
                    <div class="flex gap-3 mt-4">
                        <x-button type="submit" class="bg-red-600 hover:bg-red-700">
                            Confirm Cancel
                        </x-button>
                        <button type="button" onclick="hideCancelForm()" class="bg-slate-500 hover:bg-slate-600 text-white font-medium py-2 px-4 rounded-lg">
                            Back
                        </button>
                    </div>
                </form>
            </div>
        </x-card>
    </div>

    <script>
        function showCancelForm() {
            document.getElementById('cancelForm').classList.remove('hidden');
        }
        
        function hideCancelForm() {
            document.getElementById('cancelForm').classList.add('hidden');
        }
    </script>
</x-layout>