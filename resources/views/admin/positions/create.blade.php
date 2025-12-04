@extends('templates.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Create New Position</h2>
    <form action="{{ route('admin.positions.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Position Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="salary" class="form-label">Salary</label>
            <input type="number" name="salary" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description (optional)</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Save Position</button>
        <a href="{{ route('admin.positions.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
