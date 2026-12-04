@extends('layouts.app')
@section('title', 'New book - RUPP Library')
@section('content')
    <div class="page-narrow mx-auto">
        <div class="card"><div class="card-body p-4">
            <h5 class="fw-bold mb-4"><i class="bi bi-plus-lg"></i> New book</h5>
            <form method="POST" action="{{ route('books.store') }}" novalidate>
                @include('books._form')
            </form>
        </div></div>
    </div>
@endsection
