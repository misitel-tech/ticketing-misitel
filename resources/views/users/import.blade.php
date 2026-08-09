<x-layout title="Bulk Import Users">
    <x-card>
        <div class="max-w-xl space-y-6">
            <div>
                <h3 class="font-semibold text-gray-800 mb-2">Step 1 — Download template</h3>
                <p class="text-sm text-gray-500 mb-3">
                    Kolom: <span class="font-mono">nik, name, email, department, division, branch_id, role</span>
                </p>
                <a href="{{ route('users.import.template') }}">
                    <x-button variant="secondary">Download Template (.xlsx)</x-button>
                </a>
            </div>

            <div class="border-t border-gray-100 pt-6">
                <h3 class="font-semibold text-gray-800 mb-2">Step 2 — Upload file</h3>
                <form method="POST" action="{{ route('users.import') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="w-full text-sm rounded-lg border-gray-300">
                    @error('file')<p class="text-xs text-red-600">{{ $message }}</p>@enderror

                    <div class="flex gap-3">
                        <x-button type="submit">Upload &amp; Import</x-button>
                        <a href="{{ route('users.index') }}"><x-button type="button" variant="secondary">Cancel</x-button></a>
                    </div>
                </form>
            </div>
        </div>
    </x-card>
</x-layout>
