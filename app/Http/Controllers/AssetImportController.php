<?php

namespace App\Http\Controllers;

use App\Exports\AssetImportTemplateExport;
use App\Imports\AssetsImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AssetImportController extends Controller
{
    public function show()
    {
        return view('assets.import');
    }

    public function template()
    {
        return Excel::download(new AssetImportTemplateExport, 'template-import-asset.xlsx');
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ]);

        $import = new AssetsImport;
        Excel::import($import, $request->file('file'));

        $summary = "Import selesai: {$import->created} aset dibuat, {$import->updated} aset diperbarui.";

        return back()
            ->with('success', $summary)
            ->with('import_errors', $import->errors);
    }
}
