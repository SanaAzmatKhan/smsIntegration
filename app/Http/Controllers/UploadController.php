<?php

namespace App\Http\Controllers;

use RecipientsImport;
use App\Models\BulkUpload;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Excel;


class UploadController extends Controller
{
    

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        $file = $request->file('file');
        $path = $file->store('uploads');

        $import = new RecipientsImport();
        Excel::import($import, $file);

        $bulk = BulkUpload::create([
            'user_id' => $request->user()->id ?? null,
            'filename' => $file->getClientOriginalName(),
            'total_rows' => 0, 
            'imported_rows' => $import->getImportedCount(),
            'errors' => $import->getErrors(),
        ]);

        return response()->json(['ok' => true, 'imported' => $import->getImportedCount(), 'errors' => $import->getErrors()]);
    }
}
