@extends('layouts.admin.app')
@section('content')
    <section class="content-header bg-white p-3">
        <div class="container-fluid ">
            <div class="row mb-1">
                <div class="col-sm-6">
                    <h1>CREATE PLACES</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('country.index') }}" class="btn btn-primary">Back</a>
                </div>
            </div>
        </div>
        <!-- /.container-fluid -->

        <div class="card">
            <div class="card-body">
                <form action="{{ route('place.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf


                    <div class="pb-5 pt-3">
                        <label>NAME</label>
                        <input type="text" id="heading" name="name" placeholder="name" class="mb-3 form-control">

                        {{-- <label>Slug</label>
                        <input type="text" id="slug" name="slug" placeholder="slug" class="mb-3 form-control"> --}}
                        <label>Continent</label>
                        <select name="continent_id" class="form-control mb-3" required>
                            <option value="">-- Select Continent --</option>
                            @foreach ($continents as $continent)
                                <option value="{{ $continent->id }}">
                                    {{ $continent->name }}
                                </option>
                            @endforeach
                        </select>

                        <br>

                        <label>Populer Place:</label>
                        <input type="checkbox" name="ispopuler" value="1">
                        <br><br>

                        <label>Image:</label>
                        <input type="file" name="image">


                        <br><br>

                        <button class="btn btn-primary">Create</button>

                        <br><br>

                    </div>

                </form>
            </div>
            <!-- /.card -->
    </section>

    <script>
        document.getElementById('heading').addEventListener('input', function() {
            let text = this.value;

            let slug = text
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '') // remove special chars
                .replace(/\s+/g, '-') // spaces to hyphen
                .replace(/-+/g, '-'); // remove multiple hyphens

            document.getElementById('slug').value = slug;
        });
    </script>

    <!-- /.content -->
@endsection
