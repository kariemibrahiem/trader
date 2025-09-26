@extends('layouts/contentNavbarLayout')

@section('title', trns('Edit Student'))

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">
    <a href="{{ route($route.'.index') }}">{{ trns('Students') }}</a> /
  </span> {{ trns('Edit Student') }}
</h4>

<div class="card">
  <div class="card-body">
    <form action="{{ $updateRoute }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="row m-3">

        {{-- Name AR --}}
        <div class="col-md-6 mb-3">
          <label for="name_ar" class="form-label">{{ trns('name_ar') }}</label>
          <input type="text" name="name[ar]" id="name_ar" class="form-control"
                 value="{{ old('name.ar', $obj->getTranslation('name', 'ar')) }}">
          @error('name.ar')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>

        {{-- Name EN --}}
        <div class="col-md-6 mb-3">
          <label for="name_en" class="form-label">{{ trns('name_en') }}</label>
          <input type="text" name="name[en]" id="name_en" class="form-control"
                 value="{{ old('name.en', $obj->getTranslation('name', 'en')) }}">
          @error('name.en')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>

        {{-- Email --}}
        <div class="col-md-6 mb-3">
          <label for="email" class="form-label">{{ trns('email') }}</label>
          <input type="email" name="email" id="email" class="form-control"
                 value="{{ old('email', $obj->email) }}">
          @error('email')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>

        {{-- Phone --}}
        <div class="col-md-6 mb-3">
          <label for="phone" class="form-label">{{ trns('phone') }}</label>
          <input type="text" name="phone" id="phone" class="form-control"
                 value="{{ old('phone', $obj->phone) }}">
          @error('phone')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>

        {{-- Password --}}
        <div class="col-md-6 mb-3">
          <label for="password" class="form-label">{{ trns('password') }}</label>
          <input type="password" name="password" id="password" class="form-control">
          @error('password')
            <small class="text-danger">{{ $message }}</small>
          @enderror
          <small class="text-muted">{{ trns('Leave blank if you don’t want to change it') }}</small>
        </div>

        {{-- Password Confirmation --}}
        <div class="col-md-6 mb-3">
          <label for="password_confirmation" class="form-label">{{ trns('password_confirmation') }}</label>
          <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
        </div>

        {{-- Education Level --}}
        <div class="col-md-6 mb-3">
          <label for="education_level_id" class="form-label">{{ trns('education_level') }}</label>
          <select name="education_level_id" id="education_level_id" class="form-control">
            <option value="">{{ trns('not_selected') }}</option>
            @foreach($educationLevels as $level)
              <option value="{{ $level->id }}"
                {{ old('education_level_id', $obj->education_level_id) == $level->id ? 'selected' : '' }}>
                {{ $level->name }}
              </option>
            @endforeach
          </select>
          @error('education_level_id')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>

        {{-- Gender --}}
        <div class="col-md-6 mb-3">
          <label for="gender" class="form-label">{{ trns('gender') }}</label>
          <select name="gender" id="gender" class="form-control">
            <option value="">{{ trns('not_selected') }}</option>
            @foreach(\App\Enums\GenderTypesEnums::cases() as $gender)
              <option value="{{ $gender->value }}"
                {{ old('gender', $obj->gender) == $gender->value ? 'selected' : '' }}>
                {{ trns("gender.".$gender->value) }}
              </option>
            @endforeach
          </select>
          @error('gender')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>

        {{-- Address --}}
        <div class="col-md-12 mb-3">
          <label for="address" class="form-label">{{ trns('address') }}</label>
          <input type="text" name="address" id="address" class="form-control"
                 value="{{ old('address', $obj->address) }}">
          @error('address')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>

        {{-- Description AR --}}
        <div class="col-md-6 mb-3">
          <label for="description_ar" class="form-label">{{ trns('description_ar') }}</label>
          <textarea name="description[ar]" id="description_ar" class="form-control">{{ old('description.ar', $obj->getTranslation('description','ar')) }}</textarea>
          @error('description.ar')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>

        {{-- Description EN --}}
        <div class="col-md-6 mb-3">
          <label for="description_en" class="form-label">{{ trns('description_en') }}</label>
          <textarea name="description[en]" id="description_en" class="form-control">{{ old('description.en', $obj->getTranslation('description','en')) }}</textarea>
          @error('description.en')
            <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>

        {{-- Profile Image --}}
        <div class="col-md-12 mb-3">
          <label for="profile_image" class="form-label">{{ trns('profile_image') }}</label>
          @if($obj->profile_image)
            <div class="mb-2">
              <img src="{{ asset($obj->profile_image) }}" alt="profile" width="100" class="img-thumbnail">
            </div>
          @endif
          <input type="file" name="profile_image" accept="image/*" id="profile_image" class="form-control">
          @error('profile_image')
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
