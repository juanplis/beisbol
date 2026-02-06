<?php



namespace App\Http\Controllers;


use App\Models\Carga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use App\Imports\GameImport; // <--- Importante para encontrar tu clase de importación
use Maatwebsite\Excel\Facades\Excel; // <--- Importante para usar la herramienta de Excel

class BulkUploadController extends Controller
{
    public function showUploadForm()
    {
        return view('bulk_upload.index');
    }

   public function upload(Request $request)
{
    $validator = Validator::make($request->all(), [
        'file' => 'required|mimes:xlsx,csv|max:2048',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    try {
        Excel::import(new GameImport, $request->file('file'));
        return redirect()->back()->with('success', 'Datos cargados exitosamente.');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Error al cargar los datos: ' . $e->getMessage());
    }
    return view('categories.index');
}

}
