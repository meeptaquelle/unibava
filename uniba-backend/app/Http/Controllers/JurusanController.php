<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
  public function index(Request $request)
{
    $query = Jurusan::query();

    if ($request->has('search') && $request->search) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('kode_jurusan', "%$search%")
              ->orWhere('jurusan', 'like', "%$search%")
              ->orWhere('kode_programstudi', "%$search%");
            // Add more fields if you want
        });
    }

    return $query->paginate($request->per_page ?? 50);
} 
   

public function store(Request $request)
{
    $validatedData = $request->validate([
        'kode_jurusan' => 'required|string|unique:jurusans,kode_jurusan|max:3',
        'jurusan' => 'required|string|max:60',
        'kode_programstudi' => 'required|string|max:10',
    ]); 

    DB::statement('CALL addJurusan(?, ?, ?)', [
        $validatedData['kode_jurusan'],
        $validatedData['jurusan'],
        $validatedData['kode_programstudi'],
    ]);

    return response()->json(['message' => 'Record created'], 201);
}

    public function show($kode_jurusan)
    {
        return Jurusan::findOrFail($kode_jurusan);
    }

public function update(Request $request, $kode_jurusan)
{
    $validatedData = $request->validate([
        'kode_jurusan' => 'required|string|max:3',
        'jurusan' => 'required|string|max:60',
        'kode_programstudi' => 'required|string|max:10',
    ]);

    DB::statement('CALL updateJurusan2(?, ?, ?, ?)', [
        $kode_jurusan,
        $validatedData['kode_jurusan'],
        $validatedData['jurusan'],
        $validatedData['kode_programstudi'],
    ]);

    return response()->json(['message' => 'Record updated'], 200);
}


    public function destroy($kode_jurusan)
    {
        Jurusan::destroy($kode_jurusan);
        return response()->noContent();
    }

    
}