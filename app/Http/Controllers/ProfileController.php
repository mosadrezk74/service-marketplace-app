<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $lang = $request->header('Accept-Language', 'ar');

        if (!in_array($lang, ['ar', 'en'])) {
            $lang = 'ar';
        }
        $user->update(['last_active_at' => now()]);
        return api_success(new UserResource($user), __('messages.profile_retrieved_success'));
    }


    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = $request->user();
        $validated = $request->validated();

        if ($request->hasFile('img')) {
            $validated['img'] = $request->file('img')->store('images', 'public');
        }

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }
        try {
            DB::transaction(function () use ($user, $validated) {
                $user->update($validated);
            });

            return api_success(new UserResource($user), __('messages.profile_updated_success'));
        } catch (\Throwable $e) {
            return api_error(__('messages.error'));
        }
    }

}
