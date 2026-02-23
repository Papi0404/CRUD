<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Mahasiswa</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @keyframes wiggle {
            0%,100% { transform: rotate(-3deg); }
            50% { transform: rotate(3deg); }
        }
        .wiggle:hover {
            animation: wiggle 0.3s infinite;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600 min-h-screen p-6">

<div class="max-w-6xl mx-auto">

    <!-- HEADER -->
    <h1 class="text-4xl font-extrabold text-white text-center mb-8 drop-shadow-lg">
        🧠 CRUD MAHASISWA
    </h1>

    <!-- ALERT SUKSES -->
    @if(session('pesan'))
        <div class="bg-green-500 text-white px-6 py-3 rounded-xl mb-6 text-center font-bold animate-pulse">
            ✅ {{ session('pesan') }}
        </div>
    @endif

    <!-- ERROR VALIDASI -->
    @if($errors->any())
        <div class="bg-red-500 text-white px-6 py-3 rounded-xl mb-6">
            <ul class="text-sm">
                @foreach($errors->all() as $error)
                    <li>⚠ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid md:grid-cols-2 gap-8">

        <!-- FORM TAMBAH -->
        <div class="bg-white rounded-3xl shadow-2xl p-8">
            <h2 class="text-2xl font-bold mb-6 text-purple-700 text-center">
                ➕ Tambah Mahasiswa
            </h2>

            <form action="{{ url('/simpan-mahasiswa') }}" method="POST" class="space-y-4">
                @csrf

                <input name="nama" value="{{ old('nama') }}" placeholder="👤 Nama"
                    class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-purple-500">

                <input name="nim" value="{{ old('nim') }}" placeholder="🆔 NIM"
                    class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-purple-500">

                <input type="email" name="email" value="{{ old('email') }}" placeholder="📧 Email"
                    class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-purple-500">

                <input name="jurusan" value="{{ old('jurusan') }}" placeholder="🎓 Jurusan"
                    class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-purple-500">

                <button
                    class="w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white py-3 rounded-xl font-bold hover:scale-105 transition wiggle">
                    🚀 SIMPAN
                </button>
            </form>
        </div>

        <!-- TABLE DATA -->
        <div class="bg-white rounded-3xl shadow-2xl p-6 overflow-x-auto">
            <h2 class="text-2xl font-bold mb-4 text-center text-indigo-700">
                📋 Data Mahasiswa
            </h2>

            <table class="w-full text-sm border-collapse">
                <thead>
                    <tr class="bg-purple-100 text-purple-800 text-center">
                        <th class="p-3 rounded-l-xl">Nama</th>
                        <th class="p-3">NIM</th>
                        <th class="p-3">Email</th>
                        <th class="p-3">Jurusan</th>
                        <th class="p-3 rounded-r-xl">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($mahasiswas as $m)
                    <tr class="border-b hover:bg-purple-50 transition text-center">
                        <td class="p-3 font-semibold">{{ $m->nama }}</td>
                        <td class="p-3">{{ $m->nim }}</td>
                        <td class="p-3 text-blue-600">{{ $m->email }}</td>
                        <td class="p-3">{{ $m->jurusan }}</td>

                        <td class="p-3">
                            <div class="flex justify-center gap-2">

                                <!-- EDIT -->
                                <a href="/mahasiswa/{{ $m->id }}/edit"
                                   class="bg-blue-500 text-white px-3 py-1 rounded-lg text-xs hover:bg-blue-600">
                                    ✏️
                                </a>

                                <!-- DELETE -->
                                <form action="/mahasiswa/{{ $m->id }}" method="POST"
                                      onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        class="bg-red-500 text-white px-3 py-1 rounded-lg text-xs hover:bg-red-600">
                                        🗑
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-gray-500 py-6">
                            😴 Belum ada data
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>

        </div>

    </div>

    
</div>

</body>
</html>