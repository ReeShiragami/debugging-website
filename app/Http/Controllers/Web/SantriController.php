<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Santri;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SantriController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = Santri::forUser($user);

        if ($request->filled('search')) {
            $term = trim($request->string('search'));
            $query->where(function ($q) use ($term) {
                $q->where('nama', 'like', "%{$term}%")
                    ->orWhere('kode_kartu', 'like', "%{$term}%")
                    ->orWhere('kamar', 'like', "%{$term}%")
                    ->orWhere('desa', 'like', "%{$term}%");
            });
        }

        if ($request->filled('jenjang')) {
            $query->where('jenjang', $request->string('jenjang'));
        }

        $statusFilter = $request->query('status', 'Aktif');
        if (in_array($statusFilter, ['Aktif', 'Alumni'], true)) {
            $query->where('status', $statusFilter);
        }

        $santriList = $query->orderBy('nama')->paginate(15)->withQueryString();

        return view('santri.index', compact('user', 'santriList', 'statusFilter'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'gender' => ['required', 'in:putra,putri'],
            'jenjang' => ['required', 'in:Ibtidaiyah,Tsanawiyah,Aliyah,Tahfidz'],
            'kelas_diniyah' => ['required', 'string', 'max:20'],
            'is_tahfidz' => ['nullable', 'boolean'],
            'kamar' => ['required', 'string', 'max:20'],
            'tanggal_lahir' => ['required', 'date'],
            'desa' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'nama_wali' => ['required', 'string', 'max:120'],
            'telepon_wali' => ['required', 'string', 'max:30'],
            'kategori' => ['required', 'in:Reguler,Khodam'],
            'tahun_masuk' => ['required', 'string', 'max:10'],
        ]);

        // Paksa gender sesuai isolasi pengurus
        if (in_array($user->gender_scope, ['putra', 'putri'], true)) {
            $data['gender'] = $user->gender_scope;
        }

        $nextId = (int) Santri::max('id') + 1;
        $data['kode_kartu'] = Santri::generateKodeKartu($nextId, $data['gender']);
        $data['is_tahfidz'] = $request->boolean('is_tahfidz');
        $data['status'] = 'Aktif';

        $santri = Santri::create($data);
        $santri->update(['kode_kartu' => Santri::generateKodeKartu($santri->id, $santri->gender)]);

        return back()->with('toast', [
            'type' => 'success',
            'message' => "Santri {$santri->nama} berhasil ditambahkan ({$santri->kode_kartu}).",
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $user = $request->user();
        $santri = Santri::forUser($user)->findOrFail($id);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'jenjang' => ['required', 'in:Ibtidaiyah,Tsanawiyah,Aliyah,Tahfidz'],
            'kelas_diniyah' => ['required', 'string', 'max:20'],
            'is_tahfidz' => ['nullable', 'boolean'],
            'kamar' => ['required', 'string', 'max:20'],
            'tanggal_lahir' => ['required', 'date'],
            'desa' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'nama_wali' => ['required', 'string', 'max:120'],
            'telepon_wali' => ['required', 'string', 'max:30'],
            'kategori' => ['required', 'in:Reguler,Khodam'],
        ]);

        $data['is_tahfidz'] = $request->boolean('is_tahfidz');
        $santri->update($data);

        return back()->with('toast', [
            'type' => 'success',
            'message' => "Data {$santri->nama} berhasil diperbarui.",
        ]);
    }

    public function toggleAlumni(Request $request, int $id): RedirectResponse
    {
        $santri = Santri::forUser($request->user())->findOrFail($id);
        $nextStatus = $santri->status === 'Aktif' ? 'Alumni' : 'Aktif';
        $santri->update(['status' => $nextStatus]);

        return back()->with('toast', [
            'type' => 'info',
            'message' => "{$santri->nama} dipindahkan ke status {$nextStatus}.",
        ]);
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $santri = Santri::forUser($request->user())->findOrFail($id);
        $nama = $santri->nama;
        $santri->delete();

        return back()->with('toast', [
            'type' => 'success',
            'message' => "Data santri {$nama} berhasil dihapus.",
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $santriList = Santri::forUser($request->user())->orderBy('nama')->get();
        $filename = 'data-santri-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($santriList) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Kode Kartu', 'Nama', 'Gender', 'Jenjang', 'Kelas Diniyah', 'Kamar', 'Desa', 'Kecamatan', 'Wali', 'Telepon', 'Status']);
            foreach ($santriList as $s) {
                fputcsv($handle, [
                    $s->id,
                    $s->kode_kartu,
                    $s->nama,
                    $s->gender,
                    $s->jenjang,
                    $s->kelas_diniyah,
                    $s->kamar,
                    $s->desa,
                    $s->kecamatan,
                    $s->nama_wali,
                    $s->telepon_wali,
                    $s->status,
                ]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
