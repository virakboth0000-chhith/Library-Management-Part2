@extends('layouts.app')
@section('title', 'Home - RUPP Library')
@section('content')
    <h4 class="fw-bold mb-3">Welcome to RUPP Library</h4>
    <div class="row g-3">
        <div class="col-md-6">
            <a href="{{ route('books.index') }}" class="card text-decoration-none text-body h-100"><div class="card-body">
                <div class="text-muted small">Books</div><div class="fs-2 fw-bold">{{ $bookCount }}</div>
            </div></a>
        </div>
        <div class="col-md-6">
            <a href="{{ route('members.index') }}" class="card text-decoration-none text-body h-100"><div class="card-body">
                <div class="text-muted small">Members</div><div class="fs-2 fw-bold">{{ $memberCount }}</div>
            </div></a>
        </div>
    </div>
@endsection
