<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
 public function index(Request $request)
{
    $query = Mahasiswa::query();

    if ($request->has('search') && $request->search) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('id', "%$search%")
              ->orWhere('nim',  "%$search%")
              ->orWhere('nama', 'like', "%$search%")
              ->orWhere('id_jurusan', 'like', "%$search%")
              ->orWhere('angkatan', 'like', "%$search%");
            // Add more fields if you want
        });
    }
    

    return $query->paginate($request->per_page ?? 50);
}
    public function store(Request $request)
    {
        return Mahasiswa::create($request->all());
    }

    public function show($id)
    {
        return Mahasiswa::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $data = Mahasiswa::findOrFail($id);  
        $data->update($request->all());
        return $data;
    }

    public function destroy($id)
    {
        Mahasiswa::destroy($id);
        return response()->noContent();
    } 
}
