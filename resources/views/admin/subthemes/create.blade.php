@extends('layouts.admin.app')
@section('content')
    <section class="content-header bg-white p-3">
        <div class="container-fluid ">
            <div class="row mb-1">
                <div class="col-sm-6">
                    <h1>CREATE SUB THEME</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('theme.index') }}" class="btn btn-primary">Back</a>
                </div>
            </div>
        </div>
        <!-- /.container-fluid -->

        <div class="card">
            <div class="card-body">
                <form action="{{ route('subtheme.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf


                    <div class="pb-5 pt-3">
                        <label>NAME</label>
                        <input type="text" id="heading" name="name" placeholder="name" class="mb-3 form-control">


                        <label>Themes</label>
                        <select name="theme_id" class="form-control mb-3" required>
                            <option value="">-- Select Theme --</option>
                            @foreach ($themes as $theme)
                                <option value="{{ $theme->id }}">
                                    {{ $theme->name }}
                                </option>
                            @endforeach
                        </select>


                        {{-- <label>Slug</label>
                        <input type="text" id="slug" name="slug" placeholder="slug" class="mb-3 form-control"> --}}

                        <br>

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
