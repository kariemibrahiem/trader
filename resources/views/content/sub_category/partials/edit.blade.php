@extends('layouts/contentNavbarLayout')

@section('title', trns('Edit SubCategory'))

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">
    <a href="{{ route($route.'.index') }}">{{ trns('SubCategories') }}</a> /
  </span> {{ trns('Edit SubCategory') }}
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
                 id="name_ar" name="name[ar]" value="{{ old('name.ar', $obj->getTranslation('name','ar')) }}" required>
          @error('name.ar')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- English Name --}}
        <div class="mb-3 col-md-6">
          <label for="name_en" class="form-label">{{ trns('Name') }} {{ trns('English') }}</label>
          <input type="text" class="form-control @error('name.en') is-invalid @enderror"
                 id="name_en" name="name[en]" value="{{ old('name.en', $obj->getTranslation('name','en')) }}" required>
          @error('name.en')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Arabic Description --}}
        <div class="mb-3 col-md-6">
          <label for="description_ar" class="form-label">{{ trns('Description') }} {{ trns('Arabic') }}</label>
          <input type="text" class="form-control @error('description.ar') is-invalid @enderror"
                 id="description_ar" name="description[ar]" value="{{ old('description.ar', $obj->getTranslation('description','ar')) }}">
          @error('description.ar')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- English Description --}}
        <div class="mb-3 col-md-6">
          <label for="description_en" class="form-label">{{ trns('Description') }} {{ trns('English') }}</label>
          <input type="text" class="form-control @error('description.en') is-invalid @enderror"
                 id="description_en" name="description[en]" value="{{ old('description.en', $obj->getTranslation('description','en')) }}">
          @error('description.en')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Image --}}
        <div class="mb-3 col-md-12">
          <label for="image" class="form-label">{{ trns('Image') }}</label>
          <input type="file" class="form-control @error('image') is-invalid @enderror"
                 id="image" name="image" accept="image/*">
          @if($obj->image)
            <img src="{{ asset($obj->image) }}" alt="{{ $obj->getTranslation('name', app()->getLocale()) }}" class="img-thumbnail mt-2" style="max-height: 150px;">
          @endif
          @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Category --}}
        <div class="mb-3 col-md-12">
          <label for="category_id" class="form-label">{{ trns('Category') }}</label>
          <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
            <option value="">{{ trns('Select Category') }}</option>
            @foreach($categories as $category)
              <option value="{{ $category->id }}" {{ old('category_id', $obj->category_id) == $category->id ? 'selected' : '' }}>
                {{ $category->getTranslation('name', app()->getLocale()) }}
              </option>
            @endforeach
          </select>
          @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

      </div>

      <button type="submit" class="btn btn-primary">{{ trns('Update') }}</button>
      <a href="{{ route($route.'.index') }}" class="btn btn-secondary">{{ trns('Cancel') }}</a>
    </form>
  </div>
</div>
@endsection
