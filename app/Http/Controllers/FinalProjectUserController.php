<?php

namespace App\Http\Controllers;

use App\Models\FinalProjectUser;
use App\Support\FinalProjectImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class FinalProjectUserController extends Controller
{
    public function index(): View
    {
        return view('final-project.users.index', [
            'users' => FinalProjectUser::query()->orderBy('full_name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('final-project.users.form', ['user' => new FinalProjectUser]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = new FinalProjectUser;
        $this->saveUser($request, $user);

        return redirect()->route('final-project.users.index')
            ->with('success', "Staff member {$user->full_name} was created.");
    }

    public function show(FinalProjectUser $user): View
    {
        return view('final-project.users.show', compact('user'));
    }

    public function edit(FinalProjectUser $user): View
    {
        return view('final-project.users.form', compact('user'));
    }

    public function update(Request $request, FinalProjectUser $user): RedirectResponse
    {
        $this->saveUser($request, $user);

        return redirect()->route('final-project.users.index')
            ->with('success', "Staff member {$user->full_name} was updated.");
    }

    public function destroy(FinalProjectUser $user): RedirectResponse
    {
        if ($user->is(auth('final_project')->user())) {
            return back()->withErrors(['user' => 'You cannot delete the account you are signed in with.']);
        }

        if ($user->sales()->exists()) {
            return back()->withErrors(['user' => 'Staff members with sales history cannot be deleted.']);
        }

        $avatar = $user->avatar;
        $user->delete();

        if ($avatar && ! Storage::disk('public')->delete($avatar)) {
            throw new RuntimeException('Unable to delete the staff avatar.');
        }

        return redirect()->route('final-project.users.index')->with('success', 'Staff member was deleted.');
    }

    private function saveUser(Request $request, FinalProjectUser $user): void
    {
        $usernameRule = 'required|string|max:50|unique:final_project.users,username';
        if ($user->exists) {
            $usernameRule .= ','.$user->id;
        }

        $data = $request->validate([
            'username' => $usernameRule,
            'full_name' => ['required', 'string', 'max:100'],
            'password' => [$user->exists ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $previousAvatar = $user->avatar;
        if ($request->hasFile('avatar')) {
            $data['avatar'] = FinalProjectImageStorage::store($request->file('avatar'), 'avatars', 320, 320);
        }

        $user->fill($data)->save();

        if (isset($data['avatar']) && $previousAvatar && ! Storage::disk('public')->delete($previousAvatar)) {
            throw new RuntimeException('Unable to delete the previous staff avatar.');
        }
    }
}
