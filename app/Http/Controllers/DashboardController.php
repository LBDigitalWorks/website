<?php

namespace App\Http\Controllers;

use App\Models\LinkedCharacter;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    /**
     * Display the dashboard
     */
    public function index()
    {
        $user = Auth::user();

        // Get linked characters
        $linkedCharacters = $user->linkedCharacters()
            ->orderBy('is_primary', 'desc')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('dashboard', compact('linkedCharacters'));
    }

    /**
     * Generate a verification code for character linking
     */
    public function generateVerificationCode(Request $request)
    {
        $request->validate([
            'ign' => 'required|string|max:12|regex:/^[a-zA-Z0-9 _-]+$/',
        ]);

        $user = Auth::user();
        $ign = $request->ign;

        // Check if character already exists and is verified
        $existing = LinkedCharacter::where('user_id', $user->id)
            ->where('ign', $ign)
            ->whereNotNull('verified_at')
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'error' => 'This character is already verified and linked to your account.',
            ], 400);
        }

        // Generate a 6-digit verification code
        $verificationCode = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        // Create or update linked character record
        $linkedChar = LinkedCharacter::updateOrCreate(
            [
                'user_id' => $user->id,
                'ign' => $ign,
            ],
            [
                'verification_code' => $verificationCode,
                'verified_at' => null, // Reset verification
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Verification code generated successfully',
            'verification_code' => $verificationCode,
            'ign' => $ign,
            'expires_in_minutes' => 10,
        ]);
    }

    /**
     * Remove a linked character
     */
    public function removeCharacter(Request $request, LinkedCharacter $character)
    {
        // Ensure the character belongs to the authenticated user
        if ($character->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'error' => 'Unauthorized',
            ], 403);
        }

        $character->delete();

        return response()->json([
            'success' => true,
            'message' => 'Character removed successfully',
        ]);
    }

    /**
     * Set a character as primary
     */
    public function setPrimaryCharacter(Request $request, LinkedCharacter $character)
    {
        // Ensure the character belongs to the authenticated user
        if ($character->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'error' => 'Unauthorized',
            ], 403);
        }

        // Ensure character is verified
        if (!$character->isVerified()) {
            return response()->json([
                'success' => false,
                'error' => 'Character must be verified before setting as primary',
            ], 400);
        }

        // Remove primary status from all other characters
        LinkedCharacter::where('user_id', Auth::id())
            ->where('id', '!=', $character->id)
            ->update(['is_primary' => false]);

        // Set this character as primary
        $character->update(['is_primary' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Primary character updated successfully',
        ]);
    }
}