<x-layout title="My Dashboard">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-stat-card label="Total Tickets" :value="$stats['total']" color="blue" icon="ticket" />
        <x-stat-card label="Open" :value="$stats['open']" color="orange" icon="inbox" />
        <x-stat-card label="In Progress" :value="$stats['in_progress']" color="yellow" icon="clock" />
        <x-stat-card label="Completed" :value="$stats['completed']" color="green" icon="check" />
    </div>

    <!-- Pending BAST Signatures Widget with Inline Sign Form -->
    @if ($pendingBasts->count() > 0)
        <x-card class="mb-6 border-2 border-blue-200 bg-blue-50">
            <div class="flex items-start gap-4">
                <div class="flex-shrink-0">
                    <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-100 text-blue-600">
                        📋
                    </div>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-blue-900 mb-4">
                        Pending BAST Signatures
                    </h3>
                    <p class="text-sm text-blue-800 mb-4">
                        Anda memiliki <strong>{{ $pendingBasts->count() }}</strong> BAST yang menunggu tanda tangan dari Anda.
                    </p>
                    
                    <!-- List of Pending BASTs with Inline Sign Forms -->
                    <div class="space-y-4">
                        @foreach ($pendingBasts as $bast)
                            <div id="pending-bast-{{ $bast->id }}" class="p-4 bg-white rounded border-2 border-blue-300">
                                
                                <!-- BAST Header Info -->
                                <div class="mb-3">
                                    <h4 class="font-semibold text-slate-900">
                                        {{ $bast->assetCodeRequest->asset_name ?? 'Unknown Asset' }}
                                    </h4>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Document: <span class="font-mono bg-slate-100 px-2 py-1 rounded">{{ $bast->document_number }}</span>
                                    </p>
                                </div>

                                <!-- Asset Specifications -->
                                <div class="mb-4 grid grid-cols-2 gap-2 text-sm bg-slate-50 p-3 rounded">
                                    <div>
                                        <p class="text-slate-600 text-xs">Merk</p>
                                        <p class="font-medium">{{ $bast->asset_merk ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-slate-600 text-xs">Type</p>
                                        <p class="font-medium">{{ $bast->asset_type ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-slate-600 text-xs">RAM</p>
                                        <p class="font-medium">{{ $bast->asset_ram ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-slate-600 text-xs">Storage</p>
                                        <p class="font-medium">{{ $bast->asset_storage ?? '-' }}</p>
                                    </div>
                                </div>

                                <!-- IT Signature Status -->
                                <div class="mb-4 text-sm bg-green-50 p-3 rounded border border-green-200">
                                    <p class="text-green-900">
                                        ✓ <strong>IT Signed:</strong> {{ $bast->signed_by_it_name }} 
                                        <span class="text-xs text-green-700">{{ $bast->signed_by_it_at->format('d/m/Y H:i') }}</span>
                                    </p>
                                </div>

                                <!-- Inline Sign Form -->
                                <form method="POST" action="{{ route('bast.sign-recipient', $bast) }}" class="space-y-3">
                                    @csrf
                                    @method('PUT')
                                    
                                    <!-- Signature Method Selection -->
                                    <div>
                                        <label class="text-sm font-medium text-slate-900 mb-2 block">
                                            Choose Signature Method
                                        </label>
                                        <div class="flex gap-4">
                                            <label class="flex items-center">
                                                <input type="radio" name="signature_method" value="typed" checked class="mr-2">
                                                <span class="text-sm">Typed Name</span>
                                            </label>
                                            <label class="flex items-center">
                                                <input type="radio" name="signature_method" value="canvas" class="mr-2">
                                                <span class="text-sm">Digital Signature</span>
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Signature Input -->
                                    <div>
                                        <label class="text-sm font-medium text-slate-900 mb-1 block">
                                            Your Name / Signature
                                        </label>
                                        <input type="text" name="signature_name" required 
                                               placeholder="Enter your name"
                                               class="w-full border border-slate-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    </div>

                                    <!-- Canvas for Digital Signature -->
                                    <div id="canvas-container-{{ $bast->id }}" class="hidden">
                                        <p class="text-xs text-slate-600 mb-2">Draw your signature below:</p>
                                        <canvas id="signature-canvas-{{ $bast->id }}" 
                                                width="400" height="120" 
                                                class="border border-slate-300 rounded bg-white w-full cursor-crosshair"></canvas>
                                        <input type="hidden" name="signature_canvas" id="signature-data-{{ $bast->id }}">
                                        <button type="button" class="text-xs text-slate-500 mt-1 hover:text-slate-700 underline"
                                                onclick="clearCanvas('signature-canvas-{{ $bast->id }}')">
                                            Clear Signature
                                        </button>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="flex gap-2 pt-2">
                                        <button type="submit" 
                                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">
                                            Sign & Submit
                                        </button>
                                        <a href="{{ route('bast.show', $bast) }}" 
                                           class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 transition-colors text-sm font-medium">
                                            View Details
                                        </a>
                                    </div>
                                </form>
                            </div>
                        @endforeach
                    </div>

                    <!-- View All Link -->
                    <div class="mt-4 pt-4 border-t border-blue-200">
                        <a href="{{ route('bast.history') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                            → View All BAST Records
                        </a>
                    </div>
                </div>
            </div>
        </x-card>
    @endif

    <x-card padding="false">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
            <h2 class="font-semibold text-slate-800">My Ticket History</h2>
            <a href="{{ route('tickets.create') }}">
                <x-button>+ New Ticket</x-button>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 text-slate-500 text-xs font-semibold uppercase tracking-wide">
                    <tr>
                        <th class="px-5 py-3 text-left">Ticket #</th>
                        <th class="px-5 py-3 text-left">Title</th>
                        <th class="px-5 py-3 text-left">Asset</th>
                        <th class="px-5 py-3 text-left">Priority</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        <th class="px-5 py-3 text-left">Created</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($tickets as $ticket)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-3 font-medium text-slate-800">{{ $ticket->ticket_number }}</td>
                            <td class="px-5 py-3">{{ $ticket->title }}</td>
                            <td class="px-5 py-3">{{ $ticket->asset->asset_name ?? '-' }}</td>
                            <td class="px-5 py-3"><x-badge :color="$ticket->priorityBadgeColor()">{{ ucfirst($ticket->priority) }}</x-badge></td>
                            <td class="px-5 py-3"><x-badge :color="$ticket->statusBadgeColor()">{{ ucwords(str_replace('_',' ',$ticket->status)) }}</x-badge></td>
                            <td class="px-5 py-3 text-slate-500">{{ $ticket->created_at->format('d M Y') }}</td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('tickets.show', $ticket) }}" class="text-primary-600 hover:underline">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-8 text-center text-slate-400">No tickets yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $tickets->links() }}</div>
    </x-card>
</x-layout>

<script>
    // Handle signature method radio buttons
    document.querySelectorAll('input[name="signature_method"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const bastId = this.closest('form').querySelector('input[name="signature_canvas"]')?.id?.replace('signature-data-', '');
            const container = document.getElementById('canvas-container-' + bastId);
            
            if (this.value === 'canvas') {
                container.classList.remove('hidden');
                initializeCanvas(bastId);
            } else {
                container.classList.add('hidden');
            }
        });
    });

    // Initialize canvas for drawing signature
    function initializeCanvas(bastId) {
        const canvas = document.getElementById('signature-canvas-' + bastId);
        const ctx = canvas.getContext('2d');
        let isDrawing = false;

        canvas.addEventListener('mousedown', (e) => {
            isDrawing = true;
            const rect = canvas.getBoundingClientRect();
            ctx.beginPath();
            ctx.moveTo(e.clientX - rect.left, e.clientY - rect.top);
        });

        canvas.addEventListener('mousemove', (e) => {
            if (!isDrawing) return;
            const rect = canvas.getBoundingClientRect();
            ctx.lineTo(e.clientX - rect.left, e.clientY - rect.top);
            ctx.stroke();
        });

        canvas.addEventListener('mouseup', () => {
            isDrawing = false;
            saveCanvasData(bastId);
        });

        canvas.addEventListener('mouseleave', () => {
            isDrawing = false;
        });
    }

    // Save canvas data to hidden input
    function saveCanvasData(bastId) {
        const canvas = document.getElementById('signature-canvas-' + bastId);
        const dataInput = document.getElementById('signature-data-' + bastId);
        dataInput.value = canvas.toDataURL('image/png');
    }

    // Clear canvas
    function clearCanvas(canvasId) {
        const canvas = document.getElementById(canvasId);
        const ctx = canvas.getContext('2d');
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        
        const bastId = canvasId.replace('signature-canvas-', '');
        const dataInput = document.getElementById('signature-data-' + bastId);
        dataInput.value = '';
    }
</script>
