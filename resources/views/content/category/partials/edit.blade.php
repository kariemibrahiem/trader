@extends('layouts/contentNavbarLayout')

@section('title', trns('Edit Category'))

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">
    <a href="{{ route($route.'.index') }}">{{ trns('Categories') }}</a> /
  </span> {{ trns('Edit Category') }}
</h4>

<div class="card">
  <div class="card-body">
    <form action="{{ route($route.'.update', $obj->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="row m-3">

        {{-- Arabic Name --}}
        <div class="mb-3 col-md-6">
          <label for="name_ar" class="form-label">{{ trns('Name') }} {{ trns('Arabic') }}</label>
          <input type="text" class="form-control @error('name.ar') is-invalid @enderror"
                 id="name_ar" name="name[ar]" value="{{ old('name.ar', $obj->getTranslation('name', 'ar')) }}" required>
          @error('name.ar')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- English Name --}}
        <div class="mb-3 col-md-6">
          <label for="name_en" class="form-label">{{ trns('Name') }} {{ trns('English') }}</label>
          <input type="text" class="form-control @error('name.en') is-invalid @enderror"
                 id="name_en" name="name[en]" value="{{ old('name.en', $obj->getTranslation('name', 'en')) }}" required>
          @error('name.en')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Arabic Description --}}
        <div class="mb-3 col-md-6">
          <label for="description_ar" class="form-label">{{ trns('Description') }} {{ trns('Arabic') }}</label>
          <input type="text" class="form-control @error('description.ar') is-invalid @enderror"
                 id="description_ar" name="description[ar]" value="{{ old('description.ar', $obj->getTranslation('description', 'ar')) }}">
          @error('description.ar')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- English Description --}}
        <div class="mb-3 col-md-6">
          <label for="description_en" class="form-label">{{ trns('Description') }} {{ trns('English') }}</label>
          <input type="text" class="form-control @error('description.en') is-invalid @enderror"
                 id="description_en" name="description[en]" value="{{ old('description.en', $obj->getTranslation('description', 'en')) }}">
          @error('description.en')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Image --}}
        <div class="mb-3 col-md-12">
          <label for="image" class="form-label">{{ trns('Image') }}</label>
          <input type="file" class="form-control @error('image') is-invalid @enderror"
                 id="image" name="image" accept="image/*">
          @if($obj->image)
            <img src="{{ asset($obj->image) }}" alt="{{ $obj->name }}" class="img-thumbnail mt-2" style="max-height: 150px;">
          @endif
          @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

      </div>

      <button type="submit" class="btn btn-primary">{{ trns('Update') }}</button>
      <a href="{{ route($route.'.index') }}" class="btn btn-secondary">{{ trns('Cancel') }}</a>
    </form>
  </div>
</div>
@endsection
