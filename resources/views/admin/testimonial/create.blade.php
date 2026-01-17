@extends('layouts.admin.app')

@section('content')
<div class="container-fluid bg-white p-5">
    <h1>Add Testimonial</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('testimonials.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        
        <label>Description</label>
       <textarea name="description" class="form-control mb-1 @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
        @error('description')
            <small class="text-danger">{{ $message }}</small>
        @enderror
        <br>

        {{-- Name --}}
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name') }}" class="form-control mb-1 @error('name') is-invalid @enderror">
        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
        <br>

        {{-- Designation --}}
        <label>Designation</label>
        <textarea name="designation" class="form-control mb-1 @error('designation') is-invalid @enderror">{{ old('designation') }}</textarea>
        @error('designation')
            <small class="text-danger">{{ $message }}</small>
        @enderror
        <br>

        {{-- Image --}}
        <label>Image</label><br>
        <input type="file" name="image" class="mb-1 @error('image') is-invalid @enderror">
        @error('image')
            <small class="text-danger">{{ $message }}</small>
        @enderror
        <br><br>

        {{-- Image1 --}}
        <label>Image1</label><br>
        <input type="file" name="image1" class="mb-1 @error('image1') is-invalid @enderror">
        @error('image1')
            <small class="text-danger">{{ $message }}</small>
        @enderror
        <br><br>

        {{-- Star --}}
        <label for="star" class="form-label">Star</label>
        <input value="{{ old('star') }}" type="number" step="0.01" min="0" max="5"
               class="form-control form-control-sm mb-1 @error('star') is-invalid @enderror"
               name="star" placeholder="Star Rating">
        @error('star')
            <small class="text-danger">{{ $message }}</small>
        @enderror
        <br>

        <button type="submit" class="btn btn-primary">Save</button>
        <a href="{{ route('testimonials.index') }}" class="btn btn-secondary">Back to List</a>
    </form>
</div>
@endsection
