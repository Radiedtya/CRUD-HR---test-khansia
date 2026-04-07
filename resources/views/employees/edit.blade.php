@extends('layouts.app')

@section('content')

<h4 class="mb-3">Edit Employee</h4>

<div class="card">
    <div class="card-body">

        <form method="POST" action="/employees/{{ $employee->id }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" value="{{ $employee->name }}">
            </div>

            <div class="mb-3">
                <label>Job</label>
                <select name="job_id" class="form-control">
                    @foreach($jobs as $j)
                        <option value="{{ $j->id }}" {{ $employee->job_id == $j->id ? 'selected' : '' }}>
                            {{ $j->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Department</label>
                <select name="department_id" class="form-control">
                    @foreach($departments as $d)
                        <option value="{{ $d->id }}" {{ $employee->department_id == $d->id ? 'selected' : '' }}>
                            {{ $d->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Gaji</label>
                <input type="number" name="salary" class="form-control" value="{{ $employee->salary }}">
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="/employees" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

@endsection