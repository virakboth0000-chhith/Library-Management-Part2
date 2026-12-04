@php
    $field = fn ($name) => old($name, $book->{$name});
    $err = fn ($name) => $errors->has($name) ? 'is-invalid' : '';
@endphp
@csrf
<div class="row g-3">
    <div class="col-md-8">
        <label for="isbn" class="form-label small fw-semibold">ISBN <span class="text-danger">*</span></label>
        <input type="text" id="isbn" name="isbn" value="{{ $field('isbn') }}" class="form-control form-control-sm {{ $err('isbn') }}">
        @error('isbn')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="category" class="form-label small fw-semibold">Category <span class="text-danger">*</span></label>
        <select id="category" name="category" class="form-select form-select-sm {{ $err('category') }}">
            @foreach ($categories as $cat)
                <option value="{{ $cat }}" @selected($field('category') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="title" class="form-label small fw-semibold">Title <span class="text-danger">*</span></label>
        <input type="text" id="title" name="title" value="{{ $field('title') }}" class="form-control form-control-sm {{ $err('title') }}">
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="author" class="form-label small fw-semibold">Author <span class="text-danger">*</span></label>
        <div class="input-group input-group-sm has-validation">
            <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
            <input type="text" id="author" name="author" value="{{ $field('author') }}" class="form-control {{ $err('author') }}">
            @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-3">
        <label for="published_year" class="form-label small fw-semibold">Year <span class="text-danger">*</span></label>
        <input type="text" inputmode="numeric" id="published_year" name="published_year" value="{{ $field('published_year') }}" class="form-control form-control-sm {{ $err('published_year') }}">
        @error('published_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label for="copies_total" class="form-label small fw-semibold">Copies <span class="text-danger">*</span></label>
        <input type="text" inputmode="numeric" id="copies_total" name="copies_total" value="{{ $field('copies_total') }}" class="form-control form-control-sm {{ $err('copies_total') }}">
        @error('copies_total')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="shelf" class="form-label small fw-semibold">Shelf</label>
        <input type="text" id="shelf" name="shelf" value="{{ $field('shelf') }}" class="form-control form-control-sm {{ $err('shelf') }}">
        @error('shelf')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-rupp btn-sm"><i class="bi bi-check-square"></i> Save</button>
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary btn-sm">Cancel</a>
</div>
