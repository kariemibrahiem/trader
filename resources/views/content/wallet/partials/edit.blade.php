@extends('layouts/contentNavbarLayout')

@section('title', trns('Edit Wallet'))

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">
    <a href="{{ route($route.'.index') }}">{{ trns('Wallets') }}</a> /
  </span> {{ trns('Edit Wallet') }}
</h4>

<div class="card">
  <div class="card-body">
    <form action="{{ route($route.'.update', $obj->id) }}" method="POST">
      @csrf
      @method('PUT')
      <div class="row g-3">

        <div class="col-md-6">
          <label class="form-label" for="user_id">{{ trns('User') }}</label>
          <select name="user_id" id="user_id" class="form-select" required>
            <option value="">{{ trns('Select User') }}</option>
            @foreach($users as $user)
              <option value="{{ $user->id }}" {{ old('user_id', $obj->user_id) == $user->id ? 'selected' : '' }}>
                {{ $user->name }}
              </option>
            @endforeach
          </select>
          @error('user_id')
            <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label class="form-label" for="currency">{{ trns('Currency') }}</label>
          <input type="text" class="form-control" id="currency" name="currency" value="{{ old('currency', $obj->currency) }}" required>
          @error('currency')
            <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label class="form-label" for="balance">{{ trns('Balance') }}</label>
          <input type="number" step="0.01" class="form-control" id="balance" name="balance" value="{{ old('balance', $obj->balance) }}" required>
          @error('balance')
            <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label class="form-label" for="status">{{ trns('Status') }}</label>
          <select name="status" id="status" class="form-select" required>
            <option value=1 {{ old('status', $obj->status) == 'active' ? 'selected' : '' }}>{{ trns('Active') }}</option>
            <option value=0 {{ old('status', $obj->status) == 'inactive' ? 'selected' : '' }}>{{ trns('Inactive') }}</option>
          </select>
          @error('status')
            <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
        </div>

      </div>

      <div class="mt-4">
        <button type="submit" class="btn btn-primary">{{ trns('Update') }}</button>
        <a href="{{ route($route.'.index') }}" class="btn btn-secondary">{{ trns('Cancel') }}</a>
      </div>
    </form>
  </div>
</div>
@endsection
