<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\NotificationPreference;
use App\Models\ParentProfile;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * P001 – Staff manages parent profiles (Figure 6.6).
 * SDD: viewParentProfiles(), manageParentProfile()
 */
class StaffParentController extends Controller
{
    public function index(Request $request)
    {
        $query = ParentProfile::with('account')->withCount('children')->orderBy('pName');

        if ($request->filled('search')) {
            $s = '%' . $request->input('search') . '%';
            $query->where(function ($q) use ($s) {
                $q->where('pName', 'like', $s)->orWhere('pPhoneNumber', 'like', $s)
                  ->orWhereHas('account', function ($a) use ($s) {
                      $a->where('ucaEmail', 'like', $s)->orWhere('ucaUsername', 'like', $s);
                  });
            });
        }

        return view('staff.parents.index', ['parents' => $query->get()]);
    }

    public function create()
    {
        return view('staff.parents.form', ['parent' => new ParentProfile(), 'account' => new User()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:user_account,ucaEmail',
            'username' => 'required|alpha_dash|min:4|max:50|unique:user_account,ucaUsername',
            'phone' => ['required', 'regex:/^[0-9+\-\s]{9,15}$/'],
            'address' => 'nullable|string|max:255',
            'password' => ['required', Password::min(8)->letters()->numbers()],
        ], [
            'email.unique' => 'An account with this email already exists.',
            'username.unique' => 'This username is already taken.',
            'phone.regex' => 'Please enter a valid phone number.',
        ]);

        DB::transaction(function () use ($data) {
            $account = User::create([
                'ucaUsername' => $data['username'],
                'ucaEmail' => $data['email'],
                'ucaPassword' => Hash::make($data['password']),
                'ucaStatus' => 'Active',
                'ucaCreatedAt' => Carbon::now(),
            ]);
            ParentProfile::create([
                'uacID' => $account->uacID,
                'pName' => $data['name'],
                'pPhoneNumber' => $data['phone'],
                'pAddress' => $data['address'] ?? null,
            ]);
            NotificationPreference::ensureDefaults($account->uacID);
            Notification::createNotification($account->uacID, 'system', 'Welcome to AESSS! Your account was created by the NGO staff.');
        });

        return redirect()->route('staff.parents.index')->with('success', 'Parent profile added.');
    }

    public function show($id)
    {
        $parent = $this->find($id);

        return view('staff.parents.show', [
            'parent' => $parent,
            'children' => $parent->children()->orderBy('cName')->get(),
        ]);
    }

    public function edit($id)
    {
        $parent = $this->find($id);

        return view('staff.parents.form', ['parent' => $parent, 'account' => $parent->account]);
    }

    public function update(Request $request, $id)
    {
        $parent = $this->find($id);
        $account = $parent->account;

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:150', Rule::unique('user_account', 'ucaEmail')->ignore($account->uacID, 'uacID')],
            'username' => ['required', 'alpha_dash', 'min:4', 'max:50', Rule::unique('user_account', 'ucaUsername')->ignore($account->uacID, 'uacID')],
            'phone' => ['required', 'regex:/^[0-9+\-\s]{9,15}$/'],
            'address' => 'nullable|string|max:255',
            'status' => 'required|in:Active,Inactive',
        ], ['phone.regex' => 'Please enter a valid phone number.']);

        $updated = DB::transaction(function () use ($account, $parent, $data) {
            if ($data['status'] === 'Inactive' && $account->staffProfile()->exists()) {
                $activeStaff = User::where('ucaStatus', 'Active')->whereHas('staffProfile')
                    ->orderBy('uacID')->lockForUpdate()->get();
                if ($account->isActive() && $activeStaff->count() <= 1) {
                    return false;
                }
            }
            $account->update(['ucaEmail' => $data['email'], 'ucaUsername' => $data['username'], 'ucaStatus' => $data['status']]);
            $parent->update(['pName' => $data['name'], 'pPhoneNumber' => $data['phone'], 'pAddress' => $data['address'] ?? null]);
            return true;
        });
        if (! $updated) {
            return back()->withInput()->with('error', 'The last active Staff account cannot be deactivated.');
        }

        return redirect()->route('staff.parents.index')->with('success', 'Parent profile updated.');
    }

    public function destroy($id)
    {
        $parent = $this->find($id);
        $account = $parent->account;
        $name = $parent->pName;

        // If this account is also a staff member, keep the account and remove only the parent profile.
        if ($account->staffProfile) {
            $parent->delete();
        } else {
            $account->delete();   // deletes parent, children and their records (cascade)
        }

        return redirect()->route('staff.parents.index')->with('success', $name . "'s profile was deleted.");
    }

    private function find($id): ParentProfile
    {
        $parent = ParentProfile::with('account')->find($id);
        if (! $parent) {
            abort(404, 'Profile not found.');
        }

        return $parent;
    }
}
