<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ContactMessageController extends Controller
{
    /**
     * Display a listing of contact messages.
     */
    public function index(): JsonResponse
    {
        $messages = ContactMessage::orderByDesc('created_at')->get();

        return response()->json([
            'success' => true,
            'data' => $messages,
            'message' => 'Daftar pesan berhasil diambil.',
        ]);
    }

    /**
     * Store a newly created contact message (from Hugo frontend).
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $contact = ContactMessage::create($validated);

        return response()->json([
            'success' => true,
            'data' => $contact,
            'message' => 'Pesan berhasil terkirim. Terima kasih!',
        ], 201);
    }

    /**
     * Display the specified contact message.
     */
    public function show(ContactMessage $contactMessage): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $contactMessage,
        ]);
    }

    /**
     * Mark a message as read.
     */
    public function update(Request $request, ContactMessage $contactMessage): JsonResponse
    {
        $contactMessage->update([
            'is_read' => $request->input('is_read', true),
        ]);

        return response()->json([
            'success' => true,
            'data' => $contactMessage,
            'message' => 'Status pesan berhasil diperbarui.',
        ]);
    }

    /**
     * Remove the specified contact message.
     */
    public function destroy(ContactMessage $contactMessage): JsonResponse
    {
        $contactMessage->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil dihapus.',
        ]);
    }
}
