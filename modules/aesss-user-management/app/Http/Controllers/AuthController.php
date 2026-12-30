<?php

namespace App\Http\Controllers;

use App\Models\ChildProfile;
use App\Models\Notification;
use App\Models\NotificationPreference;
use App\Models\ParentProfile;
use App\Models\StaffProfile;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * P001 User Management – UC001 Register Account, UC003 Login (US001, US002).
 */
class AuthController extends Controller
{
    /* ===================== UC001 Register Account ===================== */

    public function showRegister()
    {
        return view('auth.register');
    }

    /** register() – creates the UserAccount and its profile(s). */
    public function register(Request $request)
    {
        $request->validate(['account_type' => 'required|in:child,staff']);
        $type = $request->input('account_type');

        $messages = [
            'email.unique' => 'An account with this email already exists. Please log in instead.',
            'guardian_email.unique' => 'An account with this email already exists. Please log in instead.',
            'username.unique' => 'This username is already taken. Please choose another one.',
            'password.confirmed' => 'The two passwords do not match.',
            'agree.accepted' => 'Please agree to the Terms of Service and Privacy Policy.',
        ];
        $passwordRule = ['required', 'confirmed', Password::min(8)->letters()->numbers()];

        if ($type === 'staff') {
            $data = $request->validate([
                'full_name' => 'required|string|max:100',
                'email' => 'required|email|max:150|unique:user_account,ucaEmail',
                'phone' => ['required', 'regex:/^[0-9+\-\s]{9,15}$/'],
                'organization' => 'required|string|max:150',
                'invitation_code' => 'required|string',
                'password' => $passwordRule,
            ], $messages + ['phone.regex' => 'Please enter a valid phone number, for example 012-345 6789.']);

            // Only people with the NGO's invitation code can create a staff account.
            $code = config('aesss.staff_invitation_code');
            if (! is_string($code) || $code === '' || ! hash_equals($code, $data['invitation_code'])) {
                return back()->withInput()->withErrors(['invitation_code' => 'The invitation code is not correct. Please ask your NGO administrator.']);
            }
        } else {
            $data = $request->validate([
                'guardian_name' => 'required|string|max:100',
                'guardian_email' => 'required|email|max:150|unique:user_account,ucaEmail',
                'guardian_phone' => ['required', 'regex:/^[0-9+\-\s]{9,15}$/'],
                'guardian_address' => 'nullable|string|max:255',
                'child_name' => 'required|string|max:100',
                'child_dob' => 'required|date|before:today|after:' . Carbon::now()->subYears(10)->toDateString(),
                'child_gender' => 'required|in:Male,Female',
                'child_photo' => 'nullable|image|max:2048',
                'username' => 'required|alpha_dash|min:4|max:50|unique:user_account,ucaUsername',
                'password' => $passwordRule,
                'agree' => 'accepted',
            ], $messages + [
                'guardian_phone.regex' => 'Please enter a valid phone number, for example 012-345 6789.',
                'child_dob.before' => 'The date of birth must be in the past.',
                'child_dob.after' => 'Please check the date of birth.',
            ]);
        }

        try {
            DB::transaction(function () use ($type, $data, $request) {
                // 1. Create the UserAccount with a hashed password
                $account = User::create([
                    'ucaUsername' => $type === 'staff' ? null : $data['username'],
                    'ucaEmail' => $type === 'staff' ? $data['email'] : $data['guardian_email'],
                    'ucaPassword' => Hash::make($data['password']),
                    'ucaStatus' => 'Active',
                    'ucaCreatedAt' => Carbon::now(),
                ]);

                if ($type === 'staff') {
                    // 2a. Staff profile
                    StaffProfile::create([
                        'uacID' => $account->uacID,
                        'sName' => $data['full_name'],
                        'sPhoneNumber' => $data['phone'],
                        'sOrganization' => $data['organization'],
                    ]);
                } else {
                    // 2b. Parent profile + the first child profile
                    $parent = ParentProfile::create([
                        'uacID' => $account->uacID,
                        'pName' => $data['guardian_name'],
                        'pPhoneNumber' => $data['guardian_phone'],
                        'pAddress' => $data['guardian_address'] ?? null,
                    ]);
                    ChildProfile::create([
                        'pID' => $parent->pID,
                        'cName' => $data['child_name'],
                        'cDateOfBirth' => $data['child_dob'],
                        'cGender' => $data['child_gender'],
                        'cProfilePicture' => $request->hasFile('child_photo')
                            ? ChildProfileController::storePhoto($request->file('child_photo'))
                            : null,
                    ]);
                }

                NotificationPreference::ensureDefaults($account->uacID);
                Notification::createNotification($account->uacID, 'system', 'Welcome to AESSS! Your account was created successfully.');
            });
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Registration failed because of a server problem. Please try again.');
        }

        return redirect()->route('login')
            ->with('success', 'Your account has been created. You can log in now.')
            ->with('login_role', $type === 'staff' ? 'staff' : 'parent');
    }

    /* ===================== UC003 Login / Logout ===================== */

    public function showLogin()
    {
        return view('auth.login');
    }

    /** login() – email (staff) or username (child/parent) + password + selected role. */
    public function login(Request $request)
    {
        $request->validate([
            'role' => 'required|in:parent,staff',
            'login' => 'required|string',
            'password' => 'required|string',
        ], [
            'login.required' => $request->input('role') === 'staff'
                ? 'Please enter your email address.' : 'Please enter your username.',
        ]);

        $role = $request->input('role');
        $login = trim($request->input('login'));

        $user = $role === 'staff'
            ? User::where('ucaEmail', $login)->first()
            : User::where('ucaUsername', $login)->first();

        // One general message, so we never tell which part was wrong.
        $failed = function () use ($request) {
            return back()->withInput($request->only('login', 'role', 'remember'))
                ->withErrors(['login' => 'The login details are not correct. Please try again.']);
        };

        if (! $user || ! Hash::check($request->input('password'), $user->ucaPassword)) {
            return $failed();
        }
        if (! $user->isActive()) {
            return back()->withInput($request->only('login', 'role'))
                ->withErrors(['login' => 'This account is inactive. Please contact the NGO staff.']);
        }
        if (! $user->validateSelectedRole($role)) {
            return $failed();
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        session(['role' => $role]);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have logged out.');
    }
}
