@extends('layouts.app')

@section('content')

<h4 class="mb-3">Tambah Employee</h4>

<div class="card">
    <div class="card-body">

        <form method="POST" action="/employees">
            @csrf

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name" class="form-control">
            </div>

            <div class="mb-3">
                <label>Job</label>
                <select name="job_id" class="form-control">
                    @foreach($jobs as $j)
                        <option value="{{ $j->id }}">{{ $j->title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Department</label>
                <select name="department_id" class="form-control">
                    @foreach($departments as $d)
                        <option value="{{ $d->id }}">{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Gaji</label>
                <input type="number" name="salary" class="form-control">
            </div>

            <button class="btn btn-success">Simpan</button>
            <a href="/employees" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

@endsection