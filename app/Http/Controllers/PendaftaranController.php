<?php

namespace App\Http\Controllers;

use App\Models\Sekolah;
use App\Models\Spmb;
use App\Models\User;
use Illuminate\Http\Request;
use Laravolt\Indonesia\Models\Province;
use Illuminate\Support\Str;
use App\Models\StatusPpdb;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\JalurPendaftaran;


class PendaftaranController extends Controller
{
    // Menampilkan Form berdasarkan slug sekolah (Contoh: /daftar/sd-maju-jaya)
    public function index($slug)
    {
        $sekolah = Sekolah::where('slug', $slug)->firstOrFail();
        $sekarang = \Carbon\Carbon::now('Asia/Jakarta');
        $jalurdaftar = JalurPendaftaran::where('is_active','1')->get();

        // 1. Cari Status PPDB yang aktif berdasarkan waktu sekarang
        $statusOpen = StatusPpdb::where('sekolah_id', $sekolah->id)
            ->where('is_bukapendaftaran', true)
            ->where('tgl_buka', '<=', $sekarang)
            ->where('tgl_tutup', '>=', $sekarang)
            ->first();

        // 2. Jika tidak ada pendaftaran yang dibuka sesuai jadwal
        if (!$statusOpen) {
            return view('pendaftaran.closed', compact('sekolah', 'slug'));
        }

        // 3. AMBIL DATA JURUSAN: Hanya yang dipilih (dicentang) di Status PPDB tersebut
        // Menggunakan relasi Many-to-Many 'jurusans' yang ada di model StatusPpdb
        $jurusans = $statusOpen->jurusans()
            ->where('is_active', true)
            ->get();

        // 4. Ambil data provinsi untuk form
        $provinces = Province::pluck('name', 'code');

        return view('pendaftaran.index', compact(
            'sekolah', 
            'provinces', 
            'slug', 
            'statusOpen', 
            'jurusans',
            'jalurdaftar'
        ));
    }

    // Menyimpan data pendaftaran
    public function store(Request $request, $slug)
    {
        if(Spmb::where('email_aktif',$request->email_aktif)->exists()) { return back()->withErrors(['Email sudah digunakan.']); }

        $sekolah = Sekolah::where('slug', $slug)->firstOrFail();
        
        // Pastikan status PPDB aktif
        $statusAktif = \App\Models\StatusPpdb::where('sekolah_id', $sekolah->id)
            ->where('is_bukapendaftaran', true)
            ->first();

        if (!$statusAktif) {
            return back()->withErrors(['status' => 'Mohon maaf, pendaftaran baru saja ditutup.']);
        }

        $hasJurusan = \App\Models\Jurusan::where('sekolah_id', $sekolah->id)->where('is_active', true)->exists();

        $rules = [
            'status_daftar' => 'required|in:Baru,Pindahan',
            'nisn' => 'required|unique:spmbs,nisn',
            'nama_lengkap' => 'required',
            'alamatsiswa' => 'required|string',
            'email_aktif' => 'required|email|max:255',
            'seluler_aktif' => [
                'required',
                'numeric',
                'regex:/^62[0-9]{8,13}$/',
            ],
            'nik' => 'nullable|unique:spmbs,nik',
            'jurusan_id' => $hasJurusan ? 'required|exists:jurusans,id' : 'nullable',
            'tempat_lahir'  => 'required|string|max:100',
            'tgl_lahir'     => 'required|date',
            'agama'         => 'required|in:Islam,Protestan,Katolik,Hindu,Budha,Konghucu',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'provinsi' => 'required',
            'kabupaten' => 'required',
            'kecamatan' => 'required',
            'kelurahan' => 'required',
            'kode_pos'  => 'nullable|numeric',
            // 'file_kk' => 'required|file|mimes:pdf,jpg,png|max:2048',
            // 'file_ktp_kts' => 'required|file|mimes:pdf,jpg,png|max:2048',
            // 'file_akta' => 'required|file|mimes:pdf,jpg,png|max:2048',
            // 'file_ijazah' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'no_telp_ayah' => [
                'required',
                'numeric',
                'regex:/^62[0-9]{8,13}$/',
            ],
            'no_telp_ibu' => [
                'required',
                'numeric',
                'regex:/^62[0-9]{8,13}$/',
            ],
            'nama_ayah' => 'required',
            'pekerjaan_ayah' => 'required',
            'nama_ibu' => 'required',
            'pekerjaan_ibu' => 'required',
            'pakai_referral_siapa' => 'nullable|string',
        ];

        $messages = [
            'seluler_aktif.regex' => 'Format nomor harus diawali dengan 62 dan tanpa angka 0 di depan, contoh: 628123456789',
        ];

        // if ($request->status_daftar === 'Pindahan') {
        //     $rules['file_surat_permohonan_pindah'] = 'required|file|mimes:pdf,jpg,png|max:2048';
        //     $rules['file_surat_mutasi'] = 'required|file|mimes:pdf,jpg,png|max:2048';
        //     $rules['file_rapor'] = 'required|file|mimes:pdf,jpg,png|max:2048';
        // }

        // PERBAIKAN DI SINI (Sebelumnya rusak karena ada input manual di dalam array)
        $validatedData = $request->validate($rules, $messages);

        // 1. LOGIKA GENERATE ID DAFTAR
        $tahun = date('Y');
        $kodeSekolah = preg_replace('/[^0-9]/', '', $slug);
        do {
            $random = strtoupper(\Illuminate\Support\Str::random(4));
            $idDaftar = $tahun . $kodeSekolah . $random;
        } while (Spmb::where('id_daftar', $idDaftar)->exists());

        // 2. Proses Upload Berkas
        // $folderSiswa = \Illuminate\Support\Str::slug($validatedData['nama_lengkap']) . '-' . $validatedData['nisn'];
        // $pathPenyimpanan = "pendaftaran/{$sekolah->slug}/{$folderSiswa}/dokumen";
        // $files = [
        //     'file_kk', 'file_ktp_kts', 'file_akta', 'file_ijazah',
        //     'file_surat_permohonan_pindah', 'file_surat_mutasi', 'file_rapor', 
        // ];

        // foreach($files as $fileKey) {
        //     if ($request->hasFile($fileKey)) {
        //         $file = $request->file($fileKey);
        //         $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        //         $extension = $file->getClientOriginalExtension();
        //         $fileName = \Illuminate\Support\Str::slug($originalName) . '_' . substr(uniqid(), -5) . '.' . $extension;
        //         $validatedData[$fileKey] = $file->storeAs($pathPenyimpanan, $fileName, 'public');
        //     }
        // }

        // 3. Gabungkan semua data untuk disimpan
        $validatedData['id_daftar'] = $idDaftar;
        $validatedData['sekolah_id'] = $sekolah->id;
        $validatedData['tahun_ajaran_id'] = $statusAktif->tahun_ajaran_id;
        $validatedData['gelombang_id'] = $statusAktif->gelombang_id;

        // Logika Status Bayar
        if ($request->filled('jurusan_id')) {
            $jurusan = \App\Models\Jurusan::find($request->jurusan_id);
            $validatedData['status_pendaftaran'] = ($jurusan && $jurusan->biaya_pendaftaran <= 0) ? "Antrian Verifikasi" : "Menunggu Pembayaran";
        } else {
            $validatedData['status_pendaftaran'] = "Antrian Verifikasi";
        }

        // 4. Simpan ke Database
        Spmb::create($validatedData);

        $calonsiswa = Spmb::where('email_aktif',$request->email_aktif)->first();
        User::create([
            'name'=>$calonsiswa->nama_lengkap,
            'email'=>$calonsiswa->email_aktif,
            'id_siswa'=>$calonsiswa->id,
            'password'=>$calonsiswa->id_daftar,
        ]);

        $role = User::where('email',$calonsiswa->email_aktif)->first();

        DB::table('model_has_roles')->insert([
            'role_id'=>'11',
            'model_type'=>'App\Models\User',
            'model_id'=>$role->id,
        ]);

        DB::table('sekolah_user')->insert([
            'sekolah_id'=>$sekolah->id,
            'user_id'=>$role->id,
        ]);

        // TAMBAHKAN KODE INI:
        try {
            \Illuminate\Support\Facades\Mail::to($calonsiswa->email_aktif)
                ->send(new \App\Mail\NotifAkunSiswa($calonsiswa));
        } catch (\Exception $e) {
            // Opsional: Log error jika email gagal terkirim agar pendaftaran tidak ikut gagal
            \Illuminate\Support\Facades\Log::error('Gagal mengirim email: ' . $e->getMessage());
        }

        return back()->with('success', $idDaftar);
    }

    public function check(Request $request)
    {
        $request->validate([
            'id_daftar' => 'required|string',
        ]);

        // Tambahkan 'with' untuk mengambil data dari tabel tahunAjaran, gelombang, dan jurusan sekaligus
        $siswa = Spmb::with(['tahunAjaran', 'gelombang', 'jurusan'])
            ->where('id_daftar', $request->id_daftar)
            ->first();

        if (!$siswa) {
            return back()->with('error', 'ID Pendaftaran tidak ditemukan. Silakan periksa kembali kode Anda.');
        }

        return view('pendaftaran.status-result', compact('siswa'));
    }
}