@extends('layouts.app')
@section('title', 'Books - RUPP Library')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Books <span class="badge bg-secondary count-badge">{{ $total }}</span></h4>
        <a href="{{ route('books.create') }}" class="btn btn-rupp btn-sm"><i class="bi bi-plus-lg"></i> New book</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('books.index') }}" class="row g-2 mb-3">
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search by title or author">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select form-select-sm">
                        <option value="">All categories</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2 justify-content-md-end">
                    <button class="btn btn-rupp btn-sm px-4">Filter</button>
                    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary btn-sm px-3">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ISBN</th>
                            <th>Title / Author</th>
                            <th>Category</th>
                            <th>Year</th>
                            <th>Copies</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($books as $book)
                        <tr>
                            <td class="text-muted">{{ $book->isbn }}</td>
                            <td>
                                <div class="fw-semibold">{{ $book->title }}</div>
                                <div class="small text-muted">{{ $book->author }}</div>
                            </td>
                            <td>@if ($book->category)<span class="badge badge-cat">{{ $book->category }}</span>@endif</td>
                            <td>{{ $book->published_year }}</td>
                            <td>
                                @if ($book->copies_available > 0)
                                    <span class="badge bg-success">{{ $book->copies_available }} {{ \Illuminate\Support\Str::plural('copy', $book->copies_available) }}</span>
                                @else
                                    <span class="badge bg-danger">No copies</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('books.show', $book) }}" class="btn btn-outline-primary btn-icon btn-sm" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('books.edit', $book) }}" class="btn btn-outline-secondary btn-icon btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                <button type="button" class="btn btn-outline-danger btn-icon btn-sm" title="Delete"
                                        data-bs-toggle="modal" data-bs-target="#deleteModal"
                                        data-title="{{ $book->title }}"
                                        data-action="{{ route('books.destroy', $book) }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No books found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($books->total() > 0)
            <div class="card-footer bg-white">{{ $books->links() }}</div>
        @endif
    </div>

    {{-- Delete pop-up --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" id="deleteForm" class="modal-content">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h6 class="modal-title"><i class="bi bi-exclamation-triangle text-danger me-1"></i> Delete book</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body small">
                    Delete <strong id="deleteTitle"></strong>? Its borrowings are deleted too. This cannot be undone.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Delete</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('deleteModal').addEventListener('show.bs.modal', function (e) {
        var btn = e.relatedTarget;
        document.getElementById('deleteTitle').textContent = btn.dataset.title;
        document.getElementById('deleteForm').action = btn.dataset.action;
    });
</script>
@endpush
