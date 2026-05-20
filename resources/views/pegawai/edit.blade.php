@extends('layouts.app')

@section('content')

<h2>Edit Pegawai</h2>

<form action="/pegawai/{{ $pegawai->id }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama Pegawai</label>

        <input type="text"
        name="nama_pegawai"
        value="{{ $pegawai->nama_pegawai }}"
        class="form-control">
    </div>

    <div class="mb-3">
        <label>Jenis Kelamin</label>

        <select name="jenis_kelamin" class="form-control">

            <option
            {{ $pegawai->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                Laki-laki
            </option>

            <option
            {{ $pegawai->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                Perempuan
            </option>

        </select>
    </div>

    <div class="mb-3">
        <label>Pendidikan Terakhir</label>

        <select name="pendidikan_terakhir" class="form-control">

            <option {{ $pegawai->pendidikan_terakhir == 'SD' ? 'selected' : '' }}>SD</option>
            <option {{ $pegawai->pendidikan_terakhir == 'SMP' ? 'selected' : '' }}>SMP</option>
            <option {{ $pegawai->pendidikan_terakhir == 'SMA/SMK' ? 'selected' : '' }}>SMA/SMK</option>
            <option {{ $pegawai->pendidikan_terakhir == 'D3' ? 'selected' : '' }}>D3</option>
            <option {{ $pegawai->pendidikan_terakhir == 'S1' ? 'selected' : '' }}>S1</option>
            <option {{ $pegawai->pendidikan_terakhir == 'S2' ? 'selected' : '' }}>S2</option>
            <option {{ $pegawai->pendidikan_terakhir == 'S3' ? 'selected' : '' }}>S3</option>

        </select>
    </div>

    <div class="mb-3">
        <label>Tanggal Lahir</label>

        <input type="date"
        name="tanggal_lahir"
        value="{{ $pegawai->tanggal_lahir }}"
        class="form-control">
    </div>

    <button class="btn btn-primary">
        Update
    </button>

</form>

@endsection