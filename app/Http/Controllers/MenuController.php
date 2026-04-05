<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class MenuController extends Controller
{
    /**
     * Ambil semua menu.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'message' => 'Berhasil mengambil data menu',
            'data' => Menu::all(),
        ]);
    }

    /**
     * Tambah menu baru.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'category' => 'required|string|max:100',
                'is_available' => 'boolean',
            ]);

            $menu = Menu::create($data);

            return response()->json(['message' => 'Menu berhasil ditambahkan', ...$menu->toArray()], 201);
        } catch (ValidationException $e) {
            return response()->json(['message' => 'Validasi gagal', 'errors' => $e->errors()], 422);
        }
    }

    /**
     * Detail menu.
     */
    public function show(Menu $menu): JsonResponse
    {
        return response()->json(['message' => 'Berhasil mengambil detail menu', ...$menu->toArray()]);
    }

    /**
     * Update menu (penuh).
     */
    public function replace(Request $request, Menu $menu): JsonResponse
    {
        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'category' => 'required|string|max:100',
                'is_available' => 'boolean',
            ]);

            $menu->update($data);

            return response()->json(['message' => 'Menu berhasil diperbarui', ...$menu->toArray()]);
        } catch (ValidationException $e) {
            return response()->json(['message' => 'Validasi gagal', 'errors' => $e->errors()], 422);
        }
    }

    /**
     * Update menu (sebagian).
     */
    public function update(Request $request, Menu $menu): JsonResponse
    {
        try {
            $data = $request->validate([
                'name' => 'sometimes|string|max:255',
                'description' => 'nullable|string',
                'price' => 'sometimes|numeric|min:0',
                'category' => 'sometimes|string|max:100',
                'is_available' => 'boolean',
            ]);

            $menu->update($data);

            return response()->json(['message' => 'Menu berhasil diperbarui', ...$menu->toArray()]);
        } catch (ValidationException $e) {
            return response()->json(['message' => 'Validasi gagal', 'errors' => $e->errors()], 422);
        }
    }

    /**
     * Hapus menu.
     */
    public function destroy(Menu $menu): JsonResponse
    {
        $menu->delete();

        return response()->json(['message' => 'Menu berhasil dihapus']);
    }
}
