@extends('layouts/contentNavbarLayout')

@section('title', trns('Edit Country'))

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">
    <a href="{{ route($route.'.index') }}">{{ trns('country') }}</a> /
  </span> {{ trns('Edit Country') }}
</h4>

<div class="card">
  <div class="card-body">
    <form action="{{ route($route.'.update', $obj->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="row g-3 m-3">

        {{-- Arabic Name --}}
        <div class="col-md-6">
          <label for="name_ar" class="form-label">{{ trns('Name') }} {{ trns('Arabic') }}</label>
          <input type="text"
                 class="form-control @error('name.ar') is-invalid @enderror"
                 name="name[ar]"
                 id="name_ar"
                 value="{{ old('name.ar', $obj->getTranslation('name', 'ar')) }}"
                 required>
          @error('name.ar')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        {{-- English Name --}}
        <div class="col-md-6">
          <label for="name_en" class="form-label">{{ trns('Name') }} {{ trns('English') }}</label>
          <input type="text"
                 class="form-control @error('name.en') is-invalid @enderror"
                 name="name[en]"
                 id="name_en"
                 value="{{ old('name.en', $obj->getTranslation('name', 'en')) }}"
                 required>
          @error('name.en')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>


      </div>

      <div class="mt-3">
        <button type="submit" class="btn btn-primary">{{ trns('Update') }}</button>
        <a href="{{ route($route.'.index') }}" class="btn btn-secondary">{{ trns('Cancel') }}</a>
      </div>

    </form>
  </div>
</div>
@endsection
