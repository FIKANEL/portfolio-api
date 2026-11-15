<?php

namespace App\Http\Controllers;

use App\Models\SocialLink;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SocialLinkController extends Controller
{
    /**
     * Display a listing of social links.
     */
    public function index(): JsonResponse
    {
        $links = SocialLink::orderBy('order')->get();

        return response()->json([
            'success' => true,
            'data' => $links,
            'message' => 'Daftar social links berhasil diambil.',
        ]);
    }

    /**
     * Store a newly created social link.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'platform' => 'required|string|max:255',
            'url' => 'required|url|max:255',
            'username' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
        ]);

        $link = SocialLink::create($validated);

        return response()->json([
            'success' => true,
            'data' => $link,
            'message' => 'Social link berhasil ditambahkan.',
        ], 201);
    }

    /**
     * Display the specified social link.
     */
    public function show(SocialLink $socialLink): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $socialLink,
        ]);
    }

    /**
     * Update the specified social link.
     */
    public function update(Request $request, SocialLink $socialLink): JsonResponse
    {
        $validated = $request->validate([
            'platform' => 'sometimes|required|string|max:255',
            'url' => 'sometimes|required|url|max:255',
            'username' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
        ]);

        $socialLink->update($validated);

        return response()->json([
            'success' => true,
            'data' => $socialLink,
            'message' => 'Social link berhasil diperbarui.',
        ]);
    }

    /**
     * Remove the specified social link.
     */
    public function destroy(SocialLink $socialLink): JsonResponse
    {
        $socialLink->delete();

        return response()->json([
            'success' => true,
            'message' => 'Social link berhasil dihapus.',
        ]);
    }
}
