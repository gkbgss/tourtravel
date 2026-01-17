{{-- edit --}}
@extends('layouts.admin.app')

@section('content')
<section class="content-header p-3 bg-white">
    <div class="d-flex justify-content-between">
        <h1>Edit Place</h1>
        <a href="{{ route('place.index') }}" class="btn btn-primary">Back</a>
    </div>

    <form action="{{ route('place.update', $place->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Name</label>
        <input type="text" name="name" value="{{ $place->name }}" class="form-control mb-3">

        <label>Populer Place:</label>
        <input type="checkbox" name="ispopuler" value="1" {{ $place->ispopuler ? 'checked' : '' }}>
        <br><br>
        {{-- <label>Slug</label>
        <input type="text" name="slug" value="{{ $place->slug }}" class="form-control mb-3"> --}}

        <label>Continent</label>
        <select name="continent_id" class="form-control mb-3" required>
            <option value="">-- Select Continent --</option>
            @foreach ($continents as $continent)
                <option value="{{ $continent->id }}" {{ $place->continent_id == $continent->id ? 'selected' : '' }}>
                    {{ $continent->name }}
                </option>
            @endforeach
        </select>

        <label>Image</label><br>
        @if($place->image)
            <img src="{{ asset($place->image) }}" width="80"><br><br>
        @endif
        <input type="file" name="image" class="form-control mb-3">

        <button class="btn btn-success">Update</button>
    </form>
</section>
@endsection
