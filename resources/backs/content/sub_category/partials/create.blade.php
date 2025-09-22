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

        <div class="mb-3 col-md-6">
          <label for="name" class="form-label">{{ trns('Name') }}</label>
          <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
          @error('name')  <div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3 col-md-6">
          <label for="description" class="form-label">{{ trns('Description') }}</label>
          <input type="text" class="form-control" id="description" name="description" value="{{ old('description') }}">
          @error('description')  <div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3 col-md-12">
          <label for="image" class="form-label">{{ trns('Image') }}</label>
          <input type="file" class="form-control" id="image" name="image" accept="image/*">
          @error('image')  <div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        
        <div class="mb-3 col-md-12">
          <label for="category_id" class="form-label">{{ trns('Category') }}</label>
          <select class="form-select" id="category_id" name="category_id" required>
            <option value="">{{ trns('Select Category') }}</option>
            @foreach($categories as $category)
              <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
              </option>
            @endforeach
          </select>
          @error('category_id')  <div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        

      </div>

      <button type="submit" class="btn btn-primary">{{ trns('create') }}</button>
      <a href="{{ route($route.'.index') }}" class="btn btn-secondary">{{ trns('cancel') }}</a>
    </form>
  </div>
</div>
@endsection
