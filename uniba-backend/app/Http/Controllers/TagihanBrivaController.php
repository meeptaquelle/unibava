<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\TagihanBriva;
use Illuminate\Http\Request;

class TagihanBrivaController extends Controller
{
  public function index(Request $request)
{
    $query = TagihanBriva::query();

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
    try {
        $validatedData = $request->validate([
            'custCode' => 'required|string|unique:tagihan_brivas,custCode|max:100',
            'nama' => 'required|string|max:100',
            'amount' => 'required|integer',
            'keterangan' => 'nullable|string|max:100',
            'status_singkron' => 'required|integer|in:0,1',
            'status_bayar' => 'required|integer|in:0,1',
            'status_copy' => 'required|integer|in:0,1',
        ]);

        DB::statement('CALL addTagihan(?, ?, ?, ?, ?, ?, ?)', [
            $validatedData['custCode'],
            $validatedData['nama'],
            $validatedData['amount'],
            $validatedData['keterangan'],
            $validatedData['status_singkron'],
            $validatedData['status_bayar'],
            $validatedData['status_copy'],
        ]);

        return response()->json(['message' => 'Record created'], 201);

    } catch (\Illuminate\Validation\ValidationException $e) {
        // This ensures validation error returns proper HTTP 422
        return response()->json([
            'message' => 'Validation failed',
            'errors' => $e->errors(),
        ], 422);

    } catch (\Throwable $e) {
        // Any other DB or code error returns 500
        return response()->json([
            'message' => 'Failed to create record',
            'error' => $e->getMessage(),
        ], 500);
    }
}


    public function show($custCode)
    {
        return TagihanBriva::findOrFail($custCode);
    }

public function update(Request $request, $custCode)
{
    $validatedData = $request->validate([
        'nama' => 'required|string|max:100',
        'amount' => 'required|integer',
        'keterangan' => 'nullable|string|max:100',
        'status_singkron' => 'required|integer|in:0,1',
        'status_bayar' => 'required|integer|in:0,1',
        'status_copy' => 'required|integer|in:0,1',
    ]);

    DB::statement('CALL updateTagihan(?, ?, ?, ?, ?, ?, ?)', [
        $custCode,
        $validatedData['nama'],
        $validatedData['amount'],
        $validatedData['keterangan'],
        $validatedData['status_singkron'],
        $validatedData['status_bayar'],
        $validatedData['status_copy'],
    ]);

    return response()->json(['message' => 'Record updated'], 200);
}


    public function destroy($custCode)
    {
        TagihanBriva::destroy($custCode);
        return response()->noContent();
    }
    
}
