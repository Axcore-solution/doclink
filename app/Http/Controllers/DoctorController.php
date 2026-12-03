<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\User;
use Axcore\CoreSaas\Support\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class DoctorController extends Controller
{
    public function index(): View
    {
        return view('doctors.index', ['doctors' => Doctor::with('user')->orderByDesc('active')->orderBy('name')->get()]);
    }

    public function create(): View
    {
        abort_unless(auth()->user()->hasRole('owner'), 403);

        return view('doctors.form', ['doctor' => new Doctor(['slot_minutes' => 20, 'accepts_clinic' => true, 'working_hours' => self::defaultHours()]), 'canLinkSelf' => ! Doctor::where('user_id', auth()->id())->exists()]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->hasRole('owner'), 403);
        $data = $this->validated($request);
        $isSelf = $request->boolean('is_me') && ! Doctor::where('user_id', auth()->id())->exists();

        $request->validate(['email' => [$isSelf ? 'nullable' : 'required', 'email', 'max:160', 'unique:users,email']]);

        $password = null;
        if ($isSelf) {
            $user = auth()->user();
        } else {
            $password = Str::password(12, symbols: false);
            $user = User::create(['organization_id' => Tenant::id(), 'name' => $data['name'], 'email' => $request->input('email'), 'password' => $password]);
            $user->assignRole(Role::findOrCreate('doctor', 'web'));
            session()->flash('doctor_login', ['name' => $data['name'], 'email' => $user->email, 'password' => $password]);
        }

        $doctor = Doctor::create($data + ['organization_id' => Tenant::id(), 'user_id' => $user->id, 'slug' => Doctor::uniqueSlug($data['name'])]);
        $this->savePhoto($request, $doctor);

        return redirect()->route('doctors.index')->with('status', __('doctors.flash.added', ['name' => $data['name']]))
            ->with('status_detail', $password ? __('doctors.flash.login_details', ['email' => $user->email, 'password' => $password]) : __('doctors.flash.page_live'));
    }

    public function edit(Doctor $doctor): View
    {
        $this->authorizeEdit($doctor);

        return view('doctors.form', ['doctor' => $doctor, 'canLinkSelf' => false]);
    }

    public function update(Request $request, Doctor $doctor): RedirectResponse
    {
        $this->authorizeEdit($doctor);
        if (! auth()->user()->hasRole('owner')) {
            // a doctor maintains their own public profile; fees, timings, slot length and visibility stay with the clinic owner
            $data = $request->validate([
                'qualification' => ['nullable', 'string', 'max:200'],
                'specialty' => ['nullable', 'string', 'max:120'],
                'registration_no' => ['nullable', 'string', 'max:60'],
                'bio' => ['nullable', 'string', 'max:3000'],
                'phone' => ['nullable', 'string', 'max:40'],
                'languages' => ['nullable', 'string', 'max:160'],
                'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            ]);
            $doctor->update(collect($data)->except('photo')->all());
            $this->savePhoto($request, $doctor);

            return redirect()->route('doctors.edit', $doctor)->with('status', __('doctors.flash.saved'))->with('status_detail', __('doctors.flash.saved_detail'));
        }
        $data = $this->validated($request);
        $doctor->update($data);
        $this->savePhoto($request, $doctor);

        return redirect()->route('doctors.index')->with('status', __('doctors.flash.saved'))->with('status_detail', __('doctors.flash.saved_detail'));
    }

    public function destroy(Doctor $doctor): RedirectResponse
    {
        abort_unless(auth()->user()->hasRole('owner'), 403);
        $doctor->update(['active' => ! $doctor->active]);

        return back()->with('status', $doctor->active ? __('doctors.flash.reactivated') : __('doctors.flash.hidden'));
    }

    /** Owner: any doctor. Doctor login: only the profile linked to them. */
    private function authorizeEdit(Doctor $doctor): void
    {
        abort_unless(auth()->user()->hasRole('owner') || $doctor->user_id === auth()->id(), 403);
    }

    /** Owner gives an existing doctor profile its own login (email + generated password shown once). */
    public function createLogin(Request $request, Doctor $doctor): RedirectResponse
    {
        abort_unless(auth()->user()->hasRole('owner'), 403);
        abort_if($doctor->user_id, 422);
        $request->validate(['email' => ['required', 'email', 'max:160', 'unique:users,email']]);
        $password = Str::password(12, symbols: false);
        $user = User::create(['organization_id' => Tenant::id(), 'name' => $doctor->name, 'email' => $request->input('email'), 'password' => $password]);
        $user->assignRole(Role::findOrCreate('doctor', 'web'));
        $doctor->update(['user_id' => $user->id]);

        return redirect()->route('doctors.index')->with('status', __('doctors.login.created', ['name' => $doctor->name]))
            ->with('doctor_login', ['name' => $doctor->name, 'email' => $user->email, 'password' => $password]);
    }

    /** Owner sets a fresh temporary password for a doctor login. Never touches the owner's own account. */
    public function resetLogin(Doctor $doctor): RedirectResponse
    {
        abort_unless(auth()->user()->hasRole('owner'), 403);
        $user = $doctor->user_id ? User::where('organization_id', Tenant::id())->find($doctor->user_id) : null;
        abort_if(! $user || $user->hasRole('owner') || $user->id === auth()->id(), 422);
        $password = Str::password(12, symbols: false);
        $user->update(['password' => $password]);
        \Illuminate\Support\Facades\DB::table('sessions')->where('user_id', $user->id)->delete();

        return redirect()->route('doctors.index')->with('status', __('doctors.login.reset_done', ['name' => $doctor->name]))
            ->with('doctor_login', ['name' => $doctor->name, 'email' => $user->email, 'password' => $password]);
    }

    public static function defaultHours(): array
    {
        $h = [];
        foreach (['mon', 'tue', 'wed', 'thu', 'fri'] as $d) {
            $h[$d] = [['09:00', '13:00'], ['15:00', '18:00']];
        }

        return $h;
    }

    private function validated(Request $request): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'qualification' => ['nullable', 'string', 'max:200'],
            'specialty' => ['nullable', 'string', 'max:120'],
            'registration_no' => ['nullable', 'string', 'max:60'],
            'bio' => ['nullable', 'string', 'max:3000'],
            'phone' => ['nullable', 'string', 'max:40'],
            'languages' => ['nullable', 'string', 'max:160'],
            'fee' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'online_fee' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'slot_minutes' => ['required', 'integer', 'between:5,120'],
            'hours' => ['nullable', 'array'],
            'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
        foreach (array_keys(Doctor::DAYS) as $d) {
            $rules["hours.$d.*.0"] = ['nullable', 'date_format:H:i'];
            $rules["hours.$d.*.1"] = ['nullable', 'date_format:H:i', "after:hours.$d.*.0"];
        }
        $data = $request->validate($rules);

        $hours = [];
        foreach (array_keys(Doctor::DAYS) as $d) {
            $hours[$d] = array_values(array_filter($data['hours'][$d] ?? [], fn ($w) => ! empty($w[0]) && ! empty($w[1])));
        }

        return [
            'name' => $data['name'], 'qualification' => $data['qualification'] ?? null, 'specialty' => $data['specialty'] ?? null,
            'registration_no' => $data['registration_no'] ?? null, 'bio' => $data['bio'] ?? null, 'phone' => $data['phone'] ?? null,
            'languages' => $data['languages'] ?? null, 'fee_cents' => (int) round(($data['fee'] ?? 0) * 100), 'online_fee_cents' => (int) round(($data['online_fee'] ?? 0) * 100),
            'slot_minutes' => $data['slot_minutes'], 'accepts_clinic' => $request->boolean('accepts_clinic'), 'accepts_online' => $request->boolean('accepts_online'),
            'public' => $request->boolean('public'), 'working_hours' => $hours,
        ];
    }

    /** Re-encodes the upload as a square-ish JPEG (max 700px): strips metadata and keeps pages light. */
    private function savePhoto(Request $request, Doctor $doctor): void
    {
        if (! $request->hasFile('photo')) {
            return;
        }
        /** @var UploadedFile $file */
        $file = $request->file('photo');
        $src = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        if (! $src) {
            return;
        }
        [$w, $h] = [imagesx($src), imagesy($src)];
        $side = min($w, $h);
        $dst = imagecreatetruecolor(700, 700);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $src, 0, 0, (int) (($w - $side) / 2), (int) (($h - $side) / 4), 700, 700, $side, $side);
        ob_start();
        imagejpeg($dst, null, 86);
        $jpg = (string) ob_get_clean();
        imagedestroy($src);
        imagedestroy($dst);

        $path = 'doctors/'.$doctor->organization_id.'-'.$doctor->id.'-'.Str::lower(Str::random(10)).'.jpg';
        Storage::disk('public')->put($path, $jpg);
        if ($doctor->photo_path) {
            Storage::disk('public')->delete($doctor->photo_path);
        }
        $doctor->update(['photo_path' => $path]);
    }
}
