<?php

namespace App\Http\Controllers;

use App\Models\AboutInfo;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AboutInfoController extends Controller
{
    /**
     * Get the about info (returns the first/only record).
     */
    public function index(): JsonResponse
    {
        $about = AboutInfo::first();

        return response()->json([
            'success' => true,
            'data' => $about,
            'message' => 'Informasi profil berhasil diambil.',
        ]);
    }

    /**
     * Create or update about info (upsert — only one record allowed).
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'tagline' => 'required|string|max:255',
            'university' => 'required|string|max:255',
            'program_studi' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'nullable|string|max:255',
            'focus' => 'nullable|string|max:255',
            'hero_greeting' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:500',
            'email' => 'nullable|email|max:255',
            'profile_image' => 'nullable|string|max:255',
        ]);

        $about = AboutInfo::first();

        if ($about) {
            $about->update($validated);
            $message = 'Informasi profil berhasil diperbarui.';
        } else {
            $about = AboutInfo::create($validated);
            $message = 'Informasi profil berhasil dibuat.';
        }

        return response()->json([
            'success' => true,
            'data' => $about,
            'message' => $message,
        ], $about->wasRecentlyCreated ? 201 : 200);
    }

    /**
     * Update about info.
     */
    public function update(Request $request, AboutInfo $aboutInfo): JsonResponse
    {
        $validated = $request->validate([
            'full_name' => 'sometimes|required|string|max:255',
            'tagline' => 'sometimes|required|string|max:255',
            'university' => 'sometimes|required|string|max:255',
            'program_studi' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'location' => 'nullable|string|max:255',
            'focus' => 'nullable|string|max:255',
            'hero_greeting' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:500',
            'email' => 'nullable|email|max:255',
            'profile_image' => 'nullable|string|max:255',
        ]);

        $aboutInfo->update($validated);

        return response()->json([
            'success' => true,
            'data' => $aboutInfo,
            'message' => 'Informasi profil berhasil diperbarui.',
        ]);
    }
}
