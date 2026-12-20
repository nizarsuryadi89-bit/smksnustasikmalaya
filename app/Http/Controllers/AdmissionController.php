<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdmissionRequest;
use App\Models\Admission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdmissionController extends Controller
{
    /**
     * Show the public SPMB / new student registration page and form.
     */
    public function index(): View
    {
        return view('spmb.index', [
            'majors' => Admission::MAJORS,
            'academicYear' => Admission::DEFAULT_ACADEMIC_YEAR,
            'officialWhatsappUrl' => 'https://wa.me/'.Admission::OFFICIAL_WHATSAPP_NUMBER,
            'officialWhatsappLabel' => '+62 822-1445-0808',
        ]);
    }

    /**
     * Store a new public SPMB registration and redirect to printable receipt.
     */
    public function store(StoreAdmissionRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $admission = Admission::query()->create([
            'registration_number' => Admission::generateRegistrationNumber(),
            'academic_year' => Admission::DEFAULT_ACADEMIC_YEAR,
            'major' => $validated['major'],
            'full_name' => trim($validated['full_name']),
            'nisn' => filled($validated['nisn'] ?? null) ? trim((string) $validated['nisn']) : null,
            'gender' => $validated['gender'],
            'birth_place' => trim($validated['birth_place']),
            'birth_date' => $validated['birth_date'],
            'origin_school' => trim($validated['origin_school']),
            'parent_name' => trim($validated['parent_name']),
            'phone' => trim($validated['phone']),
            'address' => trim($validated['address']),
            'notes' => filled($validated['notes'] ?? null) ? trim((string) $validated['notes']) : null,
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('spmb.success')
            ->with('admission_id', $admission->id);
    }

    /**
     * Display the printable receipt right after registration submission.
     */
    public function success(Request $request): View|RedirectResponse
    {
        $admissionId = $request->session()->get('admission_id');
        if (! $admissionId) {
            return redirect()->route('spmb.index');
        }

        $admission = Admission::query()->find($admissionId);
        if (! $admission) {
            return redirect()->route('spmb.index');
        }

        $request->session()->keep(['admission_id']);

        return view('spmb.success', [
            'admission' => $admission,
        ]);
    }

    /**
     * Show the public registration status lookup form.
     */
    public function checkForm(): View
    {
        return view('spmb.check', [
            'admission' => null,
            'searched' => false,
            'registrationNumber' => '',
            'birthDate' => '',
        ]);
    }

    /**
     * Look up a registration status using registration number AND birth date.
     */
    public function checkStatus(Request $request): View
    {
        $validated = $request->validate([
            'registration_number' => ['required', 'string', 'max:32'],
            'birth_date' => ['required', 'date'],
        ], [
            'registration_number.required' => 'Nomor pendaftaran wajib diisi.',
            'birth_date.required' => 'Tanggal lahir wajib diisi.',
        ]);

        $number = strtoupper(trim($validated['registration_number']));

        $admission = Admission::query()
            ->where('registration_number', $number)
            ->whereDate('birth_date', $validated['birth_date'])
            ->first();

        return view('spmb.check', [
            'admission' => $admission,
            'searched' => true,
            'registrationNumber' => $number,
            'birthDate' => $validated['birth_date'],
        ]);
    }
}
