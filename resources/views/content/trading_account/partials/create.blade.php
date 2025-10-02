@extends('layouts/contentNavbarLayout')

@section('title', trns('Create Trading Account'))

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">
    <a href="{{ route($route.'.index') }}">{{ trns('Trading Accounts') }}</a> /
  </span> {{ trns('Create Trading Account') }}
</h4>

<div class="card">
  <div class="card-body">
    <form action="{{ $storeRoute }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="row m-3">
        
        {{-- User --}}
        <div class="col-md-6 mb-3">
          <label for="user_id" class="form-label">{{ trns('User') }}</label>
          <select name="user_id" id="user_id" class="form-control @error('user_id') is-invalid @enderror">
            <option value="">{{ trns('Choose User') }}</option>
            @foreach($users as $user)
              <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                {{ $user->name }}
              </option>
            @endforeach
          </select>
          @error('user_id')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        {{-- Account Name --}}
        <div class="col-md-6 mb-3">
          <label for="account_name" class="form-label">{{ trns('Account Name') }}</label>
          <input type="text" name="account_name" id="account_name" 
                 class="form-control @error('account_name') is-invalid @enderror" 
                 value="{{ old('account_name') }}">
          @error('account_name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        {{-- Account Type --}}
        <div class="col-md-6 mb-3">
          <label for="account_type" class="form-label">{{ trns('Account Type') }}</label>
          <select name="account_type" id="account_type" class="form-control @error('account_type') is-invalid @enderror">
            <option value="">{{ trns('Choose Account Type') }}</option>
            <option value="demo" {{ old('account_type') == 'demo' ? 'selected' : '' }}>{{ trns('Demo') }}</option>
            <option value="real" {{ old('account_type') == 'real' ? 'selected' : '' }}>{{ trns('Real') }}</option>
          </select>
          @error('account_type')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        {{-- API Key --}}
        <div class="col-md-6 mb-3">
          <label for="api_key" class="form-label">{{ trns('API Key') }}</label>
          <input type="text" name="api_key" id="api_key" 
                 class="form-control @error('api_key') is-invalid @enderror" 
                 value="{{ old('api_key') }}">
          @error('api_key')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        {{-- API Secret --}}
        <div class="col-md-6 mb-3">
          <label for="api_secret" class="form-label">{{ trns('API Secret') }}</label>
          <input type="text" name="api_secret" id="api_secret" 
                 class="form-control @error('api_secret') is-invalid @enderror" 
                 value="{{ old('api_secret') }}">
          @error('api_secret')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        {{-- Balance --}}
        <div class="col-md-6 mb-3">
          <label for="balance" class="form-label">{{ trns('Balance') }}</label>
          <input type="number" step="0.01" name="balance" id="balance" 
                 class="form-control @error('balance') is-invalid @enderror" 
                 value="{{ old('balance') }}">
          @error('balance')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        {{-- Status --}}
        <div class="col-md-12 mb-3">
          <label for="status" class="form-label">{{ trns('Status') }}</label>
          <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
            <option value=1 {{ old('status') == 'active' ? 'selected' : '' }}>{{ trns('Active') }}</option>
            <option value=0 {{ old('status') == 'inactive' ? 'selected' : '' }}>{{ trns('Inactive') }}</option>
          </select>
          @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

      </div>

      <button type="submit" class="btn btn-primary">{{ trns('create') }}</button>
      <a href="{{ route($route.'.index') }}" class="btn btn-secondary">{{ trns('cancel') }}</a>
    </form>
  </div>
</div>
@endsection
