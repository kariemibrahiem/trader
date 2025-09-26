@extends('layouts/contentNavbarLayout')

@section('title', trns('Edit Family'))

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">
    <a href="{{ route('familys.index') }}">{{ trns('Families') }}</a> /
  </span> {{ trns('Edit Family') }}
</h4>

<div class="card">
  <div class="card-body">
    @if($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ $updateRoute }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="row m-3">

        <!-- Name -->
        <div class="col-md-6 mb-3">
          <label class="form-label" for="name">{{ trns('Name') }}</label>
          <input type="text" class="form-control @error('name') is-invalid @enderror"
                 id="name" name="name" value="{{ old('name', $obj->name) }}" required>
          @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Email -->
        <div class="col-md-6 mb-3">
          <label class="form-label" for="email">{{ trns('Email') }}</label>
          <input type="email" class="form-control @error('email') is-invalid @enderror"
                 id="email" name="email" value="{{ old('email', $obj->email) }}" required>
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Password (optional) -->
        <div class="col-md-6 mb-3">
          <label class="form-label" for="password">{{ trns('Password') }}</label>
          <input type="password" class="form-control @error('password') is-invalid @enderror"
                 id="password" name="password">
          @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
          <small class="text-muted">{{ trns('Leave empty to keep current password') }}</small>
        </div>

        <!-- Password Confirmation -->
        <div class="col-md-6 mb-3">
          <label class="form-label" for="password_confirmation">{{ trns('Password Confirmation') }}</label>
          <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                 id="password_confirmation" name="password_confirmation">
          @error('password_confirmation')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror 
        </div>

        <!-- Phone -->
        <div class="col-md-6 mb-3">
          <label class="form-label" for="phone">{{ trns('Phone') }}</label>
          <input type="text" class="form-control @error('phone') is-invalid @enderror"
                 id="phone" name="phone" value="{{ old('phone', $obj->phone) }}">
          @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Gender -->
        <div class="col-md-6 mb-3">
          <label class="form-label" for="gender">{{ trns('Gender') }}</label>
          <select class="form-control @error('gender') is-invalid @enderror"
                  id="gender" name="gender" required>
            @foreach($genders as $gender)
              <option value="{{ $gender->value }}" {{ old('gender', $obj->gender) == $gender->value ? 'selected' : '' }}>
                {{ $gender->name }}
              </option>
            @endforeach
          </select>
          @error('gender')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Description -->
        <div class="col-md-12 mb-3">
          <label class="form-label" for="description">{{ trns('Description') }}</label>
          <textarea class="form-control @error('description') is-invalid @enderror"
                    id="description" name="description" rows="3">{{ old('description', $obj->description) }}</textarea>
          @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Profile Image -->
        <div class="col-md-6 mb-3">
          <label class="form-label" for="profile_image">{{ trns('Profile Image') }}</label>
          <input accept="image/*" class="form-control @error('profile_image') is-invalid @enderror"
                 type="file" id="profile_image" name="profile_image">
          @if($obj->profile_image)
            <img src="{{ $obj->profile_image }}" alt="Profile Image" class="img-thumbnail mt-2" style="width:50px;height:50px;">
          @endif
          @error('profile_image')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Education Level -->
        <div class="col-md-6 mb-3">
          <label class="form-label" for="education_level_id">{{ trns('Education Level') }}</label>
          <select class="form-control @error('education_level_id') is-invalid @enderror"
                  id="education_level_id" name="education_level_id" required>
            @foreach($educationLevels as $level)
              <option value="{{ $level->id }}" {{ old('education_level_id', $obj->education_level_id) == $level->id ? 'selected' : '' }}>
                {{ $level->getTranslation('name', app()->getLocale()) }}
              </option>
            @endforeach
          </select>
          @error('education_level_id')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

      </div>

      <button type="submit" class="btn btn-primary">{{ trns('Update') }}</button>
      <a href="{{ route('familys.index') }}" class="btn btn-secondary">{{ trns('Cancel') }}</a>
    </form>
  </div>
</div>
@endsection
