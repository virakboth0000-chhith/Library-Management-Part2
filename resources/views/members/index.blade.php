@extends('layouts.app')
@section('title', 'Members - RUPP Library')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Members <span class="badge bg-secondary count-badge">{{ $total }}</span></h4>
        <a href="{{ route('members.create') }}" class="btn btn-rupp btn-sm"><i class="bi bi-person-plus"></i> New member</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('members.index') }}" class="row g-2 mb-3">
                <div class="col-md-9">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search by name or member code">
                    </div>
                </div>
                <div class="col-md-3 d-flex gap-2 justify-content-md-end">
                    <button class="btn btn-rupp btn-sm px-4">Search</button>
                    <a href="{{ route('members.index') }}" class="btn btn-outline-secondary btn-sm px-3">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr><th>Code</th><th>Name</th><th>Email</th><th>Phone</th><th>Joined</th></tr>
                    </thead>
                    <tbody>
                    @forelse ($members as $member)
                        <tr>
                            <td class="text-muted">{{ $member->code }}</td>
                            <td class="fw-semibold">{{ $member->name }}</td>
                            <td>{{ $member->email ?: '-' }}</td>
                            <td>{{ $member->phone ?: '-' }}</td>
                            <td>{{ $member->joined_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No members found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($members->total() > 0)
            <div class="card-footer bg-white">{{ $members->links() }}</div>
        @endif
    </div>
@endsection
