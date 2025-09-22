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
      @if($errors)
          @foreach($errors as $error)
              <li>{{$error}}</li>
          @endforeach

      @endif
      <form action="{{ route($route.'.update', $obj->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="row m-3">

              <div class="col-6">
                  <label class="form-label" for="name">{{ trns('title') }}</label>
                  <input type="text" class="form-control" id="title" name="title"
                         value="{{ old('title', $obj->title) }}" required>
              </div>



              <div class="col-6">
                  <label class="form-label" for="score">{{ trns('score') }}</label>
                  <input type="number" class="form-control" id="score" name="score"
                         value="{{ old('score', $obj->score) }}" required>
              </div>

              <div class="col-12">
                  <label class="form-label" for="quiz_id">{{ trns('Category') }}</label>
                  <select class="form-select" id="quiz_id" name="quiz_id" required>
                      <option value="">{{ trns('Select Category') }}</option>
                      @foreach($quizes as $quiz)
                          <option value="{{ $quiz->id }}"
                                  {{ old('quiz_id', $obj->quiz_id) == $quiz->id ? 'selected' : '' }}>
                              {{ $quiz->title }}
                          </option>
                      @endforeach
                  </select>
              </div>

          </div>

          <button type="submit" class="btn btn-primary">{{ trns('update') }}</button>
          <a href="{{ route($route.'.index') }}" class="btn btn-secondary">{{ trns('cancel') }}</a>
      </form>

  </div>
</div>
@endsection
