<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\ChangePasswordRequest;
use App\Http\Requests\Api\User\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * @group User Profile
 *
 * Manajemen profil user.
 */
class UserController extends Controller
{
    use ApiResponse;

    /**
     * Lihat Profil
     *
     * @authenticated
     */
    public function profile(Request $request): JsonResponse
    {
        return $this->success(
            new UserResource($request->user()),
            'Data profil'
        );
    }

    /**
     * Update Profil
     *
     * @authenticated
     */
    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            if ($user->image_url) {
                Storage::disk('public')->delete($user->image_url);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $data['image_url'] = $path;
            unset($data['avatar']);
        }

        $user->update($data);

        return $this->success(
            new UserResource($user->fresh()),
            'Profil berhasil diperbarui'
        );
    }

    /**
     * Ubah Password
     *
     * @authenticated
     */
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        $user = $request->user();

        if (!Hash::check($request->old_password, $user->password)) {
            return $this->error('Password lama salah', null, 422);
        }

        $user->update(['password' => bcrypt($request->new_password)]);

        return $this->success(null, 'Password berhasil diubah');
    }
}
