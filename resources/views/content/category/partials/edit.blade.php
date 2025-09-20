@extends('layouts/contentNavbarLayout')

@section('title', trns('Edit Admin'))

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">
    <a href="{{ route($route.'.index') }}">{{ trns('Users') }}</a> /
  </span> {{ trns('Edit Admin') }}
</h4>

<div class="card">
  <div class="card-body">
    <form action="{{ route($route.'.update', $obj->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="row m-3">

        {{-- Name --}}
        <div class="mb-3 col-md-6">
          <label for="name" class="form-label">{{ trns('Name') }}</label>
          <input type="text" class="form-control @error('name') is-invalid @enderror"
                 id="name" name="name" value="{{ old('name', $obj->name) }}" required>
          @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Description --}}
        <div class="mb-3 col-md-6">
          <label for="description" class="form-label">{{ trns('Description') }}</label>
          <input type="text" class="form-control @error('description') is-invalid @enderror"
                 id="description" name="description" value="{{ old('description', $obj->description) }}">
          @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Image --}}
        <div class="mb-3 col-md-12">
          <label for="image" class="form-label">{{ trns('Image') }}</label>
          <input type="file" class="form-control @error('image') is-invalid @enderror"
                 id="image" name="image" accept="image/*">
          @if($obj->image)
            <img src="{{ asset('storage/'.$obj->image) }}" alt="{{ $obj->name }}" class="img-thumbnail mt-2" style="max-height: 150px;">
          @endif
          @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

      </div>

      <button type="submit" class="btn btn-primary">{{ trns('update') }}</button>
      <a href="{{ route($route.'.index') }}" class="btn btn-secondary">{{ trns('cancel') }}</a>
    </form>
  </div>
</div>
@endsection
