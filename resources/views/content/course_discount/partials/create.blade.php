@extends('layouts/contentNavbarLayout')

@section('title', trns('Create Admin'))

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">
    <a href="{{ route($route.'.index') }}">{{ trns('Users') }}</a> /
  </span> {{ trns('Create Admin') }}
</h4>

<div class="card">
  <div class="card-body">
    <form action="{{ route($route.'.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="row m-3">

       {{-- Title AR --}}
        <div class="col-md-6 mb-3">
          <label for="title_ar" class="form-label">{{ trns('title_ar') }}</label>
          <input type="text" name="title[ar]" id="title_ar" class="form-control" value="{{ old('title.ar') }}">
          @error('title.ar')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>

        {{-- Title EN --}}
        <div class="col-md-6 mb-3">
          <label for="title_en" class="form-label">{{ trns('title_en') }}</label>
          <input type="text" name="title[en]" id="title_en" class="form-control" value="{{ old('title.en') }}">
          @error('title.en')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>
      </div>

      {{-- disvount value --}}
      <div class="col-12 mb-3">
          <label for="discount_value" class="form-label">{{ trns('discount_value') }}</label>
          <input type="number" name="discount_value" id="discount_value" class="form-control" value="{{ old('discount_value') }}" min="0" max="100" step="0.01">
          @error('discount_value')
            <small class="text-danger">{{ $message }}</small>
          @enderror
      </div>

      <button type="submit" class="btn btn-primary">{{ trns('create') }}</button>
      <a href="{{ route($route.'.index') }}" class="btn btn-secondary">{{ trns('cancel') }}</a>
    </form>
  </div>
</div>
@endsection
