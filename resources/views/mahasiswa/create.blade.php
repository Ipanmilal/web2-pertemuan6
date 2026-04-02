<h1>Tambah Mahasiswa</h1>

<form action="{{ route('mahasiswa.store') }}" method="POST">
    @csrf
    <input type="text" name="nim" placeholder="Nim"><br>
    <input type="text" name="nama" placeholder="Nama"><br>
    <input type="email" name="email" placeholder="Email"><br>
    <input type="text" name="id_jurusan" placeholder="Jurusan"><br>
    <button type="submit">Simpan</button>
</form>
