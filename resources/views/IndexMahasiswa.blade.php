<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Mahasiswa</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="max-w-6xl mx-auto mt-10">

    <div class="mb-6 flex items-center gap-6">
        {{-- TANGGAL --}}
        <div>
            <label class="block font-semibold mb-1">Tanggal</label>
            <input type="date" class="border rounded p-2" id="tanggal">
        </div>

        {{-- PILIH MATA KULIAH --}}
        <div>
            <label class="block font-semibold mb-1">Mata Kuliah</label>
            <select id="matakuliah" name="matakuliah" class="border p-2 rounded">
                <option value="" disabled selected>-- Pilih Mata Kuliah --</option>
                @foreach ($matakuliahs as $matakuliah)
                    <option value="{{ $matakuliah->id }}">{{ $matakuliah->nama_matakuliah }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <h1 class="text-2xl font-bold mb-4">Data Absensi</h1>

    <table class="w-full bg-white rounded shadow">
        <thead>
            <tr class="bg-gray-200 text-left">
                <th class="p-3">No</th>
                <th class="p-3">Mahasiswa</th>
                <th class="p-3">Keterangan</th>
                <th class="p-3">Status</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($mahasiswas as $index => $mahasiswa)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3 text-gray-700">{{ $index + 1 }}</td>

                <td class="p-3">
                    <div class="font-semibold">{{ $mahasiswa->name }}</div>
                    <div class="text-sm text-gray-500">{{ $mahasiswa->NIM }}</div>
                </td>

                <td class="p-3" id="keterangan-{{ $mahasiswa->id }}">
                    <span class="px-3 py-1 bg-gray-200 text-gray-800 rounded-full text-xs font-semibold">-</span>
                </td>

                <td class="p-3">
                    <div class="flex gap-3">
                        <label><input type="radio" name="status[{{ $mahasiswa->id }}]" value="H" onchange="updateStatus('{{ $mahasiswa->id }}', 'H')"> H</label>
                        <label><input type="radio" name="status[{{ $mahasiswa->id }}]" value="I" onchange="updateStatus('{{ $mahasiswa->id }}', 'I')"> I</label>
                        <label><input type="radio" name="status[{{ $mahasiswa->id }}]" value="A" onchange="updateStatus('{{ $mahasiswa->id }}', 'A')"> A</label>
                        <label><input type="radio" name="status[{{ $mahasiswa->id }}]" value="O" onchange="updateStatus('{{ $mahasiswa->id }}', 'O')"> O</label>
                        <label><input type="radio" name="status[{{ $mahasiswa->id }}]" value="S" onchange="updateStatus('{{ $mahasiswa->id }}', 'S')"> S</label>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- TOMBOL SIMPAN & BATAL --}}
    <div class="flex justify-end gap-4 mt-4">
        <button onclick="simpanAbsensi()" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Simpan
        </button>

        <button onclick="location.reload()" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            Batal
        </button>
    </div>

</div>

<script>
let dataAbsensi = {};

function updateStatus(id, status) {
    dataAbsensi[id] = status;

    let label = {
        H: '<span class="px-3 py-1 bg-green-200 text-green-800 rounded-full text-xs font-semibold">HADIR</span>',
        I: '<span class="px-3 py-1 bg-yellow-200 text-yellow-800 rounded-full text-xs font-semibold">IZIN</span>',
        A: '<span class="px-3 py-1 bg-red-200 text-red-800 rounded-full text-xs font-semibold">ALPHA</span>',
        S: '<span class="px-3 py-1 bg-blue-200 text-blue-800 rounded-full text-xs font-semibold">SAKIT</span>',
        O: '<span class="px-3 py-1 bg-purple-200 text-purple-800 rounded-full text-xs font-semibold">OTHER</span>',
    };

    document.getElementById("keterangan-" + id).innerHTML = label[status];

    console.log(dataAbsensi);
}

function simpanAbsensi() {
    const tanggal = document.getElementById("tanggal").value;
    const matakuliah = document.getElementById("matakuliah").value;

    if (!tanggal) return alert("Tanggal wajib diisi!");
    if (!matakuliah) return alert("Pilih mata kuliah dulu!");

    fetch("/absensi/simpan", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            tanggal: tanggal,
            matakuliah_id: matakuliah,
            absensi: dataAbsensi
        })
    })
    .then(res => res.json())
    .then(data => {
        alert("Absensi berhasil disimpan!");
        console.log(data);
    })
    .catch(err => console.error(err));
}
</script>


</body>
</html>
