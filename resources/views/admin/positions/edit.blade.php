@extends('templates.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Position</h2>

    <form action="{{ route('admin.positions.update', $position->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Position Name</label>
            <input type="text" name="name" class="form-control" value="{{ $position->name }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Salary</label>
            <input type="number" name="salary" class="form-control" value="{{ $position->salary }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ $position->description }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.positions.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
