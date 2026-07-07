@extends('layouts.app')

@section('content')

<h3 class="mb-4">Tambah Tugas</h3>

@if($errors->any())

<div class="alert alert-danger">

<ul class="mb-0">

@foreach($errors->all() as $error)

<li>{{ $error }}</li>

@endforeach

</ul>

</div>

@endif

<form action="{{ route('tasks.store') }}" method="POST">

    @csrf

    <div class="mb-3">

        <label class="form-label">Judul Tugas</label>

        <input type="text"
               name="title"
               class="form-control"
               value="{{ old('title') }}">

    </div>

    <button class="btn btn-primary">
        Simpan
    </button>

    <a href="{{ route('tasks.index') }}"
       class="btn btn-secondary">
       Kembali
    </a>

</form>

@endsection