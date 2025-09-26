@extends('layouts/contentNavbarLayout')

@section('title', trns('Edit Admin'))

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">
    <a href="{{ route('users.index') }}">{{ trns('Users') }}</a> /
  </span> {{ trns('Edit Admin') }}
</h4>
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="card">
  <div class="card-body">
    <form action="{{ route('admins.update', $obj->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="row m-3">

        <div class="col-5">
          <label class="form-label" for="user_name">{{ trns('user_name') }}</label>
          <input type="text" class="form-control" id="user_name" name="user_name" 
                 value="{{ $obj->user_name }}" required>
        </div>

        <div class="col-5">
          <label class="form-label" for="email">{{ trns('email') }}</label>
          <input type="email" class="form-control" id="email" name="email" 
                 value="{{ old('email', $obj->email) }}" required>
        </div>

        <div class="col-5">
          <label class="form-label" for="password">{{ trns('password') }}</label>
          <input type="password" class="form-control" id="password" name="password">
          <small class="text-muted">{{ trns('leave_blank_to_keep_current') }}</small>
        </div>

        <div class="col-5">
          <label class="form-label" for="code">{{ trns('code') }}</label>
          <input type="code" class="form-control" value="{{$obj->code}}" disabled readonly id="code" name="code">
          <small class="text-muted">{{ trns('leave_blank_to_keep_current') }}</small>
        </div>

        <label class="form-label" for="image">{{ trns('image') }}</label>
          <input class="form-control" accept="image/*" type="file" id="image" name="image">
          @if($obj->image)
            <div class="mt-2">
              <img src="{{ asset($obj->image) }}" alt="Current Image"
                   class="rounded" width="100">
            </div>
          @endif
        </div>


      <button type="submit" class="btn btn-primary">{{ trns('update') }}</button>
      <a href="{{ route('users.index') }}" class="btn btn-secondary">{{ trns('cancel') }}</a>
      </div>

    </form>
  </div>
</div>
@endsection
