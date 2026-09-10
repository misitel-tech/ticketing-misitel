<x-layout title="Vendor Management">
    <div class="mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Vendor Management</h1>
                <p class="text-slate-600 mt-2">Manage vendors for procurement and repair services across all locations</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('vendors.create') }}">
                    <x-button type="button" class="shadow-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Add New Vendor
                    </x-button>
                </a>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm mb-6">
            <div class="px-6 py-4">
                <form method="GET" class="flex flex-wrap items-end gap-4">
                    <div class="flex-1 min-w-64">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Search</label>
                        <x-input 
                            name="search" 
                            placeholder="Search vendors by name or phone..." 
                            value="{{ request('search') }}"
                            class="w-full"
                        />
                    </div>
                    <div class="min-w-48">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Provinsi</label>
                        <select name="provinsi" class="w-full rounded-lg border-slate-300 text-sm focus:border-primary-500 focus:ring-primary-500">
                            <option value="">All Provinsi</option>
                            @foreach($provinsiList as $provinsi)
                                <option value="{{ $provinsi }}" {{ request('provinsi') === $provinsi ? 'selected' : '' }}>{{ $provinsi }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="min-w-48">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Kota</label>
                        <select name="kota" class="w-full rounded-lg border-slate-300 text-sm focus:border-primary-500 focus:ring-primary-500">
                            <option value="">All Kota</option>
                            @foreach($kotaList as $kota)
                                <option value="{{ $kota }}" {{ request('kota') === $kota ? 'selected' : '' }}>{{ $kota }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-center">
                        <label class="flex items-center space-x-3 text-sm">
                            <input type="checkbox" name="active" value="1" {{ request('active') ? 'checked' : '' }} 
                                   class="rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                            <span class="text-slate-700 font-medium">Active only</span>
                        </label>
                    </div>
                    <div>
                        <x-button type="submit" variant="secondary" class="px-6">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            Filter
                        </x-button>
                    </div>
                    @if(request()->hasAny(['search', 'provinsi', 'kota', 'active']))
                        <div>
                            <a href="{{ route('vendors.index') }}" class="inline-flex items-center px-3 py-2 border border-slate-300 rounded-lg text-sm text-slate-600 bg-white hover:bg-slate-50 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Clear
                            </a>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <!-- Results Section -->
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        @if($vendors->isEmpty())
            <div class="px-8 py-16 text-center">
                <svg class="mx-auto h-12 w-12 text-slate-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <h3 class="text-lg font-medium text-slate-900 mb-2">No vendors found</h3>
                <p class="text-slate-500 mb-4">
                    @if(request()->hasAny(['search', 'provinsi', 'kota', 'active']))
                        No vendors match your current filters. Try adjusting your search criteria.
                    @else
                        Get started by creating your first vendor.
                    @endif
                </p>
                <a href="{{ route('vendors.create') }}" class="inline-flex items-center px-4 py-2 bg-primary-600 text-white text-sm font-medium rounded-lg hover:bg-primary-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Create your first vendor
                </a>
            </div>
        @else
            <!-- Summary Stats -->
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-slate-600">
                        Showing <span class="font-medium text-slate-900">{{ $vendors->firstItem() }}</span> to <span class="font-medium text-slate-900">{{ $vendors->lastItem() }}</span> 
                        of <span class="font-medium text-slate-900">{{ $vendors->total() }}</span> vendors
                    </p>
                    <div class="flex items-center gap-6 text-sm text-slate-600">
                        <span>Active: <span class="font-medium text-green-600">{{ $vendors->where('is_active', true)->count() }}</span></span>
                        <span>Inactive: <span class="font-medium text-red-600">{{ $vendors->where('is_active', false)->count() }}</span></span>
                    </div>
                </div>
            </div>

            <!-- Vendors Grid/Cards -->
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($vendors as $vendor)
                        <div class="bg-white border border-slate-200 rounded-lg shadow-sm hover:shadow-md transition-shadow duration-200 group">
                            <div class="p-6">
                                <!-- Header -->
                                <div class="flex items-start justify-between mb-4">
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-lg font-semibold text-slate-900 group-hover:text-primary-600 transition-colors truncate" title="{{ $vendor->name }}">
                                            {{ $vendor->name }}
                                        </h3>
                                        <div class="flex items-center mt-1">
                                            <svg class="w-4 h-4 text-slate-400 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            <span class="text-sm text-slate-600 font-medium">{{ $vendor->kota }}</span>
                                            <span class="text-slate-400 mx-1.5">•</span>
                                            <span class="text-sm text-slate-500">{{ $vendor->provinsi }}</span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        @if($vendor->is_active)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <svg class="w-1.5 h-1.5 mr-1" fill="currentColor" viewBox="0 0 8 8">
                                                    <circle cx="4" cy="4" r="3"/>
                                                </svg>
                                                Active
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                <svg class="w-1.5 h-1.5 mr-1" fill="currentColor" viewBox="0 0 8 8">
                                                    <circle cx="4" cy="4" r="3"/>
                                                </svg>
                                                Inactive
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Address -->
                                <div class="mb-4">
                                    <p class="text-sm text-slate-600 line-clamp-2" title="{{ $vendor->address }}">
                                        {{ $vendor->address }}
                                    </p>
                                </div>

                                <!-- Contact Info -->
                                <div class="flex items-center mb-4">
                                    <svg class="w-4 h-4 text-slate-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21L6.696 11h-.002l-.01.003L6.67 11a1 1 0 01-1.178-.93L5 9.5V5zm0 0a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21L6.696 11h-.002l-.01.003L6.67 11a1 1 0 01-1.178-.93L5 9.5V5z"/>
                                    </svg>
                                    <span class="text-sm text-slate-700 font-medium">{{ $vendor->phone ?: '-' }}</span>
                                </div>

                                <!-- Additional Info -->
                                @if($vendor->kecamatan || $vendor->kode_pos)
                                    <div class="text-xs text-slate-500 mb-4 space-y-1">
                                        @if($vendor->kecamatan)
                                            <div>Kecamatan: {{ $vendor->kecamatan }}</div>
                                        @endif
                                        @if($vendor->kode_pos)
                                            <div>Kode Pos: {{ $vendor->kode_pos }}</div>
                                        @endif
                                    </div>
                                @endif

                                <!-- Actions -->
                                <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                                    <div class="flex gap-2">
                                        <a href="{{ route('vendors.show', $vendor) }}" 
                                           class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-primary-600 hover:text-primary-700 hover:bg-primary-50 rounded-md transition-colors">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            View
                                        </a>
                                        <a href="{{ route('vendors.edit', $vendor) }}" 
                                           class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-blue-600 hover:text-blue-700 hover:bg-blue-50 rounded-md transition-colors">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            Edit
                                        </a>
                                    </div>
                                    <form action="{{ route('vendors.destroy', $vendor) }}" method="POST" class="inline" 
                                        onsubmit="return confirm('Delete {{ $vendor->name }}? This action cannot be undone, but vendor data will be preserved in existing processes.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-red-600 hover:text-red-700 hover:bg-red-50 rounded-md transition-colors">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Pagination -->
            @if($vendors->hasPages())
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
                    {{ $vendors->withQueryString()->links() }}
                </div>
            @endif
        @endif
    </div>
</x-layout>