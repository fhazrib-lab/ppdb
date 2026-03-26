<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use Illuminate\Http\Request;

class ApplicantController extends Controller
{
    // READ (Tampil Data di Admin)
    public function index()
    {
        $applicants = Applicant::latest()->get();
        return view('ppdb.admin', compact('applicants'));
    }

    // EXPORT DATA PENDAFTAR (Ke format CSV/Excel)
    public function export()
    {
        $fileName = 'Data_Pendaftar_PPDB_' . date('d-m-Y') . '.csv';
        $applicants = Applicant::latest()->get();

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = ['No', 'Nama Lengkap', 'NISN', 'Asal Sekolah', 'Jenis Kelamin', 'Nomor HP', 'Alamat', 'Waktu Daftar'];

        $callback = function() use($applicants, $columns) {
            $file = fopen('php://output', 'w');
            
            // Tambahkan BOM agar karakter spesial terbaca rapi di Excel
            fputs($file, "\xEF\xBB\xBF");
            
            // Gunakan separator titik koma (;) agar Excel di region Indonesia otomatis memisah setiap kolomnya
            fputcsv($file, $columns, ';');
            
            $no = 1;
            foreach ($applicants as $applicant) {
                fputcsv($file, [
                    $no++,
                    $applicant->nama_lengkap, $applicant->nisn, $applicant->asal_sekolah,
                    $applicant->jenis_kelamin, $applicant->nomor_hp, $applicant->alamat,
                    $applicant->created_at->format('Y-m-d H:i:s')
                ], ';');
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // CREATE (Tampil Form Daftar)
    public function create()
    {
        return view('ppdb.register');
    }

    // CREATE (Simpan Data Baru ke Database)
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nisn' => 'required|numeric|unique:applicants',
            'asal_sekolah' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'nomor_hp' => 'required|string|max:20',
            'alamat' => 'nullable|string'
        ]);

        Applicant::create($request->all());

        return redirect()->route('ppdb.success');
    }

    // UPDATE (Tampil Form Edit)
    public function edit(Applicant $applicant)
    {
        return view('ppdb.edit', compact('applicant'));
    }

    // UPDATE (Simpan Perubahan ke Database)
    public function update(Request $request, Applicant $applicant)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nisn' => 'required|numeric|unique:applicants,nisn,'.$applicant->id,
            'asal_sekolah' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'nomor_hp' => 'required|string|max:20',
            'alamat' => 'nullable|string'
        ]);

        $applicant->update($request->all());

        return redirect()->route('ppdb.admin')->with('success', 'Data pendaftar berhasil diperbarui!');
    }

    // DELETE (Hapus Data)
    public function destroy(Applicant $applicant)
    {
        $applicant->delete();
        return redirect()->route('ppdb.admin')->with('success', 'Data pendaftar berhasil dihapus!');
    }
}
