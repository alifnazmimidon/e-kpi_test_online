<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
            'email'           => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->worker_id, 'worker_id'),
            ],
            'phone'           => ['nullable', 'string', 'max:20', 'regex:/^\+?[0-9\s\-()]+$/'],
            'positions'       => ['nullable', 'array'],
            'positions.*'     => ['string', 'min:2', 'max:60'],
            'profile_pic_url' => ['nullable', 'string'],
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

        $mergedPositions = $existingPositions;
        $lowerExisting = array_map('strtolower', $existingPositions);

        foreach ($incomingPositions as $pos) {
            if (!in_array(strtolower($pos), $lowerExisting, true)) {
                $mergedPositions[] = $pos;
                $lowerExisting[] = strtolower($pos);
            }
        }

        // 2. VALIDASI & SIMPAN GAMBAR PROFIL (BASE64 TERUS KE DATABASE)
        $finalPhoto = $user->profile_photo;

        if ($request->has('profile_pic_url')) {
            $rawPic = trim((string) $request->input('profile_pic_url', ''));

            if ($rawPic === '') {
                $finalPhoto = null;
            } elseif (Str::startsWith($rawPic, 'data:image/')) {
                if (!preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,/', $rawPic)) {
                    return response()->json([
                        'message' => 'Format gambar tidak sah.',
                        'errors'  => ['profile_pic_url' => ['Hanya fail PNG, JPG, atau WEBP dibenarkan.']]
                    ], 422);
                }

                $base64Data = substr($rawPic, strpos($rawPic, ',') + 1);
                $binary = base64_decode($base64Data, true);

                if ($binary === false || strlen($binary) > 2 * 1024 * 1024) {
                    return response()->json([
                        'message' => 'Saiz gambar terlalu besar atau rosak.',
                        'errors'  => ['profile_pic_url' => ['Gambar mesti kurang daripada 2 MB.']]
                    ], 422);
                }

                $finalPhoto = $rawPic;
            }
        }

        // 3. KEMAS KINI PANGKALAN DATA
        try {
            \Illuminate\Support\Facades\DB::statement('ALTER TABLE users MODIFY profile_photo LONGTEXT NULL');
        } catch (\Throwable $e) {
            // Abaikan jika kolum sudah LONGTEXT atau tiada kebenaran ALTER
        }

        $user->full_name     = $validated['name'];
        $user->email         = $validated['email'];
        $user->phone         = $validated['phone'] ?? null;
        $user->positions     = $mergedPositions;
        $user->profile_photo = $finalPhoto;
        $user->save();

        $photoUrl = '';
        if ($finalPhoto) {
            $photoUrl = Str::startsWith($finalPhoto, ['data:image/', 'http://', 'https://'])
                ? $finalPhoto
                : asset('storage/' . $finalPhoto);
        }

        return response()->json([
            'message'         => 'Profile details updated and saved!',
            'positions'       => $mergedPositions,
            'profile_pic_url' => $photoUrl,
        ]);
    }
}