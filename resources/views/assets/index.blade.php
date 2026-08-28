<x-layout title="Assets">
    <x-card padding="false">
        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 border-b border-gray-100">
            <form method="GET" class="flex flex-wrap gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search asset..." class="rounded-lg border-gray-300 text-sm">
                <select name="status" class="rounded-lg border-gray-300 text-sm">
                    <option value="">All Status</option>
                    <option value="active" @selected(request('status')=='active')>Active</option>
                    <option value="in_repair" @selected(request('status')=='in_repair')>In Repair</option>
                    <option value="retired" @selected(request('status')=='retired')>Retired</option>
                </select>
                <x-button type="submit" variant="secondary">Filter</x-button>
            </form>
            <a href="{{ route('assets.create') }}">
                <x-button>+ Add Asset</x-button>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left">Code (codeGA)</th>
                        <th class="px-5 py-3 text-left">Name</th>
                        <th class="px-5 py-3 text-left">Brand / Model</th>
                        <th class="px-5 py-3 text-left">Location</th>
                        <th class="px-5 py-3 text-right">Purchase Price (Rp)</th>
                        <th class="px-5 py-3 text-center">Useful Life (yrs)</th>
                        <th class="px-5 py-3 text-right">Book Value (MBV)</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($assets as $asset)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3 font-medium text-gray-900">{{ $asset->asset_code }}</td>
                            <td class="px-5 py-3">
                                {{ $asset->asset_name }}
                                <span class="block text-xs text-gray-400">{{ $asset->category ?? '-' }}</span>
                            </td>
                            <td class="px-5 py-3">
                                {{ $asset->brand ?? '-' }}
                                <span class="block text-xs text-gray-400">{{ $asset->model ?? '' }}</span>
                            </td>
                            <td class="px-5 py-3">{{ $asset->location ?? '-' }}</td>
                            <td class="px-5 py-3 text-right">
                                {{ $asset->purchase_price ? 'Rp ' . number_format($asset->purchase_price, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-5 py-3 text-center">{{ $asset->useful_life_years ?? '-' }}</td>
                            <td class="px-5 py-3 text-right font-medium text-gray-800">
                                {{ ! is_null($asset->bookValue()) ? 'Rp ' . number_format($asset->bookValue(), 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-5 py-3">
                                <x-badge :color="$asset->status === 'active' ? 'green' : ($asset->status === 'in_repair' ? 'orange' : 'gray')">
                                    {{ ucwords(str_replace('_',' ',$asset->status)) }}
                                </x-badge>
                            </td>
                            <td class="px-5 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('assets.show', $asset) }}" class="text-primary-600 hover:underline">View</a>
                                <a href="{{ route('assets.edit', $asset) }}" class="text-gray-500 hover:underline">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="px-5 py-8 text-center text-gray-400">No assets found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $assets->links() }}</div>
    </x-card>
</x-layout>
