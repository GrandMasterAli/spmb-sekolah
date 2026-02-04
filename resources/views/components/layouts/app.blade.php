<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Siswa Baru 2026</title>
    
    <link href="{{ asset('css/tailwind.css') }}" rel="stylesheet">
    @filamentStyles
</head>
<body class="bg-gray-50 antialiased p-10 fi-body"> 
    <div class="max-w-7xl mx-auto">
        {{ $slot }}
    </div>
    @filamentScripts
</body>
</html>