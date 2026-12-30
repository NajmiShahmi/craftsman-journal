<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\StaffProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/*
 Gives an existing account the Admin role by creating a STAFF profile for it.
 */
class StaffRoleController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['parentProfile', 'staffProfile'])->orderBy('uacID');

        if ($request->filled('search')) {
            $s = '%' . $request->input('search') . '%';
            $query->where(function ($q) use ($s) {
                $q->where('ucaEmail', 'like', $s)->orWhere('ucaUsername', 'like', $s)
                  ->orWhereHas('parentProfile', function ($p) use ($s) { $p->where('pName', 'like', $s); })
                  ->orWhereHas('staffProfile', function ($p) use ($s) { $p->where('sName', 'like', $s); });
            });
        }

        return view('staff.roles.index', ['accounts' => $query->paginate(15)->withQueryString()]);
    }

    public function assignAdminRole(Request $request, $user)
    {
        $assigned = DB::transaction(function () use ($request, $user) {
            $account = User::whereKey($user)->lockForUpdate()->firstOrFail();
            abort_if($account->is($request->user()), 403);
            if (! $account->isActive() || $account->staffProfile()->exists()) {
                return false;
            }
            $parent = $account->parentProfile;
            if (! $parent) {
                return false;
            }
            StaffProfile::create([
                'uacID' => $account->uacID,
                'sName' => $parent->pName,
                'sPhoneNumber' => $parent->pPhoneNumber,
            ]);
            Notification::createNotification($account->uacID, 'system', 'You have been given Admin / NGO Staff access. Sign in with your email to use it.');
            return true;
        });
        if (! $assigned) {
            return back()->with('error', 'Only active parent accounts without Staff access can be assigned.');
        }

        return back()->with('success', 'Admin role assigned.');
    }

    public function confirmRemoval($user)
    {
        $account = User::with(['parentProfile', 'staffProfile'])->findOrFail($user);
        abort_unless($account->staffProfile, 404);
        return view('staff.roles.confirm-removal', compact('account'));
    }

    public function removeAdminRole(Request $request, $user)
    {
        $result = DB::transaction(function () use ($user) {
            // Lock active staff accounts together so concurrent removals cannot remove the last one.
            $activeStaff = User::where('ucaStatus', 'Active')->whereHas('staffProfile')
                ->orderBy('uacID')->lockForUpdate()->get();
            $account = User::whereKey($user)->lockForUpdate()->firstOrFail();
            if (! $account->staffProfile()->exists()) {
                return 'missing';
            }
            if ($account->isActive() && $activeStaff->count() <= 1) {
                return 'last';
            }
            $account->staffProfile()->delete();
            return 'removed';
        });
        if ($result !== 'removed') {
            return to_route('staff.roles.index')->with('error', $result === 'last'
                ? 'The last active Staff account cannot be removed.' : 'This account has no Staff access.');
        }
        if ((int) $request->user()->uacID === (int) $user) {
            if ($request->user()->parentProfile()->exists()) {
                $request->session()->put('role', 'parent');
                return to_route('dashboard')->with('success', 'Staff access removed.');
            }
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return to_route('login')->with('success', 'Staff access removed.');
        }
        return to_route('staff.roles.index')->with('success', 'Staff access removed.');
    }
}
