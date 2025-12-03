<?php

namespace App\Http\Controllers;

use App\Models\Dvd;
use App\Http\Resources\DvdResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DvdController extends Controller
{
    /**
     * ===========1================
     * Buat fungsi index yang mengembalikan semua data dvd
     */
    public function index()
    {
        $dvds = Dvd::all();
        return DvdResource::collection($dvds); 
        // ambil semua data dvd
       

        // return koleksi dvd
        // return ....
    }

    /**
     * ===========2================
     * Buat fungsi store untuk menambahkan data dvd baru
     */
    public function store(Request $request)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'year' => 'required|integer|min:0',
            
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        $dvd = Dvd::create($validator->validated());

        return (new DVDResource($dvd))
        ->addtional(['message' => 'Dvd created sucsessfully'])
        ->response()
        ->setStatusCode(201);

        // Buat data dvd
        // $dvd = ....

        // return dvd yang dibuat sebagai resource
        // return ....

    }

    /**
     * ===========3================
     * Buat fungsi show untuk menampilkan satu data dvd berdasarkan ID
     */
    public function show(string $id)
    {
        $dvd = Dvd::find($id);
        // Cari data dvd berdasarkan ID
        // $dvd = ....

        if (!$dvd) {
            return response()->json([
                'success' => false,
                'message' => 'dvd not found'
            ], 404);
        }

        // return dvd sebagai resource
        // return ....
    }

    /**
     * ===========4================
     * Buat fungsi update untuk mengubah data dvd yang ada
     */
    public function update(Request $request, string $id)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'artist' =>'sometimes|required|string|max:255',
            'year' => 'sometimes|required|integer|min:0',
            
        ]);

        // Cari data dvd berdasarkan ID
        $dvd = Dvd::find($id);

        if (!$dvd) {
            return response()->json([
                'success' => false,
                'message' => 'please check your request'
            ], 404);
        }


        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Update data dvd
        $dvd->update($validator->validated());

        // return dvd yang diupdate sebagai resource
        return (new DvdResource($dvd))
        ->additional(['message' => 'dvd updated successfully'])
        ->response()
        ->setStatusCode(200);
    }

    /**
     * ===========5================
     * Buat fungsi destroy untuk menghapus data dvd
     */
    public function destroy(string $id)
    {
        // Cari data dvd berdasarkan ID
        $dvd = Dvd::find($id);

        if (!$dvd) {
            return response()->json([
                'success'=> false,
                'message' => 'dvd not found'
            ], 404);
        }

        // Hapus data dvd
        $dvd->delete();

        // return message sukses
        return response[]->json([
            'message'=>'dvd deleted'
        ], 200);
    }
}
