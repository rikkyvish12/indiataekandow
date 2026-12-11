<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ChangePasswordController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the Change Password form for the authenticated console user.
     */
    public function show()
    {
        return view('pages.admin.change_password', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Validate and update the authenticated user's password.
     */
    public function update(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'new_password'     => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => 'Please enter your current password.',
            'new_password.required'     => 'Please enter a new password.',
            'new_password.min'          => 'New password must be at least 8 characters long.',
            'new_password.confirmed'    => 'New password confirmation does not match.',
            'new_password.different'    => 'New password must be different from your current password.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->input('current_password'), $user->password)) {
            return back()
                ->withErrors(['current_password' => 'The current password you entered is incorrect.'])
                ->withInput($request->except(['current_password', 'new_password', 'new_password_confirmation']));
        }

        $user->password = Hash::make($request->input('new_password'));
        $user->save();

        // Regenerate session ID after credential change
        $request->session()->regenerate();

        return redirect()
            ->route('account.password.edit')
            ->with('password_status', 'Your password has been updated successfully.');
    }
}
