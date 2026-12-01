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
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1 ?>
                @foreach ($datas as $data)

                <tr>
                    <th>{{ $data->no }}</th>
                    <td>{{ $data->nama }}</td>
                    <td>{{ $data->nim }}</td>
                    <td>{{ $data->prodi }}</td>
                    <td>{{ $data->email }}</td>
                    <td>{{ $data->nohp }}</td>
                    <td>{{ $data->foto }}</td>
                    <td>
                        <button type="button" class="btn-solid theme-primary">Primary</button>
                        <button type="button" class="btn-solid theme-danger">Danger</button>
                    </td>
                </tr>

                @endforeach ($datas as $data)
            </tbody>
        </table>
    </div>

@endsection