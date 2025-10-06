<?php

namespace App\Http\Controllers;

use App\Models\SemesterAktif;
use Illuminate\Http\Request;

class SemesterAktifController extends Controller
{
  public function index(Request $request)
{
    $query = SemesterAktif::query();

    if ($request->has('search') && $request->search) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('kode_tahun_akademik', 'like', "%$search%");
            // Add more fields if you want
        }); 
    }

    return $query->paginate($request->per_page ?? 50);
} 
   
    public function store(Request $request)
    {
        return SemesterAktif::create($request->all());
    }

    public function show($id)
    {
        return SemesterAktif::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $data = SemesterAktif::findOrFail($id);  
        $data->update($request->all());
        return $data;
    }

    public function destroy($id)
    {
        SemesterAktif::destroy($id);
        return response()->noContent();
    } 
}
