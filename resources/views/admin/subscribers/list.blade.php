@extends('layouts.admin.app')

@section('content')
<div class="container-fluid p-5 ">
    <h2 class="fw-bold mb-4 ">Subscribers List</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>SR</th>
                <th>Email</th>
                <th>Subscribed At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($subscribers as $subscriber)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $subscriber->email }}</td>
                    <td>{{ $subscriber->created_at->format('d M Y, h:i A') }}</td>
                    <td>
                        <form action="{{ route('subscribers.destroy', $subscriber->id) }}" method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this subscriber?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-muted">No subscribers found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
