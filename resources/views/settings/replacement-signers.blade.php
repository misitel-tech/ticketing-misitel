<x-layout title="Pengaturan Penandatangan">
    <div class="max-w-2xl mx-auto">
        <x-card title="Nama Penandatangan Form Request">
            <p class="text-xs text-slate-500 mb-4">
                Kolom "Diajukan Oleh" (User &amp; IT yang review) otomatis dari data sistem. Daftar "Mengetahui" &amp; "Disetujui"
                di bawah ini bebas ditambah/dikurangi — tabel tanda tangan di PDF otomatis menyesuaikan lebar kolom
                supaya tetap rapi berapa pun jumlah orangnya.
            </p>

            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-2.5 rounded-lg mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('settings.replacement-signers.update') }}"
                x-data="{
                    mengetahui: {{ Illuminate\Support\Js::from($mengetahui->pluck('name')->values()) }},
                    disetujui: {{ Illuminate\Support\Js::from($disetujui->pluck('name')->values()) }},
                }" class="space-y-6">
                @csrf @method('PATCH')

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Mengetahui</label>
                    <div class="space-y-2">
                        <template x-for="(name, i) in mengetahui" :key="i">
                            <div class="flex gap-2">
                                <input type="text" :name="'mengetahui[' + i + ']'" x-model="mengetahui[i]" required
                                    placeholder="Nama"
                                    class="flex-1 rounded-lg border-slate-300 text-sm focus:border-primary-500 focus:ring-primary-500">
                                <button type="button" @click="mengetahui.splice(i, 1)"
                                    class="text-red-500 hover:text-red-700 text-xs font-medium px-2 shrink-0">Hapus</button>
                            </div>
                        </template>
                        <template x-if="mengetahui.length === 0">
                            <p class="text-xs text-slate-400 italic">Belum ada orang di kolom ini.</p>
                        </template>
                    </div>
                    <button type="button" @click="mengetahui.push('')"
                        class="mt-2 text-xs font-medium text-primary-600 hover:text-primary-700">+ Tambah orang</button>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Disetujui</label>
                    <div class="space-y-2">
                        <template x-for="(name, i) in disetujui" :key="i">
                            <div class="flex gap-2">
                                <input type="text" :name="'disetujui[' + i + ']'" x-model="disetujui[i]" required
                                    placeholder="Nama"
                                    class="flex-1 rounded-lg border-slate-300 text-sm focus:border-primary-500 focus:ring-primary-500">
                                <button type="button" @click="disetujui.splice(i, 1)"
                                    class="text-red-500 hover:text-red-700 text-xs font-medium px-2 shrink-0">Hapus</button>
                            </div>
                        </template>
                        <template x-if="disetujui.length === 0">
                            <p class="text-xs text-slate-400 italic">Belum ada orang di kolom ini.</p>
                        </template>
                    </div>
                    <button type="button" @click="disetujui.push('')"
                        class="mt-2 text-xs font-medium text-primary-600 hover:text-primary-700">+ Tambah orang</button>
                </div>

                <x-button type="submit">Simpan</x-button>
            </form>
        </x-card>
    </div>
</x-layout>
