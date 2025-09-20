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
    <form action="{{ $updateRoute }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="row m-3">

        <div class="mb-3 col-md-6">
          <label for="name" class="form-label">{{ trns('Name') }}</label>
          <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $obj->name) }}" required>
          @error('name')  
            <div class="invalid-feedback">{{ $message }}</div>  
          @enderror
        </div>

        <div class="mb-3 col-md-6">
          <label for="country_id" class="form-label">{{ trns('Country') }}</label>
          <select class="form-select @error('country_id') is-invalid @enderror" id="country_id" name="country_id" required>
            <option value="">{{ trns('Select Country') }}</option>
            @foreach($countries as $country)
              <option value="{{ $country->id }}" {{ old('country_id', $obj->country_id) == $country->id ? 'selected' : '' }}>
                {{ $country->name }}
              </option>
            @endforeach
          </select>
          @error('country_id')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

      </div>

      <button type="submit" class="btn btn-primary">{{ trns('Update') }}</button>
      <a href="{{ route($route.'.index') }}" class="btn btn-secondary">{{ trns('Cancel') }}</a>
    </form>
  </div>
</div>
@endsection
