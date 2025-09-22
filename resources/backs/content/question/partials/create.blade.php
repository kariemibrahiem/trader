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

        <div class="col-6">
          <label class="form-label" for="name">{{ trns('title') }}</label>
          <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
        </div>




          <div class="col-6">
              <label class="form-label" for="name">{{ trns('score') }}</label>
              <input type="number" class="form-control" id="score" name="score" value="{{ old('score') }}" required>
          </div>
          <div class="mb-3 col-md-12">
              <label for="quiz_id" class="form-label">{{ trns('Category') }}</label>
              <select class="form-select" id="quiz_id" name="quiz_id" required>
                  <option value="">{{ trns('Select quiz') }}</option>
                  @foreach($quizes as $quiz)
                      <option value="{{ $quiz->id }}" {{ old('quiz_id') == $quiz->id ? 'selected' : '' }}>
                          {{ $quiz->title }}
                      </option>
                  @endforeach
              </select>
              @error('quiz_id')  <div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

      </div>

      <button type="submit" class="btn btn-primary">{{ trns('create') }}</button>
      <a href="{{ route($route.'.index') }}" class="btn btn-secondary">{{ trns('cancel') }}</a>
    </form>
  </div>
</div>
@endsection
