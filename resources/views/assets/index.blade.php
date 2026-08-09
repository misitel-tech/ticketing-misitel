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
                        <th class="px-5 py-3 text-left">Code</th>
                        <th class="px-5 py-3 text-left">Name</th>
                        <th class="px-5 py-3 text-left">Category</th>
                        <th class="px-5 py-3 text-left">Location</th>
                        <th class="px-5 py-3 text-left">Warranty Until</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($assets as $asset)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3 font-medium">{{ $asset->asset_code }}</td>
                            <td class="px-5 py-3">{{ $asset->asset_name }}</td>
                            <td class="px-5 py-3">{{ $asset->category ?? '-' }}</td>
                            <td class="px-5 py-3">{{ $asset->location ?? '-' }}</td>
                            <td class="px-5 py-3">{{ optional($asset->warranty_end_date)->format('d M Y') ?? '-' }}</td>
                            <td class="px-5 py-3">
                                <x-badge :color="$asset->status === 'active' ? 'green' : ($asset->status === 'in_repair' ? 'orange' : 'gray')">
                                    {{ ucwords(str_replace('_',' ',$asset->status)) }}
                                </x-badge>
                            </td>
                            <td class="px-5 py-3 text-right space-x-2">
                                <a href="{{ route('assets.show', $asset) }}" class="text-primary-600 hover:underline">View</a>
                                <a href="{{ route('assets.edit', $asset) }}" class="text-gray-500 hover:underline">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-8 text-center text-gray-400">No assets found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $assets->links() }}</div>
    </x-card>
</x-layout>
