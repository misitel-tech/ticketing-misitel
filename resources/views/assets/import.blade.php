<x-layout title="Import Assets">
    <x-card>
        <div class="max-w-xl">
            <h2 class="text-lg font-semibold text-slate-800 mb-1">Import Asset dari Excel</h2>
            <p class="text-sm text-slate-500 mb-5">
                Download template di bawah, isi datanya, lalu upload kembali. Baris dengan
                <span class="font-medium text-slate-700">Asset Code</span> yang sudah ada akan
                <span class="font-medium">diperbarui</span>; kode yang belum ada akan
                <span class="font-medium">dibuat baru</span>.
            </p>

            <a href="{{ route('assets.import.template') }}" class="inline-block mb-6">
                <x-button type="button" variant="secondary">⬇ Download Template Excel</x-button>
            </a>

            @if (session('success'))
                <div class="rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-4 py-3 mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('import_errors') && count(session('import_errors')))
                <div class="rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 mb-4">
                    <p class="font-medium mb-1.5">{{ count(session('import_errors')) }} baris gagal diimport:</p>
                    <ul class="list-disc list-inside space-y-0.5 max-h-48 overflow-y-auto">
                        @foreach (session('import_errors') as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @error('file')
                <p class="text-xs text-red-600 mb-3">{{ $message }}</p>
            @enderror

            <form method="POST" action="{{ route('assets.import.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">File Excel / CSV</label>
                    <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                        class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                    <p class="text-xs text-slate-400 mt-1">Format: .xlsx, .xls, atau .csv — maks. 5MB.</p>
                </div>
                <div class="flex gap-3">
                    <x-button type="submit">Upload &amp; Import</x-button>
                    <a href="{{ route('assets.index') }}"><x-button type="button" variant="secondary">Batal</x-button></a>
                </div>
            </form>
        </div>
    </x-card>
</x-layout>
