@extends('layouts.app')

@section('content')
    <h1>Nový úkol</h1>

    <form action="{{ route('tasks.store') }}" method="POST" class="mb-3">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Název úkolu:</label>
            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Přidat úkol</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary ms-2">Zpět na seznam</a>
    </form>
@endsection
