<x-layout title="Request Asset Disposal">
    <div class="max-w-2xl">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-900">Request Asset Disposal</h2>
            <p class="text-slate-600 text-sm mt-1">Submit a disposal request to GA for approval</p>
        </div>

        <x-card title="Asset Information">
            <dl class="grid grid-cols-2 gap-4 text-sm mb-4">
                <div>
                    <dt class="text-slate-500">Code GA</dt>
                    <dd class="font-medium text-slate-900">{{ $asset->code_ga }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Asset Name</dt>
                    <dd class="font-medium text-slate-900">{{ $asset->asset_name }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Category</dt>
                    <dd class="font-medium text-slate-900">{{ $asset->category ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Current Status</dt>
                    <dd class="font-medium text-slate-900">{{ ucfirst($asset->status) }}</dd>
                </div>
            </dl>
        </x-card>

        <form method="POST" action="{{ route('assets.disposal.store', $asset) }}" enctype="multipart/form-data" class="space-y-6 mt-6">
            @csrf

            <x-card title="Disposal Request Details">
                <div class="space-y-4">
                    <x-select 
                        label="Disposal Reason *" 
                        name="disposal_reason" 
                        required
                        :options="[
                            'Rusak Parah' => 'Rusak Parah',
                            'Hilang' => 'Hilang',
                            'Tidak Ekonomis' => 'Tidak Ekonomis',
                            'Expired' => 'Expired',
                            'Lainnya' => 'Lainnya'
                        ]"
                        placeholder="-- Select disposal reason --"
                    />

                    <x-textarea 
                        label="Detailed Explanation *" 
                        name="disposal_reason_detail" 
                        required 
                        rows="5"
                        placeholder="Explain in detail why this asset needs to be disposed. Include relevant information such as:&#10;- Current condition&#10;- Repair attempts made&#10;- Cost comparison if applicable&#10;- Any other relevant details"
                    />

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Supporting Document (BA Barang Rusak)
                            <span class="text-slate-400 font-normal">(Optional - PDF, JPG, PNG, max 5MB)</span>
                        </label>
                        <input 
                            type="file" 
                            name="disposal_document" 
                            accept=".pdf,.jpg,.jpeg,.png"
                            class="w-full text-sm text-slate-500
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-lg file:border-0
                                file:text-sm file:font-medium
                                file:bg-primary-50 file:text-primary-700
                                hover:file:bg-primary-100
                                cursor-pointer"
                        />
                        <p class="text-xs text-slate-500 mt-1">Upload BA Barang Rusak or other supporting documents if available</p>
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <h4 class="text-sm font-semibold text-blue-900 mb-2">📋 Process Flow</h4>
                        <ol class="text-sm text-blue-800 space-y-1 list-decimal list-inside">
                            <li>IT submits disposal request with detailed explanation</li>
                            <li>GA reviews the request and supporting documents</li>
                            <li>GA approves or rejects the disposal request</li>
                            <li>If approved, asset status will be changed to "Retired"</li>
                        </ol>
                    </div>
                </div>
            </x-card>

            <div class="flex gap-3">
                <a href="{{ route('assets.show', $asset) }}">
                    <x-button type="button" variant="secondary">Cancel</x-button>
                </a>
                <x-button type="submit">Submit Disposal Request</x-button>
            </div>
        </form>
    </div>
</x-layout>
