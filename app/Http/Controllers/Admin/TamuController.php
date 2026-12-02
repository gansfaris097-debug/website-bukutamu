<?php

namespace App\Http\Controllers\Admin;

use App\Exports\TamuExport;
use App\Http\Controllers\Controller;
use App\Models\Tamu;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Excel as ExcelType;
use Maatwebsite\Excel\Facades\Excel;

class TamuController extends Controller
{
    private function filter(Request $r): array
    {
        return $r->only(['q', 'dari', 'sampai', 'status']);
    }

    public function index(Request $request)
    {
        $tamu = Tamu::filter($this->filter($request))
            ->orderByDesc('check_in_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.tamu.index', compact('tamu'));
    }

    public function show(Tamu $tamu)
    {
        return view('admin.tamu.show', [
            'tamu' => $tamu,
            'tujuan' => array_keys(config('buku_tamu.tujuan')),
        ]);
    }

    public function update(Request $request, Tamu $tamu)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'telepon' => ['required', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
            'email' => ['nullable', 'email:rfc', 'max:100'],
            'instansi' => ['required', 'string', 'max:150'],
            'tujuan' => ['required', Rule::in(array_keys(config('buku_tamu.tujuan')))],
            'keperluan' => ['required', 'string', 'max:500'],
            'status' => ['required', Rule::in(['di_tempat', 'pulang'])],
        ], ['telepon.regex' => 'Nomor HP tidak valid. Contoh: 081234567890.']);

        $status = $data['status'];
        unset($data['status']);

        if ($status === 'pulang' && ! $tamu->check_out_at) {
            $data['check_out_at'] = now();
        } elseif ($status === 'di_tempat') {
            $data['check_out_at'] = null;
        }

        $tamu->update($data);

        return back()->with('ok', 'Data tamu diperbarui.');
    }

    public function checkout(Tamu $tamu)
    {
        if (! $tamu->check_out_at) {
            $tamu->update(['check_out_at' => now()]);
        }

        return back()->with('ok', "{$tamu->nama} tercatat sudah pulang.");
    }

    public function destroy(Tamu $tamu)
    {
        foreach ([$tamu->foto_path, $tamu->tanda_tangan_path] as $p) {
            if ($p) {
                \Storage::disk('public')->delete($p);
            }
        }
        $tamu->delete();

        return redirect()->route('admin.tamu.index')->with('ok', 'Data tamu dihapus.');
    }

    public function badge(Tamu $tamu)
    {
        return view('admin.tamu.badge', compact('tamu'));
    }

    public function export(Request $request, string $format)
    {
        abort_unless(in_array($format, ['xlsx', 'csv', 'pdf']), 404);
        $filter = $this->filter($request);
        $nama = 'buku-tamu-' . now()->format('Ymd-His');

        if ($format === 'pdf') {
            $rows = Tamu::filter($filter)->orderByDesc('check_in_at')->get();

            return Pdf::loadView('admin.tamu.pdf', compact('rows'))
                ->setPaper('a4', 'landscape')
                ->download("$nama.pdf");
        }

        return Excel::download(
            new TamuExport($filter),
            "$nama.$format",
            $format === 'csv' ? ExcelType::CSV : ExcelType::XLSX
        );
    }
}
