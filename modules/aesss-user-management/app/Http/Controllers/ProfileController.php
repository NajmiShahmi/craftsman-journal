<?php

namespace App\Http\Controllers;

use App\Support\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * P001 – UC002 Manage Profile (US003).
 * Parent: guardian details + account security.   Staff: staff details + account security.
 */
class ProfileController extends Controller
{
    /** viewProfile() */
    public function show()
    {
        $user = Auth::user();

        if (Role::isStaff()) {
            return view('profile.staff', ['user' => $user, 'staff' => $user->staffProfile]);
        }

        return view('profile.parent', [
            'user' => $user,
            'parent' => $user->parentProfile,
            'children' => $user->parentProfile->children()->orderBy('cName')->get(),
        ]);
    }

    /** updateProfile() */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        try {
            if (Role::isStaff()) {
                $data = $request->validate([
                    'name' => 'required|string|max:100',
                    'email' => ['required', 'email', 'max:150', Rule::unique('user_account', 'ucaEmail')->ignore($user->uacID, 'uacID')],
                    'phone' => ['required', 'regex:/^[0-9+\-\s]{9,15}$/'],
                    'organization' => 'nullable|string|max:150',
                ], ['phone.regex' => 'Please enter a valid phone number.']);

                DB::transaction(function () use ($user, $data) {
                    $user->update(['ucaEmail' => $data['email']]);
                    $user->staffProfile->update([
                        'sName' => $data['name'],
                        'sPhoneNumber' => $data['phone'],
                        'sOrganization' => $data['organization'] ?? null,
                    ]);
                });
            } else {
                $data = $request->validate([
                    'name' => 'required|string|max:100',
                    'email' => ['required', 'email', 'max:150', Rule::unique('user_account', 'ucaEmail')->ignore($user->uacID, 'uacID')],
                    'username' => ['required', 'alpha_dash', 'min:4', 'max:50', Rule::unique('user_account', 'ucaUsername')->ignore($user->uacID, 'uacID')],
                    'phone' => ['required', 'regex:/^[0-9+\-\s]{9,15}$/'],
                    'address' => 'nullable|string|max:255',
                ], ['phone.regex' => 'Please enter a valid phone number.']);

                DB::transaction(function () use ($user, $data) {
                    $user->update(['ucaEmail' => $data['email'], 'ucaUsername' => $data['username']]);
                    $user->parentProfile->update([
                        'pName' => $data['name'],
                        'pPhoneNumber' => $data['phone'],
                        'pAddress' => $data['address'] ?? null,
                    ]);
                });
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Your profile could not be saved. Please try again or go back to the profile menu.');
        }

        return back()->with('success', 'Your profile has been updated.');
    }

    /** updatePassword() – Account Security */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], ['password.confirmed' => 'The two new passwords do not match.']);

        $user = Auth::user();
        if (! Hash::check($request->input('current_password'), $user->ucaPassword)) {
            return back()->withErrors(['current_password' => 'Your current password is not correct.']);
        }

        $user->ucaPassword = Hash::make($request->input('password'));
        $user->remember_token = Str::random(60);
        $user->save();

        return back()->with('success', 'Your password has been changed.');
    }
}
