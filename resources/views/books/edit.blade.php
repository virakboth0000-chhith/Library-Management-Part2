@extends('layouts.app')
@section('title', 'Edit book - RUPP Library')
@section('content')
    <div class="page-narrow mx-auto">
        <div class="card"><div class="card-body p-4">
            <h5 class="fw-bold mb-4"><i class="bi bi-pencil"></i> Edit book</h5>
            <form method="POST" action="{{ route('books.update', $book) }}" novalidate>
                @method('PUT')
                @include('books._form')
            </form>
        </div></div>
    </div>
@endsection
