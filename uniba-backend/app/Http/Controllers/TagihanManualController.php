<?php

namespace App\Http\Controllers;

use App\Models\TagihanManual;
use Illuminate\Http\Request;

class TagihanManualController extends Controller
{
public function index(Request $request)
{
    $query = TagihanManual::query();

    if ($request->has('search') && $request->search) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('id', "%$search%")
              ->orWhere('nim', 'like', "%$search%")
              ->orWhere('nama', 'like', "%$search%");
            // Add more fields if you want
        });
    }
    

    return $query->paginate($request->per_page ?? 50);
}
    public function store(Request $request)
    {
        return TagihanManual::create($request->all());
    }

    public function show($id)
    {
        return TagihanManual::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $data = TagihanManual::findOrFail($id);  
        $data->update($request->all());
        return $data;
    }

    public function destroy($id)
    {
        TagihanManual::destroy($id);
        return response()->noContent();
    } 
}
