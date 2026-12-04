@extends('layouts.app')
@section('title', $book->title.' - RUPP Library')
@section('content')
    <div class="page-narrow mx-auto">
        <div class="card"><div class="card-body p-4">
            <h5 class="fw-bold mb-1">{{ $book->title }}</h5>
            <div class="text-muted mb-3">{{ $book->author }}</div>
            <dl class="row small mb-3">
                <dt class="col-4">ISBN</dt><dd class="col-8">{{ $book->isbn }}</dd>
                <dt class="col-4">Category</dt><dd class="col-8">{{ $book->category ?? '-' }}</dd>
                <dt class="col-4">Year</dt><dd class="col-8">{{ $book->published_year ?? '-' }}</dd>
                <dt class="col-4">Copies</dt><dd class="col-8">{{ $book->copies_available }} available of {{ $book->copies_total }}</dd>
                <dt class="col-4">Shelf</dt><dd class="col-8">{{ $book->shelf ?? '-' }}</dd>
            </dl>
            <a href="{{ route('books.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
            <a href="{{ route('books.edit', $book) }}" class="btn btn-rupp btn-sm">Edit</a>
        </div></div>
    </div>
@endsection
