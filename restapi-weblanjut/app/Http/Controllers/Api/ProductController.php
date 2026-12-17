<?php

namespace App\Http\Controllers\Api;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource. (Read)
     */
    public function index():JsonResponse
    {
        $products = Product::latest()->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Daftar produk berhasil diambil.',
            'data' => $products,
        ], 200);
    }

    /**
     * Store a newly created resource in storage. (Create)
     */
    public function store(Request $request): JsonResponse
    {
        $val = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|integer|min:0',
            'stock'       => 'required|integer|min:0',
        ]);

        $product = Product::create($val);

        return response()->json([
            'success'=> true,
            'message'=> 'Produk xxx berhasil',
            'data' => $product,
        ],201); # Request berhasil dan resource baru telah dibuat.
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail produk berhasil diambil.',
            'data'    => $product,
        ], 200);
    }

    /**
     * Update the specified resource in storage. (PUT)
     */
    public function update(Request $request , string $id): JsonResponse # $products dihapus
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        // $product->update([
        //     'name' => $request->input('name', null),
        //     'description' => $request->input('description', null),
        //     'price' => $request->input('price', null),
        //     'stock' => $request->input('stock', null),
        // ]);

        $val = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|integer|min:0',
            'stock'       => 'required|integer|min:0',
        ]);

        $product->fill($val);
        $product->save();

        return response()->json([
            'method' => 'PUT',
            'data' => $product
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json([
            'success'=> true,
            'message'=> 'Produk xxx berhasil dihapus',
        ], 200);
    }
}
