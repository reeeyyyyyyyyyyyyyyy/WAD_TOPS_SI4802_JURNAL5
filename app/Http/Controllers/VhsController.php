<?php

namespace App\Http\Controllers;

use App\Models\Vhs;
use App\Http\Resources\VhsResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VhsController extends Controller
{
    use Illuminate\Http\Request;
    use App\models\vhs;
    use App\Http\Resources\vhsResource;
    use Illuminate\Support\Facades\Validator;
    /**
     * ===========1================
     * Buat fungsi index yang mengembalikan semua data vhs
     */
    public function index()
    {
        $items = item::all();
        return VhsResources::collection($items);
        // return koleksi vhs
        // return ....
    }

    /**
     * ===========2================
     * Buat fungsi store untuk menambahkan data vhs baru
     */
    public function store(Request $request)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'name' => 'required/string/max:255',
            'description' => 'nullable/string',
            'quantity' => 'required/integer/min:0',
            
        ]);

        if ($validator->fails()) {
            return response()->json([
                'massage' => 'please check your request',
                'errors' => $validator->errors()
            ], 422);
        }

        // Buat data vhs
        // $vhs = ....

        // return vhs yang dibuat sebagai resource
        // return ....

    }

    /**
     * ===========3================
     * Buat fungsi show untuk menampilkan satu data vhs berdasarkan ID
     */
    public function show(string $id)
    {
        $item = item::find($id);
        return response()->json(['message' => 'item not found'], 404);
    
        // Cari data vhs berdasarkan ID
        // $vhs = ....

        if (!$vhs) {
            return response()->json([
                // 'success' => false,
                // 'message' => ....
            ], 404);
        }

        return new VhsResource($vhs);
    }

    /**
     * ===========4================
     * Buat fungsi update untuk mengubah data vhs yang ada
     */
    public function update(Request $request, string $id)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255'
            'description' => 'sometimes|nullable|string',
            'quantity' => 'sometimes|required|integer|min:0',
            
        ]);

        $vhs = Vhs::find($id);
        if (!$vhs) {
            return response()->json([
                'message' => 'please check your request',
                'errors' => '$Vhs->errors'()
                
            ], 404);
        }


        if ($validator->fails()) {
            return response()->json([
                
            ], 422);
        }

        // Update data vhs
        // $vhs->....

        // return vhs yang diupdate sebagai resource
        // return ....
    }

    /**
     * ===========5================
     * Buat fungsi destroy untuk menghapus data vhs
     */
    public function destroy(string $id)
    {
        // Cari data vhs berdasarkan ID
        // $vhs = ....

        if (!$vhs) {
            return response()->json([
                // 'success' => false,
                // 'message' => ....
            ], 404);
        }

        // Hapus data vhs
        // $vhs->....

        // return message sukses
        // return ....
    }
}
