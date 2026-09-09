<x-layout title="Vendor Management">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Vendor Management</h1>
            <p class="text-slate-500 mt-1">Manage vendor database for procurement and repair processes</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('vendors.create') }}">
                <x-button type="button">Add New Vendor</x-button>
            </a>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <div class="flex gap-4">
                <form method="GET" class="flex gap-2">
                    <x-input 
                        name="search" 
                        placeholder="Search vendors..." 
                        value="{{ request('search') }}"
                        class="w-64"
                    />
                    <select name="type" class="rounded-lg border-slate-300 text-sm">
                        <option value="">All Types</option>
                        <option value="general" {{ request('type') === 'general' ? 'selected' : '' }}>General</option>
                        <option value="repair" {{ request('type') === 'repair' ? 'selected' : '' }}>Repair</option>
                        <option value="procurement" {{ request('type') === 'procurement' ? 'selected' : '' }}>Procurement</option>
                    </select>
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="active" value="1" {{ request('active') ? 'checked' : '' }} class="rounded border-slate-300">
                        <span class="text-sm text-slate-600">Active only</span>
                    </label>
                    <x-button type="submit" variant="secondary">Filter</x-button>
                </form>
            </div>
        </div>

        @if($vendors->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="text-slate-500">No vendors found.</p>
                <a href="{{ route('vendors.create') }}" class="inline-block mt-3 text-primary-600 hover:text-primary-700 text-sm font-medium">
                    Create your first vendor →
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Name</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Contact Person</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Type</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Phone</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Email</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-200">
                        @foreach($vendors as $vendor)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-slate-900">{{ $vendor->name }}</div>
                                    <div class="text-xs text-slate-500 truncate max-w-xs">{{ $vendor->address }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                    {{ $vendor->contact_person ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        @if($vendor->vendor_type === 'general') bg-blue-100 text-blue-800
                                        @elseif($vendor->vendor_type === 'repair') bg-orange-100 text-orange-800
                                        @else bg-green-100 text-green-800 @endif">
                                        {{ ucfirst($vendor->vendor_type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                    {{ $vendor->phone ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                    {{ $vendor->email ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($vendor->is_active)
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            Active
                                        </span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                            Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex gap-2">
                                        <a href="{{ route('vendors.show', $vendor) }}" class="text-primary-600 hover:text-primary-900">View</a>
                                        <a href="{{ route('vendors.edit', $vendor) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                                        <form action="{{ route('vendors.destroy', $vendor) }}" method="POST" class="inline" 
                                            onsubmit="return confirm('Delete this vendor? Vendor data will be preserved in existing processes.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $vendors->withQueryString()->links() }}
            </div>
        @endif
    </div>
</x-layout>