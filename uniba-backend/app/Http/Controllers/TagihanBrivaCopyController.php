<?php

namespace App\Http\Controllers;

use App\Models\TagihanBrivaCopy;
use Illuminate\Http\Request;

class TagihanBrivaCopyController extends Controller
{

public function index(Request $request)
{
    $query = TagihanBrivaCopy::query();

    if ($request->has('search') && $request->search) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('custCode', 'like', "%$search%")
              ->orWhere('nama', 'like', "%$search%");
            // Add more fields if you want
        });
    }

    return $query->paginate($request->per_page ?? 50);
}

    public function store(Request $request)
    {
        return TagihanBrivaCopy::create($request->all());
    }

    public function show($id)
    {
        return TagihanBrivaCopy::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $data = TagihanBrivaCopy::findOrFail($id);  
        $data->update($request->all());
        return $data;
    }

    public function destroy($id)
    {
        TagihanBrivaCopy::destroy($id);
        return response()->noContent();
    } 
}
