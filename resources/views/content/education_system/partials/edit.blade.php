@extends('layouts/contentNavbarLayout')

@section('title', trns('Edit Education System'))

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">
    <a href="{{ route($route.'.index') }}">{{ trns('education_system') }}</a> /
  </span> {{ trns('Edit Education System') }}
</h4>

<div class="card">
  <div class="card-body">
    <form action="{{ $updateRoute }}" method="POST" enctype="multipart/form-data">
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

        {{-- Country --}}
        <div class="col-md-6">
          <label for="country_id" class="form-label">{{ trns('Country') }}</label>
          <select class="form-select @error('country_id') is-invalid @enderror"
                  id="country_id"
                  name="country_id"
                  required>
            <option value="">{{ trns('Select Country') }}</option>
            @foreach($countries as $country)
              <option value="{{ $country->id }}" 
                      {{ old('country_id', $obj->country_id) == $country->id ? 'selected' : '' }}>
                {{ $country->name }}
              </option>
            @endforeach
          </select>
          @error('country_id')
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
