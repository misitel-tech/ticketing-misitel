<x-layout title="Ticket {{ $ticket->ticket_number }}">

    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-xl font-bold text-slate-900">{{ $ticket->ticket_number }}</h2>
            <p class="text-slate-500 text-sm">Created {{ $ticket->created_at->format('d M Y, H:i') }} by {{ $ticket->user->name ?? '-' }}</p>
        </div>
        <div class="flex items-center gap-2">
            <x-badge :color="$ticket->priorityBadgeColor()">{{ ucfirst($ticket->priority) }} priority</x-badge>
            <x-badge :color="$ticket->statusBadgeColor()">{{ ucwords(str_replace('_',' ',$ticket->status)) }}</x-badge>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">

            <x-card title="Ticket Details">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-slate-500">Title</dt>
                        <dd class="font-medium text-slate-800">{{ $ticket->title }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Asset</dt>
                        <dd class="font-medium text-slate-800">
                            @if ($ticket->asset)
                                {{ $ticket->asset->code_ga }} &mdash; {{ $ticket->asset->ram }} {{ $ticket->asset->storage }}
                                <span class="block text-xs font-normal text-slate-500">{{ $ticket->asset->asset_name }}</span>
                            @else
                                -
                            @endif
                        </dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-slate-500">Description</dt>
                        <dd class="text-slate-800 whitespace-pre-line">{{ $ticket->description }}</dd>
                    </div>
                    @if ($ticket->diagnosis)
                        <div class="sm:col-span-2">
                            <dt class="text-slate-500">IT Diagnosis</dt>
                            <dd class="text-slate-800 whitespace-pre-line">{{ $ticket->diagnosis }}</dd>
                        </div>
                    @endif
                    @if (!is_null($ticket->is_warranty))
                        <div>
                            <dt class="text-slate-500">Warranty</dt>
                            <dd class="font-medium text-slate-800">{{ $ticket->is_warranty ? 'Still under warranty' : 'Not under warranty' }}</dd>
                        </div>
                    @endif
                    @if ($ticket->resolution)
                        <div class="sm:col-span-2">
                            <dt class="text-slate-500">Resolution</dt>
                            <dd class="text-slate-800 whitespace-pre-line">{{ $ticket->resolution }}</dd>
                        </div>
                    @endif
                </dl>

                @if (auth()->id() === $ticket->user_id && in_array($ticket->status, ['open']))
                    <div class="mt-4">
                        <a href="{{ route('tickets.edit', $ticket) }}" class="text-primary-600 text-sm hover:underline">Edit ticket</a>
                    </div>
                @endif
            </x-card>

            @if ($ticket->attachments->count())
                <x-card title="Attachments">
                    <x-lightbox :attachments="$ticket->attachments">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach ($ticket->attachments as $index => $attachment)
                                <button type="button"
                                        @click.prevent="open({{ $index }})"
                                        class="group relative hover:scale-105 transition-transform duration-200 focus:outline-none focus:ring-2 focus:ring-primary-500 rounded-lg">
                                    @if ($attachment->isImage())
                                        {{-- Image Thumbnail --}}
                                        <img src="{{ $attachment->url() }}" 
                                             alt="{{ $attachment->file_name }}" 
                                             class="w-full h-48 object-cover rounded-lg border border-slate-200 group-hover:border-primary-500 transition-colors">
                                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-2 rounded-b-lg">
                                            <p class="text-xs text-white truncate">{{ $attachment->file_name }}</p>
                                        </div>
                                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors rounded-lg flex items-center justify-center opacity-0 group-hover:opacity-100">
                                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7" />
                                            </svg>
                                        </div>
                                    @elseif ($attachment->isVideo())
                                        {{-- Video Thumbnail --}}
                                        <div class="w-full h-48 rounded-lg border border-slate-200 group-hover:border-primary-500 bg-slate-900 flex items-center justify-center transition-colors">
                                            <svg class="w-12 h-12 text-slate-400 group-hover:text-primary-400 transition-colors" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z" />
                                            </svg>
                                        </div>
                                        <div class="absolute inset-0 bg-black/40 rounded-lg flex items-center justify-center">
                                            <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z" />
                                            </svg>
                                        </div>
                                        <p class="absolute bottom-2 left-2 right-2 text-xs text-white truncate bg-black/60 px-2 py-1 rounded">
                                            🎥 {{ $attachment->file_name }}
                                        </p>
                                    @else
                                        {{-- Unknown File Type --}}
                                        <div class="w-full h-48 rounded-lg border border-slate-200 group-hover:border-primary-500 bg-slate-50 flex items-center justify-center transition-colors">
                                            <div class="text-center">
                                                <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                                </svg>
                                                <p class="text-xs text-slate-600 mt-2">File</p>
                                            </div>
                                        </div>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </x-lightbox>
                </x-card>
            @endif

            {{-- Vendor process info --}}
            @if ($ticket->vendorProcess)
                <x-card title="Vendor Process">
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <dt class="text-slate-500">Vendor Name</dt>
                            <dd class="font-medium">
                                @if ($ticket->vendorProcess->vendor_id)
                                    <a href="{{ route('vendors.show', $ticket->vendorProcess->vendor_id) }}"
                                       class="text-primary-600 hover:underline">
                                        {{ $ticket->vendorProcess->vendor_name }}
                                    </a>
                                    <span class="text-xs text-slate-400 block">From vendor management</span>
                                @else
                                    {{ $ticket->vendorProcess->vendor_name }}
                                    <span class="text-xs text-slate-400 block">Manual entry</span>
                                @endif
                            </dd>
                        </div>
                        <div><dt class="text-slate-500">Vendor Address</dt><dd class="font-medium">{{ $ticket->vendorProcess->vendor_address ?? '-' }}</dd></div>
                        <div><dt class="text-slate-500">Sent Date</dt><dd class="font-medium">{{ optional($ticket->vendorProcess->sent_date)->format('d M Y') }}</dd></div>
                        
                        @if ($ticket->status === 'sent_to_vendor')
                            <div class="sm:col-span-2">
                                <div class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm">
                                    <span class="font-medium text-amber-800">⏳ Waiting for IT consultation</span>
                                    <p class="text-amber-700 mt-1">IT needs to contact this vendor to discuss repair details and costs.</p>
                                </div>
                            </div>
                        @endif
                        
                        @if($ticket->vendorProcess->estimated_days)
                            <div><dt class="text-slate-500">Estimated Days</dt><dd class="font-medium">{{ $ticket->vendorProcess->estimated_days }}</dd></div>
                            <div><dt class="text-slate-500">Expected Return</dt><dd class="font-medium">{{ optional($ticket->vendorProcess->expected_return_date)->format('d M Y') }}</dd></div>
                        @endif
                        <div><dt class="text-slate-500">Actual Return</dt><dd class="font-medium">{{ optional($ticket->vendorProcess->actual_return_date)->format('d M Y') ?? '-' }}</dd></div>
                        @if ($ticket->vendorProcess->repair_cost)
                            <div><dt class="text-slate-500">Repair Cost</dt><dd class="font-medium">Rp {{ number_format($ticket->vendorProcess->repair_cost, 0, ',', '.') }}</dd></div>
                        @endif
                        @if ($ticket->vendorProcess->vendor_notes)
                            <div class="sm:col-span-2"><dt class="text-slate-500">Vendor Notes</dt><dd class="font-medium">{{ $ticket->vendorProcess->vendor_notes }}</dd></div>
                        @endif
                    </dl>

                    @php
                        $bookValue = $ticket->asset?->bookValue();
                        $repairCost = $ticket->vendorProcess->repair_cost;
                        $exceedsBookValue = $repairCost && ! is_null($bookValue) && (float) $repairCost > $bookValue;
                    @endphp

                    @if ($exceedsBookValue)
                        <div class="mt-4 bg-orange-50 border border-orange-200 text-orange-800 text-sm px-4 py-3 rounded-lg">
                            <p class="font-medium mb-1">⚠️ Repair cost exceeds this asset's book value</p>
                            <p class="mb-3">
                                Vendor quote: Rp {{ number_format($repairCost, 0, ',', '.') }} vs.
                                book value: Rp {{ number_format($bookValue, 0, ',', '.') }}.
                                Consider filing a replacement request instead of continuing repair.
                            </p>
                            @if (auth()->user()->isIt())
                                @if ($ticket->replacementRequest)
                                    <a href="{{ route('replacement-requests.show', $ticket->replacementRequest) }}" class="text-orange-900 font-medium hover:underline">
                                        View existing replacement request →
                                    </a>
                                @else
                                    <form method="POST" action="{{ route('tickets.status', $ticket) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="waiting_replacement_form">
                                        <x-button type="submit" variant="secondary">Minta User Ajukan Penggantian</x-button>
                                    </form>
                                @endif
                            @elseif ($ticket->replacementRequest)
                                <a href="{{ route('replacement-requests.show', $ticket->replacementRequest) }}" class="text-orange-900 font-medium hover:underline">
                                    View replacement request →
                                </a>
                            @endif
                        </div>
                    @endif
                </x-card>
            @endif

            {{-- Timeline --}}
            <x-card title="Ticket Timeline">
                <ol class="relative border-l border-slate-200 ml-2">
                    @forelse ($ticket->logs as $log)
                        <li class="mb-6 ml-4">
                            <div class="absolute w-2.5 h-2.5 bg-primary-500 rounded-full -left-[5px] mt-1.5"></div>
                            <time class="text-xs text-slate-400">{{ $log->created_at->format('d M Y, H:i') }}</time>
                            <p class="text-sm font-medium text-slate-800">{{ $log->action }}</p>
                            @if ($log->notes)
                                <p class="text-sm text-slate-500">{{ $log->notes }}</p>
                            @endif
                            @if ($log->user)
                                <p class="text-xs text-slate-400">by {{ $log->user->name }}</p>
                            @endif
                        </li>
                    @empty
                        <p class="text-sm text-slate-400">No activity yet.</p>
                    @endforelse
                </ol>
            </x-card>
        </div>

        <div class="space-y-6">
            {{-- IT actions --}}
            @if (auth()->user()->isIt())
                <x-card title="IT Actions">
                    @if ($ticket->replacementRequest && $ticket->replacementRequest->status === 'approved')
                        <div class="rounded-lg border border-teal-200 bg-teal-50 px-4 py-3 text-sm text-teal-800">
                            <p class="font-medium mb-1">Replacement approved by Procurement</p>
                            <a href="{{ route('replacement-requests.show', $ticket->replacementRequest) }}" class="font-medium hover:underline">
                                Confirm receipt & assign new asset →
                            </a>
                        </div>
                    @elseif (in_array($ticket->status, ['open', 'in_progress']))
                        <form method="POST" action="{{ route('tickets.status', $ticket) }}" class="space-y-4">
                            @csrf @method('PATCH')

                            @if ($ticket->status === 'open')
                                <input type="hidden" name="status" value="in_progress">
                                <x-button type="submit" class="w-full">Start Diagnosis</x-button>
                            @else
                                @php
                                    $assetUnderWarranty = $ticket->asset?->isUnderWarranty();
                                @endphp

                                @if ($ticket->replacementRequest)
                                    <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600 mb-4">
                                        A replacement request has already been filed for this ticket.
                                        <a href="{{ route('replacement-requests.show', $ticket->replacementRequest) }}" class="text-primary-600 font-medium hover:underline">View it →</a>
                                    </div>
                                @endif

                                {{-- Check if asset data is incomplete --}}
                                @php
                                    $assetDataIncomplete = $ticket->asset && (is_null($ticket->asset->purchase_date) || is_null($ticket->asset->warranty_end_date) || is_null($ticket->asset->purchase_price));
                                @endphp

                                @if ($assetDataIncomplete)
                                    <div class="rounded-lg border border-orange-200 bg-orange-50 px-4 py-3 mb-4">
                                        <div class="flex items-start gap-3">
                                            <div class="text-2xl">⚠️</div>
                                            <div class="flex-1">
                                                <h3 class="font-semibold text-orange-900">Asset Data Incomplete</h3>
                                                <p class="text-sm text-orange-800 mt-1">
                                                    This asset is missing purchase date, warranty date, or price. You can either:
                                                </p>
                                                <ul class="text-sm text-orange-800 list-disc list-inside mt-2 space-y-1">
                                                    <li><strong>Continue with diagnosis</strong> — fill it below, then submit (system will check data again)</li>
                                                    <li><strong>Request Accounting first</strong> — they'll fill in the data, then you can do diagnosis</li>
                                                </ul>
                                                
                                                {{-- Request to Accounting Button --}}
                                                <form method="POST" action="{{ route('tickets.status', $ticket) }}" class="mt-3 inline-block" onsubmit="return confirm('Send request to Accounting for asset data?');">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="status" value="open">
                                                    <input type="hidden" name="send_to_accounting" value="true">
                                                    <button type="submit" class="px-4 py-3 bg-green-600 text-black rounded-lg hover:bg-black-700 transition text-sm font-medium">
                                                        📤 Request Accounting to Fill Data
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div x-data="{ isWarranty: '{{ old('is_warranty', ! is_null($assetUnderWarranty) ? ($assetUnderWarranty ? '1' : '0') : '') }}', decision: '' }" class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-1">Is it still under warranty? <span class="text-red-500">*</span></label>
                                        <select name="is_warranty" x-model="isWarranty" required
                                            class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm">
                                            <option value="" disabled>-- Select --</option>
                                            <option value="1">Yes, under warranty</option>
                                            <option value="0">No, not under warranty</option>
                                        </select>
                                        @if ($ticket->asset && ! is_null($assetUnderWarranty))
                                            <p class="text-xs {{ $assetUnderWarranty ? 'text-emerald-600' : 'text-slate-400' }} mt-1">
                                                Asset record: {{ $assetUnderWarranty ? '✓ still covered until ' . $ticket->asset->warranty_end_date?->format('d M Y') : 'expired' }}.
                                            </p>
                                        @elseif ($ticket->asset && is_null($ticket->asset->warranty_end_date))
                                            <p class="text-xs text-orange-600 mt-1">
                                                ⚠️ Asset data incomplete — request sent to Accounting to fill in warranty date.
                                            </p>
                                        @endif
                                    </div>

                                    <x-textarea label="Diagnosis" name="diagnosis" required rows="3" placeholder="What's wrong with the item?" />

                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-1">Priority <span class="text-red-500">*</span></label>
                                        <select name="priority" required
                                            class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm">
                                            <option value="" disabled selected>-- Select Priority --</option>
                                            <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Low</option>
                                            <option value="medium" {{ old('priority', 'medium') === 'medium' ? 'selected' : '' }}>Medium</option>
                                            <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>High</option>
                                            <option value="urgent" {{ old('priority') === 'urgent' ? 'selected' : '' }}>Urgent</option>
                                        </select>
                                        <p class="text-xs text-slate-500 mt-1">
                                            Set priority based on business impact and urgency. This will help procurement and vendor prioritize the repair.
                                        </p>
                                        @error('priority')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-1">Decision <span class="text-red-500">*</span></label>

                                        {{-- Still under warranty: only one sensible path, hand it straight to Procurement/Vendor --}}
                                        <template x-if="isWarranty === '1'">
                                            <div>
                                                <input type="hidden" name="status" value="waiting_procurement">
                                                <div class="rounded-lg border border-primary-100 bg-primary-50 px-3 py-2.5 text-sm text-slate-700">
                                                    Still under warranty → will be <span class="font-medium">forwarded to Procurement / Vendor</span>.
                                                </div>
                                            </div>
                                        </template>

                                        <template x-if="isWarranty === '0'">
                                            <select name="status" x-model="decision" required
                                                class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm">
                                                <option value="internal_repair">Can be repaired internally</option>
                                                <option value="waiting_procurement">Send to Procurement / Vendor</option>
                                                <option value="waiting_replacement_form">Ajukan Request Penggantian</option>
                                            </select>
                                        </template>

                                        <div x-show="decision === 'waiting_procurement' || isWarranty === '1'" x-cloak class="mt-3">
                                            <div x-data="{ showVendorSelector: false }" class="space-y-3">
                                                <div class="flex items-center gap-3">
                                                    <button type="button" 
                                                            @click="showVendorSelector = false" 
                                                            :class="!showVendorSelector ? 'bg-primary-100 text-primary-800 border-primary-200' : 'bg-slate-100 text-slate-600 border-slate-200'"
                                                            class="px-3 py-2 text-sm border rounded-lg hover:bg-primary-50 transition-colors">
                                                        Skip recommendation
                                                    </button>
                                                    <button type="button" 
                                                            @click="showVendorSelector = true" 
                                                            :class="showVendorSelector ? 'bg-primary-100 text-primary-800 border-primary-200' : 'bg-slate-100 text-slate-600 border-slate-200'"
                                                            class="px-3 py-2 text-sm border rounded-lg hover:bg-primary-50 transition-colors">
                                                        Recommend vendor
                                                    </button>
                                                </div>
                                                
                                                <div x-show="!showVendorSelector" class="text-xs text-slate-500 bg-slate-50 border border-slate-200 rounded-lg px-3 py-2">
                                                    <input type="hidden" name="recommended_vendor_id" value="">
                                                    No vendor recommendation — Procurement will choose vendor themselves.
                                                </div>
                                                
                                                <div x-show="showVendorSelector" x-transition.opacity class="space-y-2">
                                                    <p class="text-xs text-slate-500">Choose vendor to recommend to Procurement (they can still change it later):</p>
                                                    <x-vendor-selector
                                                        name="recommended_vendor_id"
                                                        label="Rekomendasi Vendor"
                                                        :show-full-address="false"
                                                    />
                                                </div>
                                            </div>
                                        </div>


                                        <template x-if="isWarranty === ''">
                                            <p class="text-xs text-slate-400">Choose the warranty status above first.</p>
                                        </template>
                                    </div>

                                    <x-textarea label="Notes (optional)" name="notes" rows="2" />

                                    <x-button type="submit" class="w-full">Save Diagnosis</x-button>
                                </div>
                            @endif
                        </form>
                    @elseif ($ticket->status === 'waiting_replacement_form')
                        @if (! $ticket->replacementRequest)
                            <p class="text-sm text-slate-600 mb-3">Isi form permohonan penggantian ini langsung — begitu disubmit, otomatis approved & dokumen PDF siap dibuat.</p>
                            <a href="{{ route('replacement-requests.create', $ticket) }}">
                                <x-button class="w-full">Isi Form Permohonan Penggantian</x-button>
                            </a>
                        @elseif ($ticket->replacementRequest->status === 'pending_it_review')
                            <a href="{{ route('replacement-requests.show', $ticket->replacementRequest) }}">
                                <x-button class="w-full">Review Submitted Request →</x-button>
                            </a>
                        @elseif ($ticket->replacementRequest->status === 'needs_revision')
                            <p class="text-sm text-slate-400">Waiting for the requester to resubmit a revised request.</p>
                        @endif
                    @elseif ($ticket->status === 'internal_repair')
                        <form method="POST" action="{{ route('tickets.status', $ticket) }}" class="space-y-4">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="completed">
                            <x-textarea label="Resolution" name="resolution" required rows="3" placeholder="Describe how it was fixed" />
                            <x-button type="submit" class="w-full">Mark as Completed</x-button>
                        </form>
                    @elseif ($ticket->status === 'sent_to_vendor')
                        <div class="space-y-4">
                            <div class="rounded-lg border border-yellow-200 bg-yellow-50 px-4 py-3 text-sm">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 15.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                                    <span class="font-medium text-yellow-800">Vendor Consultation Required</span>
                                </div>
                                <p class="mt-1 text-yellow-700">
                                    Contact the assigned vendor to discuss repair cost and timeline. Then decide whether to proceed or cancel.
                                </p>
                            </div>
                            
                            @if($ticket->vendorProcess)
                                <div class="bg-slate-50 rounded-lg p-4">
                                    <h4 class="font-medium text-slate-900 mb-2">Assigned Vendor</h4>
                                    <div class="text-sm space-y-1">
                                        <p><span class="font-medium">Name:</span> {{ $ticket->vendorProcess->vendor_name }}</p>
                                        @if($ticket->vendorProcess->vendor_address)
                                            <p><span class="font-medium">Address:</span> {{ $ticket->vendorProcess->vendor_address }}</p>
                                        @endif
                                        <p><span class="font-medium">Sent Date:</span> {{ $ticket->vendorProcess->sent_date->format('d M Y') }}</p>
                                    </div>
                                </div>
                            @endif

                            <a href="{{ route('vendor.approve', $ticket) }}">
                                <x-button class="w-full">
                                    📞 Proceed with Vendor Consultation
                                </x-button>
                            </a>
                        </div>
                    @elseif ($ticket->status === 'waiting_vendor')
                        <div class="space-y-4">
                            <div class="rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="font-medium text-blue-800">Item at Vendor</span>
                                </div>
                                <p class="mt-1 text-blue-700">
                                    Item is currently being repaired by vendor. Mark as returned when it comes back.
                                </p>
                            </div>
                            
                            <form method="POST" action="{{ route('vendor.returned', $ticket) }}" class="space-y-3">
                                @csrf
                                <x-input 
                                    label="Actual Return Date" 
                                    name="actual_return_date" 
                                    type="date" 
                                    required 
                                    value="{{ now()->format('Y-m-d') }}" 
                                />
                                <x-textarea 
                                    label="Return Notes" 
                                    name="return_notes" 
                                    rows="2"
                                    placeholder="Any notes about the returned item condition, etc."
                                />
                                <x-button type="submit" class="w-full">
                                    📦 Mark Item Returned
                                </x-button>
                            </form>
                        </div>
                    @elseif ($ticket->status === 'item_returned')
                        <form method="POST" action="{{ route('tickets.status', $ticket) }}" class="space-y-4">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="completed">
                            <x-textarea label="Final Check Notes / Resolution" name="resolution" required rows="3" />
                            <x-button type="submit" class="w-full">Confirm Final Check & Complete</x-button>
                        </form>
                    @else
                        <p class="text-sm text-slate-400">No action required at this stage.</p>
                    @endif
                </x-card>
            @endif

            {{-- Procurement actions --}}
            @if (auth()->user()->isProcurement())
                <x-card title="Procurement Actions">
                    @if ($ticket->replacementRequest)
                        <div class="rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
                            Tiket ini diajukan sebagai <strong>Replacement Asset</strong>. Silakan cek dokumen FR &amp; BA Kerusakan lalu lakukan Approval.
                            <a href="{{ route('replacement-requests.show', $ticket->replacementRequest) }}" class="text-primary-700 font-semibold hover:underline block mt-1">Buka Detail FR/BA &amp; Approve →</a>
                        </div>
                    @elseif ($ticket->status === 'waiting_replacement_form')
                    @elseif ($ticket->status === 'waiting_procurement')
                        <div x-data="procurementVendorSelector()" @vendor-changed="selectedVendor = $event.detail.vendor">
                            <form method="POST" action="{{ route('vendor.store', $ticket) }}" class="space-y-4">
                                @csrf

                                {{-- IT Recommendation Alert or No Recommendation Info --}}
                                @if ($ticket->recommendedVendor)
                                    <div class="rounded-lg border border-primary-200 bg-primary-50 px-4 py-3 text-sm">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <span class="font-medium text-primary-800">IT Recommendation</span>
                                        </div>
                                        <p class="mt-1 text-primary-700">
                                            <span class="font-medium">{{ $ticket->recommendedVendor->name }}</span> has been recommended for this repair.
                                            You can change the selection if needed.
                                        </p>
                                    </div>
                                @else
                                    <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            <span class="font-medium text-slate-700">No Vendor Recommendation</span>
                                        </div>
                                        <p class="mt-1 text-slate-600">
                                            IT did not provide a vendor recommendation. Please select a vendor from the cascading dropdowns below.
                                        </p>
                                    </div>
                                @endif

                                {{-- Simple Cascading Vendor Selector with Alpine.js --}}
                                <div class="space-y-4">
                                    <!-- Provinsi Selection -->
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-2">Provinsi (optional - for filtering)</label>
                                        <select x-model="selectedProvinsi" @change="filterByProvinsi()" 
                                                class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm">
                                            <option value="">-- All Provinsi --</option>
                                            <template x-for="provinsi in provinsiList" :key="provinsi">
                                                <option :value="provinsi" x-text="provinsi"></option>
                                            </template>
                                        </select>
                                    </div>

                                    <!-- Kota Selection -->
                                    <div x-show="selectedProvinsi" x-transition.opacity>
                                        <label class="block text-sm font-medium text-slate-700 mb-2">Kota (optional - for filtering)</label>
                                        <select x-model="selectedKota" @change="filterByKota()" 
                                                class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm">
                                            <option value="">-- All Kota in this Provinsi --</option>
                                            <template x-for="kota in kotaList" :key="kota">
                                                <option :value="kota" x-text="kota"></option>
                                            </template>
                                        </select>
                                    </div>

                                    <!-- Vendor Selection -->
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-2">
                                            Select Vendor <span class="text-red-500">*</span>
                                        </label>
                                        <select x-model="selectedVendorId" @change="onVendorChange()" name="vendor_id" required
                                                class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm">
                                            <option value="">-- Select Vendor --</option>
                                            <template x-for="vendor in filteredVendors" :key="vendor.id">
                                                <option :value="vendor.id">
                                                    <span x-text="vendor.name + ' - ' + vendor.phone + (vendor.kota ? ' (' + vendor.kota + ')' : '')"></span>
                                                    <span x-show="vendor.id == {{ $ticket->recommendedVendor?->id ?? 'null' }}"> (Recommended by IT)</span>
                                                </option>
                                            </template>
                                        </select>
                                        <p class="text-xs text-slate-500 mt-1" x-show="filteredVendors.length > 0">
                                            <span x-text="filteredVendors.length"></span> vendor(s) available
                                            <span x-show="selectedKota" x-text="' in ' + selectedKota"></span>
                                            <span x-show="selectedProvinsi && !selectedKota" x-text="' in ' + selectedProvinsi"></span>
                                        </p>
                                    </div>
                                </div>

                                {{-- Auto-populated Vendor Details --}}
                                <div class="border-t pt-4" x-show="selectedVendor">
                                    <p class="text-xs text-slate-500 mb-3">
                                        <span class="font-medium">Auto-populated from selected vendor:</span>
                                        You can modify these fields if needed.
                                    </p>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <x-input
                                            label="Vendor Name"
                                            name="vendor_name"
                                            required
                                            ::value="selectedVendor?.name || ''"
                                            placeholder="Will auto-populate from selection above"
                                        />
                                        <x-textarea
                                            label="Vendor Address"
                                            name="vendor_address"
                                            rows="2"
                                            ::value="selectedVendor?.address || ''"
                                            placeholder="Will auto-populate from selection above"
                                        />
                                    </div>
                                </div>

                                <x-button type="submit" class="w-full">Send to Vendor for IT Consultation</x-button>
                            </form>
                        </div>

                        <script>
                            function procurementVendorSelector() {
                                return {
                                    vendors: {{ Illuminate\Support\Js::from(\App\Models\Vendor::where('is_active', true)->get(['id', 'name', 'address', 'provinsi', 'kota', 'phone'])) }},
                                    selectedProvinsi: '',
                                    selectedKota: '',
                                    selectedVendorId: '',
                                    selectedVendor: null,
                                    
                                    init() {
                                        // Auto-select recommended vendor if exists
                                        @if($ticket->recommendedVendor)
                                            this.selectedVendorId = {{ Illuminate\Support\Js::from($ticket->recommendedVendor->id) }};
                                            this.selectedProvinsi = {{ Illuminate\Support\Js::from($ticket->recommendedVendor->provinsi) }};
                                            this.selectedKota = {{ Illuminate\Support\Js::from($ticket->recommendedVendor->kota) }};
                                            this.onVendorChange();
                                        @endif
                                    },
                                    
                                    get provinsiList() {
                                        const provinsiSet = new Set(this.vendors.map(v => v.provinsi).filter(Boolean));
                                        return Array.from(provinsiSet).sort();
                                    },
                                    
                                    get kotaList() {
                                        if (!this.selectedProvinsi) return [];
                                        const kotaSet = new Set(
                                            this.vendors
                                                .filter(v => v.provinsi === this.selectedProvinsi)
                                                .map(v => v.kota)
                                                .filter(Boolean)
                                        );
                                        return Array.from(kotaSet).sort();
                                    },
                                    
                                    get filteredVendors() {
                                        let filtered = this.vendors;
                                        
                                        if (this.selectedProvinsi) {
                                            filtered = filtered.filter(v => v.provinsi === this.selectedProvinsi);
                                        }
                                        
                                        if (this.selectedKota) {
                                            filtered = filtered.filter(v => v.kota === this.selectedKota);
                                        }
                                        
                                        return filtered.sort((a, b) => a.name.localeCompare(b.name));
                                    },
                                    
                                    filterByProvinsi() {
                                        this.selectedKota = '';
                                        this.selectedVendorId = '';
                                        this.selectedVendor = null;
                                    },
                                    
                                    filterByKota() {
                                        this.selectedVendorId = '';
                                        this.selectedVendor = null;
                                    },
                                    
                                    onVendorChange() {
                                        this.selectedVendor = this.vendors.find(v => v.id == this.selectedVendorId) || null;
                                    }
                                }
                            }
                        </script>
                    @elseif (in_array($ticket->status, ['sent_to_vendor', 'waiting_vendor']))
                        <p class="text-sm text-slate-400">
                            @if ($ticket->status === 'sent_to_vendor')
                                Vendor assigned. Waiting for IT consultation.
                            @else
                                Item is with vendor for repair. IT will handle the return process.
                            @endif
                        </p>
                    @else
                        <p class="text-sm text-slate-400">No action required at this stage.</p>
                    @endif
                </x-card>
            @endif

            {{-- User confirmation --}}
            @if (auth()->id() === $ticket->user_id)
                <x-card title="Your Action">
                    @if ($ticket->status === 'closed')
                        <p class="text-sm text-green-600">✅ Ticket closed. Thank you!</p>
                    @elseif ($ticket->status === 'completed')
                        <form method="POST" action="{{ route('tickets.close', $ticket) }}">
                            @csrf
                            <p class="text-sm text-slate-600 mb-3">
                                @if ($ticket->replacementRequest)
                                    Barang pengganti telah diserahkan oleh IT dan tiket ditandai selesai. Silakan konfirmasi untuk menutup tiket ini.
                                @else
                                    IT has marked this ticket as completed. Please confirm it's resolved.
                                @endif
                            </p>
                            <x-button type="submit" class="w-full">Confirm Ticket Resolved</x-button>
                        </form>
                    
                     @elseif ($ticket->replacementRequest && $ticket->replacementRequest->deduction_status === 'pending_user')
                        <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 space-y-3">
                            <p class="font-semibold">⚠️ Konfirmasi Pemotongan Gaji (NBV &gt; 0)</p>
                            <p class="text-xs leading-relaxed">
                                Tim GA menetapkan bahwa penggantian aset ini dikenakan pemotongan gaji sebesar Nilai Buku (NBV):
                                <strong class="block text-sm mt-1">Rp {{ number_format((float) $ticket->replacementRequest->book_value_at_request, 0, ',', '.') }}</strong>
                            </p>
                            <form method="POST" action="{{ route('replacement-requests.user-deduction-decision', $ticket->replacementRequest) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="decision" value="yes">
                                <x-button type="submit" class="w-full text-xs">✅ Setuju Potong Gaji &amp; Lanjut Penggantian</x-button>
                            </form>
                            <form method="POST" action="{{ route('replacement-requests.user-deduction-decision', $ticket->replacementRequest) }}" class="pt-2 border-t border-amber-200 space-y-2">
                                @csrf @method('PATCH')
                                <input type="hidden" name="decision" value="no">
                                <x-textarea label="Jika Tidak Setuju, tulis alasannya (opsional)" name="user_notes" rows="2" placeholder="Contoh: Ingin konsultasi dengan GA / pilih servis saja" />
                                <x-button type="submit" variant="danger" class="w-full text-xs">❌ Tidak Setuju Potong Gaji</x-button>
                            </form>
                        </div>
                    @elseif ($ticket->replacementRequest && $ticket->replacementRequest->deduction_status === 'user_declined' && $ticket->replacementRequest->status !== 'rejected')
                        <div class="rounded-lg border border-red-200 bg-red-50 p-3 text-xs text-red-800 space-y-1">
                            <p class="font-semibold">❌ Anda Menolak Pemotongan Gaji</p>
                            <p>Pengajuan penggantian ditahan sementara dan menunggu tindak lanjut dari Tim IT &amp; GA.</p>
                        </div>    
                        
                    @elseif ($ticket->status === 'waiting_replacement_form' && ! $ticket->replacementRequest)
                        <p class="text-sm text-slate-400">IT sedang menyiapkan dokumen permohonan penggantian aset Anda.</p>
                    @elseif ($ticket->replacementRequest && $ticket->replacementRequest->status === 'needs_revision')
                        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 mb-3">
                            <p class="font-medium mb-1">Permohonan perlu direvisi</p>
                            <p>{{ $ticket->replacementRequest->it_review_notes }}</p>
                        </div>
                    @elseif ($ticket->replacementRequest && $ticket->replacementRequest->status === 'pending_it_review')
                        <p class="text-sm text-slate-600 mb-2">Permohonan penggantian Anda sedang diproses.</p>
                        <x-badge :color="$ticket->replacementRequest->statusBadgeColor()">{{ $ticket->replacementRequest->statusLabel() }}</x-badge>
                    @elseif ($ticket->replacementRequest && $ticket->replacementRequest->status === 'approved')
                        <p class="text-sm text-slate-600 mb-2">Permohonan penggantian Anda sedang dalam proses pengadaan.</p>
                        <x-badge :color="$ticket->replacementRequest->statusBadgeColor()">{{ $ticket->replacementRequest->statusLabel() }}</x-badge>
                        <div class="mt-3 space-y-2">
                            <a href="{{ route('replacement-requests.pdf.preview', $ticket->replacementRequest) }}" target="_blank" class="block">
                                <x-button variant="secondary" class="w-full">Lihat Form Request (PDF)</x-button>
                            </a>
                            <a href="{{ route('replacement-requests.ba-kerusakan.preview', $ticket->replacementRequest) }}" target="_blank" class="block">
                                <x-button variant="secondary" class="w-full text-primary-700 bg-primary-50 border-primary-200 hover:bg-primary-100">
                                    Lihat BA Kerusakan (PDF)
                                </x-button>
                            </a>
                        </div>
                    @else
                        <p class="text-sm text-slate-400">Your ticket is being processed. We'll update you here.</p>
                    @endif
                </x-card>
            @endif
        </div>
    </div>
</x-layout>
