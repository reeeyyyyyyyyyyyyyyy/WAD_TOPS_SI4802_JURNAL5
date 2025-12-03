<?php

namespace App\Http\Controllers;

use App\Models\Bluray;
use App\Http\Resources\BlurayResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BlurayController extends Controller
{
    /**
     * ===========1================
     * Buat fungsi index yang mengembalikan semua data bluray
     */
    public function index()
    {
        $blurays = Bluray::all();
        return BlurayResource::collection($blurays);
        // ambil semua data bluray
        // $blurays = ....

        // return koleksi bluray
        // return ....
    }

    /**
     * ===========2================
     * Buat fungsi store untuk menambahkan data bluray baru
     */
    public function store(Request $request)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
                'title' =>'required|string|max:255',
                'artist' =>'required|string|max:255',
                'year' =>'required',

        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
                // 'success' => false,
                // 'errors' => ....
            ], 422);
        }

        // Buat data bluray
        // $bluray = ....
        $bluray = Bluray::create($validator->validated());

        // return bluray yang dibuat sebagai resource
        // return ....
        return (new BlurayResource($bluray))
                    ->additional(['message' => 'Bluray created successfully'])
                    ->response()
                    ->setStatusCode(201);

    }

    /**
     * ===========3================
     * Buat fungsi show untuk menampilkan satu data bluray berdasarkan ID
     */
    public function show(string $id)
    {
        $bluray = Bluray::find($id);
        // Cari data bluray berdasarkan ID
        // $bluray = ....

        if (!$bluray) {
            return response()->json([
                'success' => false,
                'message' => 'Bluray not found'
                // 'success' => false,
                // 'message' => ....
            ], 404);
        }
        return new BlurayResource($bluray);

        // return bluray sebagai resource
        // return ....
    }

    /**
     * ===========4================
     * Buat fungsi update untuk mengubah data bluray yang ada
     */
    public function update(Request $request, string $id)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'artist' => 'sometimes|required|string|max:255',
            'year' => 'required',
            
        ]);
        $bluray = Bluray::find($id);
        // Cari data bluray berdasarkan ID
        // $bluray = ....

        if (!$bluray) {
            return response()->json([
                'success' => false,
                'message' => 'Bluray not found'
                // 'success' => false,
                // 'message' => ....
            ], 404);
        }


        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
                // 'success' => false,
                // 'errors' => ....
            ], 422);
        }

        $bluray->update($validator->validated());
        // Update data bluray
        // $bluray->....
        return (new BlurayResource($bluray))
                    ->additional(['message' => 'Bluray updated successfully'])
                    ->response()
                    ->setStatusCode(200);

        // return bluray yang diupdate sebagai resource
        // return ....
    }

    /**
     * ===========5================
     * Buat fungsi destroy untuk menghapus data bluray
     */
    public function destroy(string $id)
    {
        // Cari data bluray berdasarkan ID
        // $bluray = ....
        $bluray = Bluray::find($id);
        if (!$bluray) {
            return response()->json([
                'success' => false,
                'message' => 'Bluray not found'
                // 'success' => false,
                // 'message' => ....
            ], 404);
        }

        $bluray->delete();
        // Hapus data bluray
        // $bluray->....
        return response()->json(['message' => 'Bluray deleted successfully'],200);
        // return message sukses
        // return ....
    }
}
