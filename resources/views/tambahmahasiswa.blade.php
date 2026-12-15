
@extends('layouts.backend')

@section('content')

    <div class="container text-center mt-4 mb-4">
        <h3>{{ isset($data) ? 'Edit Data Mahasiswa' : 'Tambah Data Mahasiswa' }}</h3>
    </div>

    <div class="container mt-4">
        <div class="card w-75 mx-auto mb-5">
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-10 mx-auto">

                        <form method="POST"
                            action="{{ isset($data) ? route('updatemahasiswa', $data->id) : '/mahasiswa' }}">

                            @csrf

                            @if(isset($data))
                                @method('PUT')
                            @endif

                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="nama"
                                    name="nama" value="{{ old('nama', $data->nama ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label for="nim" class="form-label">NIM</label>
                                <input type="text" class="form-control" id="nim"
                                    name="nim" value="{{ old('nim', $data->nim ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label for="prodi" class="form-label">Prodi</label>
                                <input type="text" class="form-control" id="prodi"
                                    name="prodi" value="{{ old('prodi', $data->prodi ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email"
                                    name="email" value="{{ old('email', $data->email ?? '') }}">
                            </div>

                            <div class="mb-3">
                                <label for="nohp" class="form-label">No HP</label>
                                <input type="text" class="form-control" id="nohp"
                                    name="nohp" value="{{ old('nohp', $data->nohp ?? '') }}">
                            </div>

                            <button type="submit" class="btn btn-success">
                                {{ isset($data) ? 'Update' : 'Submit' }}
                            </button>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection