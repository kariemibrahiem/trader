@extends('layouts/contentNavbarLayout')

@section('title', trns('Create Content'))

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">
    <a href="{{ route($route.'.index') }}">{{ trns('Contents') }}</a> /
  </span> {{ trns('Create Content') }}
</h4>

<div class="card">
  <div class="card-body">
    <form action="{{ route($route.'.store') }}" method="POST">
      @csrf

      @if($errors->any())
        <div class="alert alert-danger">
          <ul>
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="row m-3">

        <div class="mb-3 col-md-6">
          <label class="form-label">{{ trns('Title') }} {{ trns('Arabic') }}</label>
          <input type="text" name="title[ar]" class="form-control @error('title.ar') is-invalid @enderror" value="{{ old('title.ar') }}" required>
          @error('title.ar')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3 col-md-6">
          <label class="form-label">{{ trns('Title') }} {{ trns('English') }}</label>
          <input type="text" name="title[en]" class="form-control @error('title.en') is-invalid @enderror" value="{{ old('title.en') }}" required>
          @error('title.en')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3 col-md-6">
          <label class="form-label">{{ trns('Description') }} {{ trns('Arabic') }}</label>
          <textarea name="description[ar]" class="form-control @error('description.ar') is-invalid @enderror" rows="3">{{ old('description.ar') }}</textarea>
          @error('description.ar')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3 col-md-6">
          <label class="form-label">{{ trns('Description') }} {{ trns('English') }}</label>
          <textarea name="description[en]" class="form-control @error('description.en') is-invalid @enderror" rows="3">{{ old('description.en') }}</textarea>
          @error('description.en')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3 col-6">
          <label class="form-label">{{ trns('Contentable Type') }}</label>
          <select name="contentable_type" class="form-select @error('contentable_type') is-invalid @enderror" required>
            <option value="">{{ trns('Select Contentable Type') }}</option>
            <option value="0">{{ trns('lession') }}</option>
            <option value="1">{{ trns('course') }}</option>
          </select>
          <small class="text-muted">{{ trns('Example: App\Models\Course') }}</small>
          @error('contentable_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

      </div>

      <button type="submit" class="btn btn-primary">{{ trns('Create') }}</button>
      <a href="{{ route($route.'.index') }}" class="btn btn-secondary">{{ trns('Cancel') }}</a>
    </form>
  </div>
</div>
@endsection
