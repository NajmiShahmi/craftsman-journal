<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\ChildProfileController;
use App\Http\Controllers\Controller;
use App\Models\ChildProfile;
use App\Models\ParentProfile;
use Illuminate\Http\Request;

/**
 * P001 – Staff manages child profiles (Figure 6.7).
 * SDD: viewChildProfile(), manageChildProfile()
 */
class StaffChildController extends Controller
{
    public function index(Request $request)
    {
        $query = ChildProfile::with('parentProfile')->orderBy('cName');

        if ($request->filled('search')) {
            $s = '%' . $request->input('search') . '%';
            $query->where(function ($q) use ($s) {
                $q->where('cName', 'like', $s)->orWhereHas('parentProfile', function ($p) use ($s) {
                    $p->where('pName', 'like', $s);
                });
            });
        }

        return view('staff.children.index', ['children' => $query->get()]);
    }

    public function create(Request $request)
    {
        return view('staff.children.form', [
            'child' => new ChildProfile(['pID' => $request->input('parent')]),
            'parents' => ParentProfile::orderBy('pName')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate(['parent' => 'required|exists:parent,pID'], ['parent.required' => 'Please choose the parent.']);
        $data = ChildProfileController::validateChild($request);

        ChildProfile::create([
            'pID' => $request->input('parent'),
            'cName' => $data['name'],
            'cDateOfBirth' => $data['dob'],
            'cGender' => $data['gender'],
            'cProfilePicture' => $request->hasFile('photo') ? ChildProfileController::storePhoto($request->file('photo')) : null,
        ]);

        return redirect()->route('staff.children.index')->with('success', 'Child profile added.');
    }

    public function show($id)
    {
        $child = $this->find($id);

        return view('children.show', [
            'child' => $child,
            'backRoute' => route('staff.children.index'),
        ]);
    }

    public function edit($id)
    {
        return view('staff.children.form', [
            'child' => $this->find($id),
            'parents' => ParentProfile::orderBy('pName')->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $child = $this->find($id);
        $request->validate(['parent' => 'required|exists:parent,pID']);
        $data = ChildProfileController::validateChild($request);

        $child->pID = $request->input('parent');
        $child->cName = $data['name'];
        $child->cDateOfBirth = $data['dob'];
        $child->cGender = $data['gender'];
        if ($request->hasFile('photo')) {
            $child->cProfilePicture = ChildProfileController::storePhoto($request->file('photo'));
        }
        $child->save();

        return redirect()->route('staff.children.index')->with('success', 'Child profile updated.');
    }

    public function destroy($id)
    {
        $child = $this->find($id);
        $name = $child->cName;
        $child->delete();

        return redirect()->route('staff.children.index')->with('success', $name . "'s profile was deleted.");
    }

    private function find($id): ChildProfile
    {
        $child = ChildProfile::with('parentProfile')->find($id);
        if (! $child) {
            abort(404, 'Profile not found.');
        }

        return $child;
    }
}
