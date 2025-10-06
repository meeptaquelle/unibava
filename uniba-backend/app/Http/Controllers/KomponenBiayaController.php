<?php

namespace App\Http\Controllers;

use App\Models\KomponenBiaya;
use Illuminate\Http\Request;

class KomponenBiayaController extends Controller
{
  public function index(Request $request)
{
    $query = KomponenBiaya::query();

    if ($request->has('search') && $request->search) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('id', 'like', "%$search%")
              ->orWhere('angkatan', 'like', "%$search%")
              ->orWhere('id_jurusan',  'like', "%$search%");
            // Add more fields if you want
        });
    }

    return $query->paginate($request->per_page ?? 50);
} 


    public function store(Request $request)
    {
        return KomponenBiaya::create($request->all());
    }

    public function show($id)
    {
        return KomponenBiaya::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $data = KomponenBiaya::findOrFail($id);  
        $data->update($request->all());
        return $data;
    }

    public function destroy($id)
    {
        KomponenBiaya::destroy($id);
        return response()->noContent();
    } 
}
