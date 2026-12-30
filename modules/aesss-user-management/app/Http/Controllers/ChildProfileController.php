<?php

namespace App\Http\Controllers;

use App\Models\ChildProfile;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * P001 – Parent manages own child profiles ("My Children", Figure 6.5).
 * A parent can only see and change their OWN children.
 */
class ChildProfileController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->parent()->children()->orderBy('cName');

        if ($request->filled('search')) {
            $query->where('cName', 'like', '%' . $request->input('search') . '%');
        }

        return view('children.index', ['children' => $query->get()]);
    }

    public function create()
    {
        return view('children.form', ['child' => new ChildProfile(), 'action' => route('children.store'), 'method' => 'POST']);
    }

    /** addChildProfile() */
    public function store(Request $request)
    {
        $data = self::validateChild($request);

        $this->parent()->children()->create([
            'cName' => $data['name'],
            'cDateOfBirth' => $data['dob'],
            'cGender' => $data['gender'],
            'cProfilePicture' => $request->hasFile('photo') ? self::storePhoto($request->file('photo')) : null,
        ]);

        return redirect()->route('children.index')->with('success', 'Child profile added.');
    }

    /** viewProfile() */
    public function show($child)
    {
        $child = $this->ownChild($child);

        return view('children.show', [
            'child' => $child,
            'backRoute' => route('children.index'),
        ]);
    }

    public function edit($child)
    {
        $child = $this->ownChild($child);

        return view('children.form', ['child' => $child, 'action' => route('children.update', $child->cID), 'method' => 'PUT']);
    }

    /** updateProfile() */
    public function update(Request $request, $child)
    {
        $child = $this->ownChild($child);
        $data = self::validateChild($request);

        $child->cName = $data['name'];
        $child->cDateOfBirth = $data['dob'];
        $child->cGender = $data['gender'];
        if ($request->hasFile('photo')) {
            $child->cProfilePicture = self::storePhoto($request->file('photo'));
        }
        $child->save();

        return redirect()->route('children.index')->with('success', 'Child profile updated.');
    }

    /** deleteProfile() */
    public function destroy($child)
    {
        $child = $this->ownChild($child);
        $name = $child->cName;
        $child->delete();

        return redirect()->route('children.index')->with('success', $name . "'s profile was deleted.");
    }

    /* ---------- helpers (also used by the staff pages) ---------- */

    public static function validateChild(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:100',
            'dob' => 'required|date|before:today|after:' . Carbon::now()->subYears(10)->toDateString(),
            'gender' => 'required|in:Male,Female',
            'photo' => 'nullable|image|max:2048',
        ], [
            'dob.required' => 'Please enter the date of birth.',
            'dob.before' => 'The date of birth must be in the past.',
            'dob.after' => 'Please check the date of birth.',
            'photo.image' => 'The profile picture must be an image (jpg, png, gif or webp).',
            'photo.max' => 'The profile picture must be smaller than 2 MB.',
        ]);
    }

    /** Saves the picture in public/uploads/children and returns the path for the database. */
    public static function storePhoto(UploadedFile $file): string
    {
        $folder = public_path('uploads/children');
        if (! is_dir($folder)) {
            mkdir($folder, 0775, true);
        }
        $name = Str::random(20) . '.' . $file->extension();
        $file->move($folder, $name);

        return 'uploads/children/' . $name;
    }

    private function parent()
    {
        return Auth::user()->parentProfile;
    }

    /** Stops a parent from opening another parent's child (access denied). */
    private function ownChild($id): ChildProfile
    {
        $child = ChildProfile::find($id);
        if (! $child) {
            abort(404, 'Profile not found.');
        }
        if ((int) $child->pID !== (int) $this->parent()->pID) {
            abort(403, 'You can only view your own child profiles.');
        }

        return $child;
    }
}
