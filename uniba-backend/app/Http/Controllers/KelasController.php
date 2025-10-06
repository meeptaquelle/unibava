<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
  public function index(Request $request)
{
    $query = Kelas::query();

    if ($request->has('search') && $request->search) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('nama',  "%$search%")
            ->orWhere('kode',   "%$search%");
            // Add more fields if you want
        }); 
    }

    return $query->paginate($request->per_page ?? 50);
} 
    public function store(Request $request)
    {
        return Kelas::create($request->all());
    }

    public function show($id)
    {
        return Kelas::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $data = Kelas::findOrFail($id);  
        $data->update($request->all());
        return $data;
    }

    public function destroy($id)
    {
        Kelas::destroy($id);
        return response()->noContent();
    }

    
}
