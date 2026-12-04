@extends('layouts.app')
@section('title', 'New member - RUPP Library')
@section('content')
    <div class="page-narrow mx-auto">
        <div class="card"><div class="card-body p-4">
            <h5 class="fw-bold mb-4"><i class="bi bi-person-plus"></i> New member</h5>
            <form method="POST" action="{{ route('members.store') }}" novalidate>
                @csrf
                <div class="row g-3">
                    @foreach ([['name','Name',true,'text'],['email','Email',false,'email'],['phone','Phone',false,'text'],['joined_at','Joined',true,'date']] as [$n,$label,$req,$type])
                        <div class="col-md-6">
                            <label for="{{ $n }}" class="form-label small fw-semibold">{{ $label }} @if($req)<span class="text-danger">*</span>@endif</label>
                            <input type="{{ $type }}" id="{{ $n }}" name="{{ $n }}"
                                   value="{{ old($n, $n === 'joined_at' ? $member->joined_at?->format('Y-m-d') : $member->{$n}) }}"
                                   class="form-control form-control-sm @error($n) is-invalid @enderror">
                            @error($n)<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @endforeach
                    <div class="col-12">
                        <label for="address" class="form-label small fw-semibold">Address</label>
                        <textarea id="address" name="address" rows="2" class="form-control form-control-sm @error('address') is-invalid @enderror">{{ old('address') }}</textarea>
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-rupp btn-sm"><i class="bi bi-check-square"></i> Save</button>
                    <a href="{{ route('members.index') }}" class="btn btn-outline-secondary btn-sm">Cancel</a>
                </div>
            </form>
        </div></div>
    </div>
@endsection
