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

        {{-- Title AR --}}
        <div class="col-md-6 mb-3">
          <label for="title_ar" class="form-label">{{ trns('title_ar') }}</label>
          <input value="{{ old('title.ar', $obj->getTranslation('title', 'ar')) }}" type="text" name="title[ar]" id="title_ar" class="form-control">
          @error('title.ar')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>

        {{-- Title EN --}}
        <div class="col-md-6 mb-3">
          <label for="title_en" class="form-label">{{ trns('title_en') }}</label>
          <input value="{{ old('title.en', $obj->getTranslation('title', 'en')) }}" type="text" name="title[en]" id="title_en" class="form-control">
          @error('title.en')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>
      </div>

      {{-- disvount value --}}
      <div class="col-12 mb-3">
          <label for="discount_value" class="form-label">{{ trns('discount_value') }}</label>
          <input value="{{ old('discount_value', $obj->discount_value) }}" type="number" name="discount_value" id="discount_value" class="form-control" min="0" max="100" step="0.01">
          @error('discount_value')
            <small class="text-danger">{{ $message }}</small>
          @enderror
      </div>

      </div>

      <button type="submit" class="btn btn-primary">{{ trns('update') }}</button>
      <a href="{{ route($route.'.index') }}" class="btn btn-secondary">{{ trns('cancel') }}</a>
    </form>
  </div>
</div>
@endsection
