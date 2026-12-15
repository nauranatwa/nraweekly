@extends('layouts.backend')

@section('content')

    <div class="container mt-4 mb-4">
        <h3 class="text-center">Data Mahasiswa</h3>
        <div class="text-start">
            <a href="{{ route('tambahmahasiswa') }}" class="btn btn-success">
                Tambah +
            </a>
        </div>
    </div>

    <div>
        <table class="table table-striped mb-0">
            <thead>
                <tr style="text-align: center;">
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Program Studi</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody class="text-center">
                @php $no = 1; @endphp
                @foreach ($datas as $data)
                    <tr>
                        <th>{{ $no++ }}</th>
                        <td>{{ $data->nama }}</td>
                        <td>{{ $data->nim }}</td>
                        <td>{{ $data->prodi }}</td>
                        <td>{{ $data->email }}</td>
                        <td>{{ $data->nohp }}</td>
                        <td>
                            <a href="{{ route('tampildata', $data->id) }}"
                            class="btn btn-primary btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('hapusmahasiswa', $data->id) }}"
                                method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus data?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

@endsection