@extends('layouts.admin.app')

@section('content')
<section class="content-header p-3 bg-white">
    <div class="d-flex justify-content-between">
        <h1>EDIT THEME</h1>
        <a href="{{ route('theme.index') }}" class="btn btn-primary">Back</a>
    </div>

    <form action="{{ route('theme.update', $themes->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Name</label>
        <input type="text" name="name" value="{{ $themes->name }}" class="form-control mb-3">

        <label>Slug</label>
        <input type="text" name="slug" value="{{ $themes->slug }}" class="form-control mb-3">

        <label>Image</label><br>
        @if($themes->image)
            <img src="{{ asset($themes->image) }}" width="80"><br><br>
        @endif
        <input type="file" name="image" class="form-control mb-3">
        <button class="btn btn-success">Update</button>

    </form>
</section>

@endsection
