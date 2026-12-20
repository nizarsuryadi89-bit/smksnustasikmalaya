<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateAdmissionStatusRequest;
use App\Models\Admission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdmissionController extends Controller
{
    /**
     * Display the admin SPMB applicants list with summary metrics and filters.
     */
    public function index(Request $request): View
    {
        $status = trim((string) $request->query('status', ''));
        $major = trim((string) $request->query('major', ''));
        $search = trim((string) $request->query('q', ''));

        $query = $this->filteredQuery($status, $major, $search);

        $summary = [
            'total' => Admission::query()->count(),
            'menunggu' => Admission::query()->where('status', 'menunggu')->count(),
            'diverifikasi' => Admission::query()->where('status', 'diverifikasi')->count(),
            'diterima' => Admission::query()->where('status', 'diterima')->count(),
            'pplg' => Admission::query()->where('major', 'pplg')->count(),
            'tbsm' => Admission::query()->where('major', 'tbsm')->count(),
        ];

        return view('admin.admissions.index', [
            'admissions' => $query->paginate(15)->withQueryString(),
            'summary' => $summary,
            'statuses' => Admission::STATUSES,
            'majors' => Admission::MAJORS,
            'status' => $status,
            'major' => $major,
            'search' => $search,
        ]);
    }

    /**
     * Show full applicant details and verification status form.
     */
    public function show(Admission $admission): View
    {
        return view('admin.admissions.show', [
            'admission' => $admission,
            'statuses' => Admission::STATUSES,
        ]);
    }

    /**
     * Update an applicant's verification/acceptance status and admin notes.
     */
    public function updateStatus(UpdateAdmissionStatusRequest $request, Admission $admission): RedirectResponse
    {
        $validated = $request->validated();

        $admission->update([
            'status' => $validated['status'],
            'admin_notes' => filled($validated['admin_notes'] ?? null) ? trim((string) $validated['admin_notes']) : null,
        ]);

        return redirect()
            ->route('admin.admissions.show', $admission)
            ->with('status', 'Status pendaftaran berhasil diperbarui.');
    }

    /**
     * Export filtered applicants to a formula-safe UTF-8 CSV file.
     */
    public function export(Request $request): StreamedResponse
    {
        $status = trim((string) $request->query('status', ''));
        $major = trim((string) $request->query('major', ''));
        $search = trim((string) $request->query('q', ''));

        $rows = $this->filteredQuery($status, $major, $search)->get();
        $filename = 'pendaftar-spmb-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rows): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No. Pendaftaran',
                'Tahun Ajaran',
                'Nama Lengkap',
                'NISN',
                'L/P',
                'Tempat Lahir',
                'Tanggal Lahir',
                'Asal Sekolah',
                'Program Keahlian',
                'Nama Orang Tua',
                'No. HP/WA',
                'Alamat',
                'Status',
                'Catatan Admin',
                'Tanggal Daftar',
            ]);

            foreach ($rows as $row) {
                fputcsv($handle, array_map($this->sanitizeCsvCell(...), [
                    $row->registration_number,
                    $row->academic_year,
                    $row->full_name,
                    $row->nisn ?? '',
                    $row->gender,
                    $row->birth_place,
                    $row->birth_date->format('Y-m-d'),
                    $row->origin_school,
                    $row->majorLabel(),
                    $row->parent_name,
                    $row->phone,
                    $row->address,
                    $row->statusLabel(),
                    $row->admin_notes ?? '',
                    $row->created_at?->format('Y-m-d H:i') ?? '',
                ]));
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Delete an applicant record.
     */
    public function destroy(Admission $admission): RedirectResponse
    {
        $admission->delete();

        return redirect()
            ->route('admin.admissions.index')
            ->with('status', 'Data pendaftar berhasil dihapus.');
    }

    /**
     * Build the filtered applicant query shared by index and export actions.
     */
    private function filteredQuery(string $status, string $major, string $search)
    {
        $query = Admission::query()->orderByDesc('created_at')->orderByDesc('id');

        if ($status !== '' && array_key_exists($status, Admission::STATUSES)) {
            $query->where('status', $status);
        }

        if ($major !== '' && array_key_exists($major, Admission::MAJORS)) {
            $query->where('major', $major);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('registration_number', 'like', "%{$search}%")
                    ->orWhere('full_name', 'like', "%{$search}%")
                    ->orWhere('origin_school', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    /**
     * Prefix spreadsheet formula characters to mitigate CSV injection.
     */
    private function sanitizeCsvCell(string $value): string
    {
        $trimmed = ltrim($value);
        if ($trimmed !== '' && in_array($trimmed[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }
}
