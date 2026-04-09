<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <form action="/logout" method="POST">
        @csrf
        <button class="btn btn-danger">Logout</button>
    </form>
    <h2>Tabel Mahasiswa</h2>
    <br>
    <a href="{{ route('mahasiswa.create') }}">Tambah Data</a>
    <br>
    <table border="1">
        <thead>
            <tr>
                <th>Nim</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mahasiswa as $mhs)
                <tr>
                    <td>{{ $mhs->nim }}</td>
                    <td>{{ $mhs->nama }}</td>
                    <td>{{ $mhs->email }}</td>
                    <td>{{ $mhs->detail_jurusan->nama_jurusan }}</td>
                    <td>
                        <a href="{{ route('mahasiswa.edit', $mhs->id_mahasiswa) }}">Edit</a>

                        <form action="{{ route('mahasiswa.destroy', $mhs->id_mahasiswa) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
