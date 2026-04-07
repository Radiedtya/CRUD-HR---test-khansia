@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h4>Data Karyawan</h4>
    <a href="/employees/create" class="btn btn-primary">+ Tambah</a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card">
    <div class="card-body">

        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>Pekerjaan</th>
                    <th>Department</th>
                    <th>Gaji</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($employees as $e)
                <tr>
                    <td>{{ $e->name }}</td>
                    <td>{{ $e->pekerjaan->title }}</td>
                    <td>{{ $e->department->name }}</td>
                    <td>{{ $e->salary }}</td>
                    <td>
                        <a href="/employees/{{ $e->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

                        <form action="/employees/{{ $e->id }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>

    </div>
</div>

<script>
setTimeout(() => {
    let alert = document.querySelector('.alert');
    if(alert){
        alert.remove();
    }
}, 3000);
</script>

@endsection