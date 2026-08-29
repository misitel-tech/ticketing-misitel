<x-layout title="Bulk Import Users">
    <x-card>
        <div class="max-w-xl space-y-6">
            <div>
                <h3 class="font-semibold text-slate-800 mb-2">Step 1 — Download the template</h3>
                <p class="text-sm text-slate-500 mb-3">
                    Use this Excel template so your columns match exactly what the importer expects:
                    <span class="font-mono">nik, name, email, department, division, branch_id, role</span>.
                    <br>Valid values for <span class="font-mono">role</span>: <span class="font-mono">user</span>, <span class="font-mono">it</span>, <span class="font-mono">procurement</span>.
                </p>
                <a href="{{ route('users.import.template') }}">
                    <x-button variant="secondary">Download Template (.xlsx)</x-button>
                </a>
            </div>

            <div class="border-t border-slate-100 pt-6">
                <h3 class="font-semibold text-slate-800 mb-2">Step 2 — Upload your filled file</h3>
                <form method="POST" action="{{ route('users.import') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="w-full text-sm rounded-lg border-slate-300">
                    @error('file')<p class="text-xs text-red-600">{{ $message }}</p>@enderror

                    <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 text-sm px-4 py-3 rounded-lg">
                        Rows with an email or NIK that already exists will be skipped and reported after upload.
                        Each new user gets an auto-generated default password (shown once after import) and
                        must change it on first login.
                    </div>

                    <div class="flex gap-3">
                        <x-button type="submit">Upload &amp; Import</x-button>
                        <a href="{{ route('users.index') }}"><x-button type="button" variant="secondary">Cancel</x-button></a>
                    </div>
                </form>
            </div>
        </div>
    </x-card>
</x-layout>
