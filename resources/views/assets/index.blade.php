<x-layout title="Assets">
    <x-card padding="false">
        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 border-b border-slate-100">
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('assets.index') }}" class="text-sm font-medium {{ ! request('status') ? 'text-primary-600' : 'text-slate-500 hover:text-slate-700' }}">
                    In Use
                </a>
                @if ($pendingCount > 0)
                    <a href="{{ route('assets.index', ['status' => 'pending_verification']) }}" class="text-sm font-medium {{ request('status') === 'pending_verification' ? 'text-primary-600' : 'text-slate-500 hover:text-slate-700' }}">
                        Pending Verification ({{ $pendingCount }})
                    </a>
                @endif
                <a href="{{ route('assets.index', ['status' => 'retired']) }}" class="text-sm font-medium {{ request('status') === 'retired' ? 'text-primary-600' : 'text-slate-500 hover:text-slate-700' }}">
                    Disposal ({{ $disposedCount }})
                </a>
            </div>
            </div>
            <form method="GET" class="flex flex-col sm:flex-row flex-wrap gap-2.5 w-full lg:w-auto">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search asset..." class="w-full sm:w-auto rounded-lg border-slate-300 text-sm">
                <select name="status" class="w-full sm:w-auto rounded-lg border-slate-300 text-sm">
                    <option value="">All Status</option>
                    <option value="active" @selected(request('status')=='active')>Active</option>
                    <option value="in_repair" @selected(request('status')=='in_repair')>In Repair</option>
                    <option value="pending_verification" @selected(request('status')=='pending_verification')>Pending Verification</option>
                    <option value="retired" @selected(request('status')=='retired')>Disposal</option>
                </select>
                <x-button type="submit" variant="secondary" class="w-full sm:w-auto">Filter</x-button>
            </form>
            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                @if (auth()->user()->isIt())
                <a href="{{ route('assets.import') }}" class="flex-1 sm:flex-none">
                    <x-button type="button" variant="secondary" class="w-full sm:w-auto">⬆ Import Excel</x-button>
                </a>
                <a href="{{ route('assets.create') }}" class="flex-1 sm:flex-none">
                    <x-button class="w-full sm:w-auto">+ Add Asset</x-button>
                </a>
                @endif
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 text-slate-500 text-xs font-semibold uppercase tracking-wide">
                    <tr>
                        <th class="px-5 py-3 text-left">Code GA</th>
                        <th class="px-5 py-3 text-left">Asset Name</th>
                        <th class="px-5 py-3 text-left">RAM / Storage</th>
                        <th class="px-5 py-3 text-left">Serial Number</th>
                        <th class="px-5 py-3 text-left">PIC</th>
                        <th class="px-5 py-3 text-left">Location</th>
                        <th class="px-5 py-3 text-left">Warranty</th>
                        <th class="px-5 py-3 text-right">Purchase Price (Rp)</th>
                        <th class="px-5 py-3 text-center">Useful Life (yrs)</th>
                        <th class="px-5 py-3 text-right">Book Value (NBV)</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($assets as $asset)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-3 font-medium text-slate-900">{{ $asset->code_ga }}</td>
                            <td class="px-5 py-3">
                                {{ $asset->asset_name }}
                                <span class="block text-xs text-slate-400">{{ $asset->category ?? '-' }}</span>
                            </td>

                            {{-- RAM & Storage --}}
                            <td class="px-5 py-3">
                                <span class="font-medium text-slate-800">RAM: {{ $asset->ram ?? '-' }}</span>
                                <span class="block text-xs text-slate-500">Storage: {{ $asset->storage ?? '-' }}</span>
                            </td>

                            <td class="px-5 py-3 text-slate-600">{{ $asset->serial_number ?? '-' }}</td>
                            <td class="px-5 py-3">
                                @if ($asset->pic_name)
                                    <span class="font-medium text-slate-800">{{ $asset->pic_name }}</span>
                                @else
                                    <span class="text-xs text-slate-400 italic">Unassigned</span>
                                @endif
                            </td>
                            <td class="px-5 py-3">{{ $asset->location ?? '-' }}</td>
                            <td class="px-5 py-3">
                                @if ($asset->warranty_end_date)
                                    @if ($asset->isUnderWarranty())
                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 text-emerald-700 px-2 py-1 text-xs font-medium whitespace-nowrap">
                                            ✓ {{ $asset->warranty_end_date->format('d M Y') }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-red-100 text-red-700 px-2 py-1 text-xs font-medium whitespace-nowrap">
                                            ✗ {{ $asset->warranty_end_date->format('d M Y') }}
                                        </span>
                                    @endif
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">
                                {{ $asset->purchase_price ? 'Rp ' . number_format($asset->purchase_price, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-5 py-3 text-center">{{ $asset->useful_life_years ?? '-' }}</td>
                            <td class="px-5 py-3 text-right font-medium text-slate-800 whitespace-nowrap">
                                {{ ! is_null($asset->bookValue()) ? 'Rp ' . number_format($asset->bookValue(), 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-5 py-3">
                                <x-badge :color="match($asset->status) {
                                    'active' => 'green',
                                    'in_repair' => 'orange',
                                    'pending_verification' => 'yellow',
                                    'retired' => 'red',
                                    default => 'gray'
                                }">
                                    {{ $asset->status === 'retired' ? 'Disposal' : ucwords(str_replace('_',' ',$asset->status)) }}
                                </x-badge>
                                @if ($asset->isDisposed() && $asset->disposed_at)
                                    <span class="block text-xs text-slate-400 mt-1">{{ $asset->disposed_at->format('d M Y') }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('assets.show', $asset) }}" class="text-primary-600 hover:underline">View</a>
                                    @if (auth()->user()->isIt())
                                    @if (!$asset->code_ga && $asset->status === 'active')
                                        <a href="{{ route('asset-code-requests.create', ['asset_id' => $asset->id]) }}" class="text-blue-600 hover:underline text-xs font-medium">Request Code</a>
                                    @endif
                                    <a href="{{ route('assets.edit', $asset) }}" class="text-slate-500 hover:underline">Edit</a>
                                    @if ($asset->isDisposed())
                                        <form action="{{ route('assets.restore', $asset) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Restore {{ $asset->code_ga }} back to Active?');">
                                            @csrf
                                            <button type="submit" class="text-teal-600 hover:underline">Restore</button>
                                        </form>
                                    @else
                                        <a href="{{ route('assets.show', $asset) }}#dispose" class="text-orange-600 hover:underline">Dispose</a>
                                        <form action="{{ route('assets.destroy', $asset) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Hapus aset {{ $asset->code_ga }} - {{ $asset->asset_name }}? Tindakan ini tidak bisa dibatalkan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                        </form>
                                    @endif 
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="12" class="px-5 py-8 text-center text-slate-400">No assets found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $assets->links() }}</div>
    </x-card>
</x-layout>
