<h1>Edit Mahasiswa</h1>

<form action="{{ route('mahasiswa.update', $data->id_mahasiswa) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="nim" value="{{ $data->nim }}"><br>
    <input type="text" name="nama" value="{{ $data->nama }}"><br>
    <input type="email" name="email" value="{{ $data->email }}"><br>
    <input type="text" name="id_jurusan" value="{{ $data->id_jurusan }}"><br>

    <select name="id_jurusan" id=""></select>
    <button type="submit">Update</button>
</form>
