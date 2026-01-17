@extends('layouts.admin.app')

@section('content')
<section class="content-header p-3 bg-white">
    <div class="d-flex justify-content-between">
        <h1>EDIT CONTINENT</h1>
        <a href="{{ route('continent.index') }}" class="btn btn-primary">Back</a>
    </div>

    <form action="{{ route('continent.update', $continent->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Name</label>
        <input type="text" name="name" value="{{ $continent->name }}" class="form-control mb-3">

        <label>Slug</label>
        <input type="text" name="slug" value="{{ $continent->slug }}" class="form-control mb-3">

        <label>Image</label><br>
        @if($continent->image)
            <img src="{{ asset($continent->image) }}" width="80"><br><br>
        @endif
        <input type="file" name="image" class="form-control mb-3">

        <label>Back Image</label><br>
        @if($continent->back_image)
            <img src="{{ asset($continent->back_image) }}" width="80"><br><br>
        @endif
        <input type="file" name="back_image" class="form-control mb-3">

        <button class="btn btn-success">Update</button>
    </form>
</section>
@endsection
