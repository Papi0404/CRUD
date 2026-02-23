<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-black min-h-screen flex items-center justify-center">

<!-- BACKDROP GLOW -->
<div class="absolute inset-0 bg-gradient-to-br from-fuchsia-700/30 via-purple-700/30 to-cyan-600/30 blur-3xl"></div>

<div class="relative bg-zinc-900 border border-zinc-800 p-8 rounded-3xl shadow-[0_0_60px_rgba(168,85,247,0.5)] w-full max-w-md">

    <h1 class="text-4xl font-black text-center mb-2 bg-gradient-to-r from-fuchsia-400 to-cyan-400 bg-clip-text text-transparent">
        EDIT MAHASISWA
    </h1>

    <p class="text-center text-sm text-zinc-400 mb-6">
        Ubah data
    </p>

    <form action="/mahasiswa/{{ $mahasiswa->id }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <!-- NAMA -->
        <div>
            <label class="text-xs text-zinc-400">Nama</label>
            <input type="text" name="nama" value="{{ $mahasiswa->nama }}"
                class="w-full mt-1 px-4 py-3 bg-zinc-800 text-white border border-zinc-700 rounded-xl
                       focus:outline-none focus:ring-2 focus:ring-fuchsia-500">
        </div>

        <!-- NIM -->
        <div>
            <label class="text-xs text-zinc-400">NIM</label>
            <input type="text" name="nim" value="{{ $mahasiswa->nim }}"
                class="w-full mt-1 px-4 py-3 bg-zinc-800 text-white border border-zinc-700 rounded-xl
                       focus:outline-none focus:ring-2 focus:ring-purple-500">
        </div>

        <!-- EMAIL -->
        <div>
            <label class="text-xs text-zinc-400">Email</label>
            <input type="email" name="email" value="{{ $mahasiswa->email }}"
                class="w-full mt-1 px-4 py-3 bg-zinc-800 text-white border border-zinc-700 rounded-xl
                       focus:outline-none focus:ring-2 focus:ring-cyan-500">
        </div>

        <!-- JURUSAN -->
        <div>
            <label class="text-xs text-zinc-400">Jurusan</label>
            <input type="text" name="jurusan" value="{{ $mahasiswa->jurusan }}"
                class="w-full mt-1 px-4 py-3 bg-zinc-800 text-white border border-zinc-700 rounded-xl
                       focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </div>

        <!-- BUTTON -->
        <button
            class="w-full py-3 rounded-xl font-extrabold text-white
                   bg-gradient-to-r from-fuchsia-600 via-purple-600 to-cyan-600
                   hover:scale-105 hover:shadow-[0_0_30px_rgba(139,92,246,0.8)]
                   transition-all duration-300">
            💾 UPDATE DATA
        </button>

        <!-- BACK -->
        <a href="/tambah"
           class="block text-center text-xs text-zinc-400 hover:text-fuchsia-400 transition">
            ⬅ kembali ke halaman utama
        </a>
    </form>
</div>

</body>
</html>