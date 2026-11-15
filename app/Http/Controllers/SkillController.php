<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SkillController extends Controller
{
    /**
     * Display a listing of skills.
     */
    public function index(): JsonResponse
    {
        $skills = Skill::orderBy('order')->get();

        return response()->json([
            'success' => true,
            'data' => $skills,
            'message' => 'Daftar keahlian berhasil diambil.',
        ]);
    }

    /**
     * Store a newly created skill.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:10',
            'level' => 'required|integer|min:0|max:100',
            'order' => 'nullable|integer',
        ]);

        $skill = Skill::create($validated);

        return response()->json([
            'success' => true,
            'data' => $skill,
            'message' => 'Keahlian berhasil ditambahkan.',
        ], 201);
    }

    /**
     * Display the specified skill.
     */
    public function show(Skill $skill): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $skill,
        ]);
    }

    /**
     * Update the specified skill.
     */
    public function update(Request $request, Skill $skill): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'icon' => 'nullable|string|max:10',
            'level' => 'sometimes|required|integer|min:0|max:100',
            'order' => 'nullable|integer',
        ]);

        $skill->update($validated);

        return response()->json([
            'success' => true,
            'data' => $skill,
            'message' => 'Keahlian berhasil diperbarui.',
        ]);
    }

    /**
     * Remove the specified skill.
     */
    public function destroy(Skill $skill): JsonResponse
    {
        $skill->delete();

        return response()->json([
            'success' => true,
            'message' => 'Keahlian berhasil dihapus.',
        ]);
    }
}
