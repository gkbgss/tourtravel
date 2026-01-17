@extends('layouts.admin.app')

@section('content')
<div class="container-fluid  p-5">

    <h1>Add Team Member</h1>

    <form   action="{{ route('team.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group mb-3">
            <label>Designation</label>
            <input type="text" name="designation" class="form-control" required>
        </div>
        <div class="form-group mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('team.index') }}" class="btn btn-secondary"style="color: #fff !important;">Back to List</a>
        
    </form>
</div>
@endsection
