<x-layout title="Asset {{ $asset->asset_code }}">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <x-card title="Asset Details" class="lg:col-span-1">
            <dl class="space-y-3 text-sm">
                <div><dt class="text-gray-500">Code</dt><dd class="font-medium">{{ $asset->asset_code }}</dd></div>
                <div><dt class="text-gray-500">Name</dt><dd class="font-medium">{{ $asset->asset_name }}</dd></div>
                <div><dt class="text-gray-500">Category</dt><dd class="font-medium">{{ $asset->category ?? '-' }}</dd></div>
                <div><dt class="text-gray-500">Brand / Model</dt><dd class="font-medium">{{ $asset->brand }} {{ $asset->model }}</dd></div>
                <div><dt class="text-gray-500">Serial Number</dt><dd class="font-medium">{{ $asset->serial_number ?? '-' }}</dd></div>
                <div><dt class="text-gray-500">Location</dt><dd class="font-medium">{{ $asset->location ?? '-' }}</dd></div>
                <div><dt class="text-gray-500">Warranty Until</dt><dd class="font-medium">{{ optional($asset->warranty_end_date)->format('d M Y') ?? '-' }}</dd></div>
                <div><dt class="text-gray-500">Status</dt><dd><x-badge color="green">{{ ucwords(str_replace('_',' ',$asset->status)) }}</x-badge></dd></div>
            </dl>
            <a href="{{ route('assets.edit', $asset) }}" class="inline-block mt-4 text-primary-600 text-sm hover:underline">Edit Asset</a>
        </x-card>

        <x-card title="Ticket History" class="lg:col-span-2" padding="false">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                        <tr>
                            <th class="px-5 py-3 text-left">Ticket #</th>
                            <th class="px-5 py-3 text-left">Title</th>
                            <th class="px-5 py-3 text-left">Status</th>
                            <th class="px-5 py-3 text-left">Created</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($asset->tickets as $ticket)
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-3 font-medium"><a href="{{ route('tickets.show', $ticket) }}" class="text-primary-600 hover:underline">{{ $ticket->ticket_number }}</a></td>
                                <td class="px-5 py-3">{{ $ticket->title }}</td>
                                <td class="px-5 py-3"><x-badge :color="$ticket->statusBadgeColor()">{{ ucwords(str_replace('_',' ',$ticket->status)) }}</x-badge></td>
                                <td class="px-5 py-3 text-gray-500">{{ $ticket->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">No tickets recorded for this asset.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>
</x-layout>
