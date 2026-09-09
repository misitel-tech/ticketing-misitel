<?php

namespace App\Http\Controllers;

use App\Models\ReplacementSigner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReplacementSignerController extends Controller
{
    public function edit()
    {
        abort_unless(auth()->user()->isIt(), 403);

        return view('settings.replacement-signers', [
            'diajukan' => ReplacementSigner::group('diajukan'),
            'mengetahui' => ReplacementSigner::group('mengetahui'),
            'disetujui' => ReplacementSigner::group('disetujui'),
        ]);
    }

    /**
     * Replace-all: the form sends the full current list per group (rows can be
     * freely added/removed client-side before submitting), so we just wipe and
     * re-insert rather than trying to diff individual rows.
     */
    public function update(Request $request)
    {
        abort_unless(auth()->user()->isIt(), 403);

        $data = $request->validate([
            'diajukan' => ['array'],
            'diajukan.*' => ['required', 'string', 'max:255'],
            'mengetahui' => ['array'],
            'mengetahui.*' => ['required', 'string', 'max:255'],
            'disetujui' => ['array'],
            'disetujui.*' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($data) {
            ReplacementSigner::query()->delete();

            foreach (array_values($data['diajukan'] ?? []) as $i => $name) {
                ReplacementSigner::create(['name' => $name, 'group' => 'diajukan', 'sort_order' => $i]);
            }
            foreach (array_values($data['mengetahui'] ?? []) as $i => $name) {
                ReplacementSigner::create(['name' => $name, 'group' => 'mengetahui', 'sort_order' => $i]);
            }
            foreach (array_values($data['disetujui'] ?? []) as $i => $name) {
                ReplacementSigner::create(['name' => $name, 'group' => 'disetujui', 'sort_order' => $i]);
            }
        });

        return back()->with('success', 'Daftar penandatangan berhasil diperbarui.');
    }
}
