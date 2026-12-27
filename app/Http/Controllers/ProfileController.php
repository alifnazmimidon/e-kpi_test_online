<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->load('department');

        return view('profile-edit', compact('user'));
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name'            => ['required', 'string', 'min:2', 'max:255'],
            'email'           => ['required','email','max:255',Rule::unique('users', 'email')->ignore($user->worker_id, 'worker_id'),],
            'phone'           => ['nullable', 'string', 'max:20', 'regex:/^\+?[0-9\s\-()]+$/'],
            'positions'       => ['nullable', 'array'],
            'positions.*'     => ['string', 'min:2', 'max:60'],
            'profile_pic_url' => ['nullable', 'string'], // Untuk Base64 crop atau string kosong (buang gambar)
        ]);

        // 1. LOGIK MERGE-ONLY UNTUK JAWATAN (Halang pemadaman rekod lama)
        $existingPositions = is_array($user->positions)
            ? $user->positions
            : (json_decode($user->positions ?? '[]', true) ?: []);

        $incomingPositions = collect($validated['positions'] ?? [])
            ->map(fn ($p) => trim(preg_replace('/\s+/', ' ', $p)))
            ->filter(fn ($p) => $p !== '')
            ->values()
            ->all();

        // Gabungkan tanpa duplikasi (case-insensitive)
        $mergedPositions = $existingPositions;
        $lowerExisting = array_map('strtolower', $existingPositions);

        foreach ($incomingPositions as $pos) {
            if (!in_array(strtolower($pos), $lowerExisting, true)) {
                $mergedPositions[] = $pos;
                $lowerExisting[] = strtolower($pos);
            }
        }

        // 2. VALIDASI & SIMPAN GAMBAR PROFIL (BASE64) DENGAN SELAMAT
        $finalPhotoPath = $user->profile_photo;

        if ($request->has('profile_pic_url')) {
            $rawPic = trim((string) $request->input('profile_pic_url', ''));

            if ($rawPic === '') {
                // Pengguna klik "Remove photo"
                if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                    Storage::disk('public')->delete($user->profile_photo);
                }
                $finalPhotoPath = null;
            } elseif (Str::startsWith($rawPic, 'data:image/')) {
                // Validasi format Base64 image
                if (!preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,/', $rawPic, $matches)) {
                    return response()->json([
                        'message' => 'Format gambar tidak sah.',
                        'errors'  => ['profile_pic_url' => ['Hanya fail PNG, JPG, atau WEBP dibenarkan.']]
                    ], 422);
                }

                $ext = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
                $base64Data = substr($rawPic, strpos($rawPic, ',') + 1);
                $binary = base64_decode($base64Data, true);

                // Had saiz 5MB (selepas decode)
                if ($binary === false || strlen($binary) > 5 * 1024 * 1024) {
                    return response()->json([
                        'message' => 'Saiz gambar terlalu besar atau rosak.',
                        'errors'  => ['profile_pic_url' => ['Gambar mesti kurang daripada 5 MB.']]
                    ], 422);
                }

                // Padam gambar lama jika ada
                if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                    Storage::disk('public')->delete($user->profile_photo);
                }

                // Simpan guna nama rawak UUID (elak overwrite / path traversal)
                $filename = 'profile-photos/' . Str::uuid() . '.' . $ext;
                Storage::disk('public')->put($filename, $binary);
                $finalPhotoPath = $filename;
            }
        }

        // 3. KEMAS KINI PANGKALAN DATA
        $user->full_name     = $validated['name'];
        $user->email         = $validated['email'];
        $user->phone         = $validated['phone'] ?? null;
        $user->positions     = $mergedPositions;
        $user->profile_photo = $finalPhotoPath;
        $user->save();

        return response()->json([
            'message'         => 'Profile details updated and saved!',
            'positions'       => $mergedPositions,
            'profile_pic_url' => $finalPhotoPath ? asset('storage/' . $finalPhotoPath) : '',
        ]);
    }
}