<h3>Halo {{ $pendaftar->nama_lengkap }},</h3>
<p>Selamat! Pendaftaran Anda telah kami terima.</p>
<p>
    Gunakan akun berikut untuk login ke sistem:<br>
    <strong>Email:</strong> {{ $pendaftar->email_aktif }} <br>
    <strong>Password:</strong> {{ $pendaftar->id_daftar }}<br>
    Link pendaftaran : <a href="http://127.0.0.1:8000/siswa/login">http://127.0.0.1:8000/siswa/login</a>
</p>