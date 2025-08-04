@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Todo List</h1>

    <a href="{{ route('tasks.create') }}" class="btn btn-primary mb-3">Přidat úkol</a>

    <table class="table table-striped table-bordered bg-white">
        <thead>
            <tr>
                <th>Název</th>
                <th>Dokončeno</th>
                <th>Akce</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tasks as $task)
                <tr @if($task->completed) class="table-success" @endif>
                    <td>{{ $task->title }}</td>
                    <td>
                        @if($task->completed)
                            <span class="badge bg-success">Ano</span>
                        @else
                            <span class="badge bg-secondary">Ne</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-warning">Upravit</a>

                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Opravdu smazat?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Smazat</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
