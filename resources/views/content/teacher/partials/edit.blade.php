@extends('layouts/contentNavbarLayout')

@section('title', trns('Edit Teacher'))

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">
    <a href="{{ route('teachers.index') }}">{{ trns('Teachers') }}</a> /
  </span> {{ trns('Edit Teacher') }}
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

    <form action="{{ route('teachers.update', $teacher->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="row m-3">

        <!-- Name -->
        <div class="col-md-6 mb-3">
          <label class="form-label" for="name">{{ trns('Name') }}</label>
          <input type="text" class="form-control @error('name') is-invalid @enderror"
                 id="name" name="name" value="{{ old('name', $teacher->name) }}" required>
          @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Email -->
        <div class="col-md-6 mb-3">
          <label class="form-label" for="email">{{ trns('Email') }}</label>
          <input type="email" class="form-control @error('email') is-invalid @enderror"
                 id="email" name="email" value="{{ old('email', $teacher->email) }}" required>
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Password -->
        <div class="col-md-6 mb-3">
          <label class="form-label" for="password">{{ trns('Password (leave blank if not changing)') }}</label>
          <input type="password" class="form-control @error('password') is-invalid @enderror"
                 id="password" name="password">
          @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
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
                 id="phone" name="phone" value="{{ old('phone', $teacher->phone) }}">
          @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Address -->
        <div class="col-md-6 mb-3">
          <label class="form-label" for="address">{{ trns('Address') }}</label>
          <input type="text" class="form-control @error('address') is-invalid @enderror"
                 id="address" name="address" value="{{ old('address', $teacher->address) }}">
          @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Profile Image -->
        <div class="col-md-6 mb-3">
          <label class="form-label" for="profile_image">{{ trns('Profile Image') }}</label>
          <input class="form-control @error('profile_image') is-invalid @enderror"
                 type="file" id="profile_image" name="profile_image">
          @error('profile_image')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
          @if($teacher->profile_image)
            <img src="{{ asset('storage/' . $teacher->profile_image) }}" alt="Profile" class="mt-2" width="100">
          @endif
        </div>

        <!-- Experience -->
        <div class="col-md-6 mb-3">
          <label class="form-label" for="experince">{{ trns('Experience (years)') }}</label>
          <input type="number" class="form-control @error('experince') is-invalid @enderror"
                 id="experince" name="experince" value="{{ old('experince', $teacher->experince) }}">
          @error('experince')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Gender -->
        <div class="col-md-6 mb-3">
          <label class="form-label" for="gender">{{ trns('Gender') }}</label>
          <select class="form-control @error('gender') is-invalid @enderror" id="gender" name="gender">
            @foreach($genders as $gender)
              <option value="{{ $gender->value }}"
                {{ old('gender', $teacher->gender) == $gender->value ? 'selected' : '' }}>
                {{ $gender->name }}
              </option>
            @endforeach
          </select>
          @error('gender')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Qualification -->
        <div class="col-md-6 mb-3">
          <label class="form-label" for="qualification">{{ trns('Qualification') }}</label>
          <input type="text" class="form-control @error('qualification') is-invalid @enderror"
                 id="qualification" name="qualification" value="{{ old('qualification', $teacher->qualification) }}">
          @error('qualification')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Description -->
        <div class="col-md-12 mb-3">
          <label class="form-label" for="description">{{ trns('Description') }}</label>
          <textarea class="form-control @error('description') is-invalid @enderror"
                    id="description" name="description" rows="3">{{ old('description', $teacher->description) }}</textarea>
          @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Education Level -->
        <div class="col-md-6 mb-3">
          <label class="form-label" for="education_level_id">{{ trns('Education Level') }}</label>
          <select class="form-control @error('education_level_id') is-invalid @enderror"
                  id="education_level_id" name="education_level_id" required>
            @foreach($educationLevels as $level)
              <option value="{{ $level->id }}"
                {{ old('education_level_id', $teacher->education_level_id) == $level->id ? 'selected' : '' }}>
                {{ $level->name }}
              </option>
            @endforeach
          </select>
          @error('education_level_id')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- CV -->
        <div class="col-md-6 mb-3">
          <label class="form-label" for="cv">{{ trns('CV') }}</label>
          <input class="form-control @error('cv') is-invalid @enderror"
                 type="file" id="cv" name="cv">
          @error('cv')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
          @if($teacher->cv)
            <a href="{{ asset('storage/' . $teacher->cv) }}" target="_blank" class="d-block mt-2">{{ trns('View Current CV') }}</a>
          @endif
        </div>

       

        <!-- Course Type -->
        <div class="col-md-6 mb-3">
          <label class="form-label" for="course_type">{{ trns('Course Type') }}</label>
          <select class="form-control @error('course_type') is-invalid @enderror"
                  id="course_type" name="course_type">
            @foreach($courseTypes as $courseType)
              <option value="{{ $courseType->value }}"
                {{ old('course_type', $teacher->course_type) == $courseType->value ? 'selected' : '' }}>
                {{ $courseType->name }}
              </option>
            @endforeach
          </select>
          @error('course_type')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

      </div>

      <button type="submit" class="btn btn-primary">{{ trns('Update') }}</button>
      <a href="{{ route('teachers.index') }}" class="btn btn-secondary">{{ trns('Cancel') }}</a>
    </form>
  </div>
</div>
@endsection
