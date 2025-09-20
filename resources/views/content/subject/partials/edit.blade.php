@extends('layouts/contentNavbarLayout')

@section('title', trns('Edit Subject'))

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">
    <a href="{{ route($route.'.index') }}">{{ trns('Subjects') }}</a> /
  </span> {{ trns('Edit Subject') }}
</h4>

<div class="card">
  <div class="card-body">
    <form action="{{ route($route.'.update', $obj->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="row m-3">

        {{-- Name --}}
        <div class="col-md-6 mb-3">
          <label class="form-label" for="name">{{ trns('Name') }}</label>
          <input type="text" class="form-control @error('name') is-invalid @enderror"
                 id="name" name="name" value="{{ old('name', $obj->name) }}" required>
          @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Education Level --}}
        <div class="col-md-6 mb-3">
          <label for="education_level_id" class="form-label">{{ trns('Education Level') }}</label>
          <select class="form-select @error('education_level_id') is-invalid @enderror"
                  id="education_level_id" name="education_level_id" required>
            <option value="">{{ trns('Select Education Level') }}</option>
            @foreach($educationLevels as $level)
              <option value="{{ $level->id }}"
                {{ old('education_level_id', $obj->education_level_id) == $level->id ? 'selected' : '' }}>
                {{ $level->name }}
              </option>
            @endforeach
          </select>
          @error('education_level_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Image --}}
        <div class="col-md-12 mb-3">
          <label class="form-label" for="image">{{ trns('Image') }}</label>
          <input class="form-control @error('image') is-invalid @enderror"
                 type="file" id="image" name="image" accept="image/*">
          @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror

          @if($obj->image)
            <div class="mt-2">
              <img src="{{ asset('storage/' . $obj->image) }}" alt="Current Image"
                   class="rounded border" width="120">
            </div>
          @endif
        </div>

      </div>

      {{-- Actions --}}
      <button type="submit" class="btn btn-primary">{{ trns('update') }}</button>
      <a href="{{ route($route.'.index') }}" class="btn btn-secondary">{{ trns('cancel') }}</a>
    </form>
  </div>
</div>
@endsection
