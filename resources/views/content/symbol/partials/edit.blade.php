@extends('layouts/contentNavbarLayout')

@section('title', trns('Edit Symbol'))

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">
    <a href="{{ route($route.'.index') }}">{{ trns('Symbols') }}</a> /
  </span> {{ trns('Edit Symbol') }}
</h4>

<div class="card">
  <div class="card-body">
    <form action="{{ route($route.'.update', $obj->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="row g-3 mb-3">

        <!-- Name -->
        <div class="col-md-6">
          <label for="name" class="form-label">{{ trns('Name') }}</label>
          <input type="text" class="form-control @error('name') is-invalid @enderror" 
                 id="name" name="name" value="{{ old('name', $obj->name) }}" required>
          @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Code -->
        <div class="col-md-6">
          <label for="code" class="form-label">{{ trns('Code') }}</label>
          <input type="text" class="form-control @error('code') is-invalid @enderror" 
                 id="code" name="code" value="{{ old('code', $obj->code) }}" required>
          @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Type -->
        <div class="col-md-6">
          <label for="type" class="form-label">{{ trns('Type') }}</label>
          <input type="text" class="form-control @error('type') is-invalid @enderror" 
                 id="type" name="type" value="{{ old('type', $obj->type) }}" required>
          @error('type')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Status -->
        <div class="col-md-6">
          <label for="status" class="form-label">{{ trns('Status') }}</label>
          <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
            <option value="1" {{ old('status', $obj->status) == '1' ? 'selected' : '' }}>{{ trns('Active') }}</option>
            <option value="0" {{ old('status', $obj->status) == '0' ? 'selected' : '' }}>{{ trns('Inactive') }}</option>
          </select>
          @error('status')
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
