@extends('layouts.admin.app')

@section('content')
<div class="container-fluid bg-white p-5">
    <h1>Edit Testimonial</h1>

    <form action="{{ route('testimonials.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Description --}}
        <label>Description</label>
        <textarea name="description" class="form-control mb-3" rows="5">
{{ old('description', strip_tags(html_entity_decode($testimonial->description))) }}
        </textarea>

        {{-- Name --}}
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name', $testimonial->name) }}" class="form-control mb-3">

        {{-- Designation --}}
        <label>Designation</label>
        <textarea name="paragraph" class="form-control mb-3">{{ old('paragraph', $testimonial->paragraph) }}</textarea>

        {{-- Image --}}
        <label>Image</label>
        <input type="file" name="image" class="form-control mb-3">
        @if($testimonial->image)
            <img src="{{ asset($testimonial->image) }}" width="100" class="mb-3">
        @endif
        <br>

        {{-- Image1 --}}
        <label>Image1</label>
        <input type="file" name="image1" class="form-control mb-3">
        @if($testimonial->image1)
            <img src="{{ asset($testimonial->image1) }}" width="100" class="mb-3">
        @endif
        <br>

        {{-- Star --}}
        <label>Star</label>
        <input type="number" name="star" value="{{ old('star', $testimonial->star) }}" step="0.01" min="0" max="5"
               class="form-control form-control-sm mb-3">

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('testimonials.index') }}" class="btn btn-secondary text-white">Back To List</a>
    </form>
</div>
@endsection
