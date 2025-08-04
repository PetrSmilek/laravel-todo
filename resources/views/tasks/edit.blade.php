@extends('layouts.app')

@section('content')
    <h1>Upravit úkol</h1>

    <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="mb-3">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Název úkolu:</label>
            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $task->title) }}" required>
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="completed" id="completed" class="form-check-input" {{ old('completed', $task->completed) ? 'checked' : '' }}>
            <label for="completed" class="form-check-label">Dokončeno</label>
        </div>

        <button type="submit" class="btn btn-success">Uložit změny</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary ms-2">Zpět na seznam</a>
    </form>
@endsection
