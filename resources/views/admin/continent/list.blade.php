@extends('layouts.admin.app')
@section('content')
<section class="content-header">
    <div class="container-fluid mt-3">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>CONTINENT</h1>
            </div>

            <div class="col-sm-6 d-flex justify-content-end align-items-center">
                <a href="{{ route('continent.create') }}" class="btn btn-primary">New Continent</a>
            </div>
        </div>

    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <div class="card-tools">
                    <div class="input-group input-group" style="width: 250px;">
                        <input type="text" name="table_search" class="form-control float-right" placeholder="Search">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-default">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>


            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-bordered text-nowrap ">
                    <thead class="table-dark">
                        <tr>
                            <th width="60">SR</th>


                            <th>Image</th>
                            <th>Back Image</th>
                            <th>NAME</th>

                            <th>slug</th>
                          
                            <th width="150">Action</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @if($continent->isNotEmpty())
                            @foreach ($continent as $continent)
                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        @if($continent->image)
                                            <img width="50px" height="50px" src="{{ asset($continent->image) }}" alt="">
                                        @endif
                                    </td>
                                    <td>
                                        @if($continent->back_image)
                                            <img width="50px" height="50px" src="{{ asset($continent->back_image) }}" alt="">
                                        @endif
                                    </td>
                                    <td>{{ $continent->name }}</td>
                                    <td>{!! $continent->slug !!}</td>
                                   
                                    <td>
                                        <!-- Edit Button -->
                                        <a href="{{ route('continent.edit', $continent->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>

                                        <!-- Delete Button -->
                                        <form action="{{ route('continent.destroy', $continent->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure want to delete this slider?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="text-center">No sliders found</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- <div class="card-footer clearfix">
                <ul class="pagination pagination m-0 float-right">
                    <li class="page-item"><a class="page-link" href="#">«</a></li>
                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link" href="#">»</a></li>
                </ul>
            </div> -->
            
        </div>
    </div>

</section>

@endsection
