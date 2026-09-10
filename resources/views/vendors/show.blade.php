<x-layout title="Vendor Details">
    <div class="max-w-4xl mx-auto">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Vendor Details</h1>
                <p class="text-slate-500 mt-1">View and manage vendor information</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('vendors.edit', $vendor) }}">
                    <x-button type="button" variant="secondary">Edit Vendor</x-button>
                </a>
                <a href="{{ route('vendors.index') }}">
                    <x-button type="button">Back to List</x-button>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2">
                <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-8 py-6 border-b border-slate-200">
                        <h2 class="text-lg font-medium text-slate-900">Basic Information</h2>
                    </div>
                    <div class="px-8 py-6 space-y-5">
                        <div class="grid grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-500 mb-1">Vendor Name</label>
                                <p class="text-slate-900 font-medium">{{ $vendor->name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-500 mb-1">Phone Number</label>
                                <p class="text-slate-900">{{ $vendor->phone ?? '-' }}</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-500 mb-1">Address</label>
                            <p class="text-slate-900 whitespace-pre-line">{{ $vendor->address }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-500 mb-1">Provinsi</label>
                                <p class="text-slate-900">{{ $vendor->provinsi ?? '-' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-500 mb-1">Kota</label>
                                <p class="text-slate-900">{{ $vendor->kota ?? '-' }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-500 mb-1">Kecamatan</label>
                                <p class="text-slate-900">{{ $vendor->kecamatan ?? '-' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-500 mb-1">Kode Pos</label>
                                <p class="text-slate-900">{{ $vendor->kode_pos ?? '-' }}</p>
                            </div>
                        </div>

                        <div class="pt-5 border-t border-slate-200">
                            <label class="block text-sm font-medium text-slate-500 mb-1">Status</label>
                            @if($vendor->is_active)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Active
                                </span>
                                <p class="text-xs text-slate-400 mt-1">This vendor appears in dropdown selections.</p>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                    Inactive
                                </span>
                                <p class="text-xs text-slate-400 mt-1">This vendor is hidden from dropdown selections.</p>
                            @endif
                        </div>

                        <div class="pt-5 border-t border-slate-200 text-sm text-slate-500">
                            <p>Created: {{ $vendor->created_at->format('d M Y H:i') }}</p>
                            <p>Last Updated: {{ $vendor->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                @if($vendor->vendorProcesses->isNotEmpty())
                    <div class="mt-6 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                        <div class="px-8 py-6 border-b border-slate-200">
                            <h2 class="text-lg font-medium text-slate-900">Related Processes</h2>
                            <p class="text-sm text-slate-500 mt-1">Tickets processed by this vendor</p>
                        </div>
                        <div class="px-8 py-6">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-slate-200">
                                    <thead class="bg-slate-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Ticket ID</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Title</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Sent Date</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-slate-200">
                                        @foreach($vendor->vendorProcesses->load('ticket') as $process)
                                            <tr class="hover:bg-slate-50">
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-900">
                                                    <a href="{{ route('tickets.show', $process->ticket) }}" class="text-primary-600 hover:text-primary-900">
                                                        #{{ $process->ticket->id }}
                                                    </a>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-900">
                                                    {{ Str::limit($process->ticket->title, 40) }}
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-600">
                                                    {{ $process->sent_date?->format('d M Y') ?? '-' }}
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-600">
                                                    {{ ucfirst(str_replace('_', ' ', $process->ticket->status)) }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="space-y-6">
                <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-200">
                        <h3 class="text-lg font-medium text-slate-900">Quick Actions</h3>
                    </div>
                    <div class="px-6 py-4 space-y-3">
                        <a href="{{ route('vendors.edit', $vendor) }}" class="block w-full text-center px-4 py-2.5 border border-slate-200 rounded-lg hover:bg-slate-50 text-sm font-medium text-slate-700">
                            Edit Vendor Details
                        </a>
                        <form action="{{ route('vendors.destroy', $vendor) }}" method="POST" onsubmit="return confirm('Delete this vendor? Vendor data will be preserved in existing processes.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="block w-full text-center px-4 py-2.5 border border-red-200 bg-red-50 rounded-lg hover:bg-red-100 text-sm font-medium text-red-700">
                                Delete Vendor
                            </button>
                        </form>
                        <a href="{{ route('vendors.index') }}" class="block w-full text-center px-4 py-2.5 border border-slate-200 rounded-lg hover:bg-slate-50 text-sm font-medium text-slate-700">
                            Back to Vendor List
                        </a>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-200">
                        <h3 class="text-lg font-medium text-slate-900">Statistics</h3>
                    </div>
                    <div class="px-6 py-4 space-y-4">
                        <div>
                            <p class="text-sm text-slate-500">Total Processes</p>
                            <p class="text-2xl font-bold text-slate-900">{{ $vendor->vendorProcesses->count() }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-slate-500">Active Processes</p>
                            <p class="text-2xl font-bold text-slate-900">
                                {{ $vendor->vendorProcesses->filter(fn($p) => in_array($p->ticket?->status, ['sent_to_vendor', 'waiting_vendor']))->count() }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-slate-500">Completed Processes</p>
                            <p class="text-2xl font-bold text-slate-900">
                                {{ $vendor->vendorProcesses->filter(fn($p) => $p->actual_return_date)->count() }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>