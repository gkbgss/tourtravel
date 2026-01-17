@extends('layouts.admin.app')

@section('content')
<section class="content-header">
    <div class="container-fluid mt-3">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>LISTINGS</h1>
            </div>
            <div class="col-sm-6 d-flex justify-content-end">
                <a href="{{ route('listing.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> New Listing
                </a>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="row">

            @forelse($listing as $item)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card h-100 shadow-sm">

                        {{-- IMAGE --}}
                        <div style="height:180px; overflow:hidden;">
                                <img src="{{ asset($item->main_image) }}"
                                     class="card-img-top"
                                     style="height:100%; object-fit:cover;">


                        </div>

                        {{-- CONTENT --}}
                        <div class="card-body p-2">
                            <h6 class="mb-1 text-truncate">{{ $item->name }}</h6>
                            <small class="text-muted">{{ $item->description }}</small>
                        </div>

                        {{-- ACTIONS --}}
                        <div class="card-footer bg-white text-center">
                            <a href="{{ route('listing.edit', $item->id) }}"
                               class="btn btn-sm btn-info">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('listing.destroy', $item->id) }}"
                                  method="POST"
                                  style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">No listings found</p>
                </div>
            @endforelse

        </div>
    </div>
</section>
@endsection

<style>

    .card:hover {
    transform: translateY(-4px);
    transition: 0.3s;
}

</style>