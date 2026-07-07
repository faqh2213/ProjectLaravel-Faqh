@extends('layouts.app')

@section('content')

<a href="{{ route('tasks.create') }}" class="btn btn-success mb-3">
    + Tambah Tugas
</a>

@if($tasks->isEmpty())

<div class="alert alert-warning">
    Belum ada tugas.
</div>

@else

<table class="table table-hover align-middle">

    <thead>
        <tr>
            <th>Status</th>
            <th>Tugas</th>
            <th width="180">Aksi</th>
        </tr>
    </thead>

    <tbody>

    @foreach($tasks as $task)

    <tr>

        <td>

            <form action="{{ route('tasks.toggle',$task->id) }}" method="POST">

                @csrf
                @method('PATCH')

                <input type="checkbox"
                       onchange="this.form.submit()"
                       {{ $task->completed ? 'checked' : '' }}>

            </form>

        </td>

        <td>

            @if($task->completed)

                <del>{{ $task->title }}</del>

            @else

                {{ $task->title }}

            @endif

        </td>

        <td>

            <a href="{{ route('tasks.edit',$task->id) }}"
               class="btn btn-warning btn-sm">
                Edit
            </a>

            <form action="{{ route('tasks.destroy',$task->id) }}"
                  method="POST"
                  class="d-inline">

                @csrf
                @method('DELETE')

                <button class="btn btn-danger btn-sm">
                    Hapus
                </button>

            </form>

        </td>

    </tr>

    @endforeach

    </tbody>

</table>

@endif

@endsection