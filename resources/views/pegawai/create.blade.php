@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow border-0">
        <div class="card-body">

            <h3 class="mb-4">Tambah Pegawai</h3>

            <form action="/pegawai" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Pegawai</label>

                    <input type="text"
                           name="nama_pegawai"
                           class="form-control"
                           value="{{ old('nama_pegawai') }}">

                    @error('nama_pegawai')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kelamin</label>

                    <select name="jenis_kelamin" class="form-control">

                        <option value="">-- Pilih --</option>

                        <option value="Laki-laki">
                            Laki-laki
                        </option>

                        <option value="Perempuan">
                            Perempuan
                        </option>

                    </select>

                    @error('jenis_kelamin')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Pendidikan Terakhir
                    </label>

                    <select name="pendidikan_terakhir"
                            class="form-control">

                        <option value="">-- Pilih --</option>

                        <option>SD</option>
                        <option>SMP</option>
                        <option>SMA/SMK</option>
                        <option>D3</option>
                        <option>S1</option>
                        <option>S2</option>
                        <option>S3</option>

                    </select>

                    @error('pendidikan_terakhir')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Tanggal Lahir
                    </label>

                    <input type="date"
                           name="tanggal_lahir"
                           class="form-control">

                    @error('tanggal_lahir')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <button class="btn btn-primary">
                    Simpan
                </button>

                <a href="/pegawai"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

@endsection