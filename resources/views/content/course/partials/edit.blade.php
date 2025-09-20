@extends('layouts/contentNavbarLayout')

@section('title', trns('Edit Course'))

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">
    <a href="{{ route($route.'.index') }}">{{ trns('Courses') }}</a> /
  </span> {{ trns('Edit Course') }}
</h4>

<div class="card">
  <div class="card-body">
    <form action="{{ route($route.'.update', $obj->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="row m-3">

        {{-- Title --}}
        <div class="col-md-6 mb-3">
          <label class="form-label" for="title">{{ trns('Title') }}</label>
          <input type="text"
                 class="form-control @error('title') is-invalid @enderror"
                 id="title"
                 name="title"
                 value="{{ old('title', $obj->title) }}"
                 required>
          @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Teacher --}}
        <div class="col-md-6 mb-3">
          <label class="form-label" for="teacher_id">{{ trns('Teacher') }}</label>
          <select class="form-select @error('teacher_id') is-invalid @enderror"
                  id="teacher_id"
                  name="teacher_id"
                  required>
            <option value="">{{ trns('Select Teacher') }}</option>
            @foreach($teachers as $teacher)
              <option value="{{ $teacher->id }}" {{ old('teacher_id', $obj->teacher_id) == $teacher->id ? 'selected' : '' }}>
                {{ $teacher->name }}
              </option>
            @endforeach
          </select>
          @error('teacher_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Sub Category --}}
        <div class="col-md-6 mb-3">
          <label class="form-label" for="sub_category_id">{{ trns('Sub Category') }}</label>
          <select class="form-select @error('sub_category_id') is-invalid @enderror"
                  id="sub_category_id"
                  name="sub_category_id"
                  required>
            <option value="">{{ trns('Select Sub Category') }}</option>
            @foreach($subCategories as $subCategory)
              <option value="{{ $subCategory->id }}" {{ old('sub_category_id', $obj->sub_category_id) == $subCategory->id ? 'selected' : '' }}>
                {{ $subCategory->name }}
              </option>
            @endforeach
          </select>
          @error('sub_category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Level --}}
      <div class="col-md-6 mb-3">
        <label class="form-label" for="level">{{ trns('Level') }}</label>
        <select class="form-select @error('level') is-invalid @enderror"
                id="level"
                name="level"
                required>
          <option value="{{ $obj->level }}" selected >
              {{ $obj->level }}
            </option>
          @foreach($levels as $lvl)
            <option value="{{ $lvl->value }}" {{ old('level', $obj->level) == $lvl->value ? 'selected' : '' }}>
              {{ ucfirst($lvl->value) }}
            </option>
          @endforeach
        </select>
        @error('level')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>


        {{-- Price --}}
        <div class="col-md-12 mb-3">
          <label class="form-label" for="price">{{ trns('Price') }}</label>
          <input type="number"
                 step="0.01"
                 class="form-control @error('price') is-invalid @enderror"
                 id="price"
                 name="price"
                 value="{{ old('price', $obj->price) }}"
                 required>
          @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Description --}}
        <div class="col-md-12 mb-3">
          <label for="description" class="form-label">{{ trns('Description') }}</label>
          <textarea class="form-control @error('description') is-invalid @enderror"
                    id="description"
                    name="description"
                    rows="3">{{ old('description', $obj->description) }}</textarea>
          @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

     {{-- Image --}}
    <div class="mb-3 col-md-12">
      <label for="image" class="form-label">{{ trns('Image') }}</label>
      <input type="file"
            class="form-control @error('image') is-invalid @enderror"
            id="image"
            name="image"
            accept="image/*">
      
      {{-- Show current image if exists --}}
      @if($obj->image)
        <div class="mt-2">
          <img src="{{ asset('storage/' . $obj->image) }}"
              alt="{{ $obj->title }}"
              class="img-thumbnail"
              style="max-height: 150px;">
        </div>
      @endif

      @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>


      </div>

      <div class="m-3">
        <button type="submit" class="btn btn-primary">{{ trns('Update') }}</button>
        <a href="{{ route($route.'.index') }}" class="btn btn-secondary">{{ trns('Cancel') }}</a>
      </div>
    </form>
  </div>
</div>
@endsection
