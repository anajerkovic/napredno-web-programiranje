<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    private const ULOGE = ['admin', 'nastavnik', 'student'];

    public function index(): View
    {
        return view('admin.users', ['users' => User::orderBy('name')->get()]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(self::ULOGE)],
        ]);

        // da admin sam sebi ne oduzme ulogu i ne zaključa aplikaciju
        if ((int) $user->id === (int) $request->user()->id) {
            return back()->with('error', __('You cannot change your own role.'));
        }

        $user->role = $data['role'];
        $user->save();

        return back()->with('status', __('Role updated.'));
    }
}