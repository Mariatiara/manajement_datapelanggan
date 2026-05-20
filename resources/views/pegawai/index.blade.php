@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h2>Data Pegawai</h2>

    <a href="/pegawai/create" class="btn btn-primary">
        Tambah Pegawai
    </a>
</div>

@if(session('success'))

<script>
Swal.fire({
    icon: 'success',
    title: '{{ session('success') }}',
    showConfirmButton: false,
    timer: 1500
})
</script>

@endif

<table class="table table-bordered" id="pegawaiTable">

    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Gender</th>
            <th>Pendidikan</th>
            <th>Umur</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>

        @foreach($pegawai as $p)

        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->nama_pegawai }}</td>
            <td>{{ $p->jenis_kelamin }}</td>
            <td>{{ $p->pendidikan_terakhir }}</td>
            <td>{{ $p->umur }} Tahun</td>

            <td>

                <a href="/pegawai/{{ $p->id }}/edit"
                class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="/pegawai/{{ $p->id }}"
                method="POST"
                class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm btn-delete">
                        Hapus
                    </button>

                </form>

            </td>
        </tr>

        @endforeach

    </tbody>

</table>

@endsection

@push('scripts')

<script>

$('#pegawaiTable').DataTable();

$('.btn-delete').click(function(e){

    e.preventDefault();

    let form = $(this).closest('form');

    Swal.fire({
        title: 'Yakin hapus data?',
        icon: 'warning',
        showCancelButton: true
    }).then((result) => {

        if(result.isConfirmed){
            form.submit();
        }

    });

});

</script>

@endpush