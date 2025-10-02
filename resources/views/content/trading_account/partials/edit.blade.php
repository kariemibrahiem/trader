@extends('layouts/contentNavbarLayout')

@section('title', trns('Edit Trading Account'))

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">
    <a href="{{ route($route.'.index') }}">{{ trns('Trading Accounts') }}</a> /
  </span> {{ trns('Edit Trading Account') }}
</h4>

<div class="card">
  <div class="card-body">
    <form action="{{ route($route.'.update', $obj->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="row m-3">

        {{-- User --}}
        <div class="col-5">
          <label class="form-label" for="user_id">{{ trns('User') }}</label>
          <select class="form-control" id="user_id" name="user_id" required>
            <option value="">{{ trns('Select User') }}</option>
            @foreach($users as $user)
              <option value="{{ $user->id }}" {{ $user->id == old('user_id', $obj->user_id) ? 'selected' : '' }}>
                {{ $user->name }}
              </option>
            @endforeach
          </select>
        </div>

        {{-- Account Name --}}
        <div class="col-5">
          <label class="form-label" for="account_name">{{ trns('Account Name') }}</label>
          <input type="text" class="form-control" id="account_name" name="account_name"
                 value="{{ old('account_name', $obj->account_name) }}" required>
        </div>

        {{-- API Key --}}
        <div class="col-5 mt-3">
          <label class="form-label" for="api_key">{{ trns('API Key') }}</label>
          <input type="text" class="form-control" id="api_key" name="api_key"
                 value="{{ old('api_key', $obj->api_key) }}" required>
        </div>

        {{-- API Secret --}}
        <div class="col-5 mt-3">
          <label class="form-label" for="api_secret">{{ trns('API Secret') }}</label>
          <input type="password" class="form-control" id="api_secret" name="api_secret"
                 value="{{ old('api_secret', $obj->api_secret) }}" required>
        </div>

        {{-- Account Type --}}
        <div class="col-5 mt-3">
          <label class="form-label" for="account_type">{{ trns('Account Type') }}</label>
          <select class="form-control" id="account_type" name="account_type" required>
            <option value="">{{ trns('Select Type') }}</option>
            <option value="demo" {{ old('account_type', $obj->account_type) == 'demo' ? 'selected' : '' }}>
              {{ trns('Demo') }}
            </option>
            <option value="real" {{ old('account_type', $obj->account_type) == 'real' ? 'selected' : '' }}>
              {{ trns('Real') }}
            </option>
          </select>
        </div>

        {{-- Balance --}}
        <div class="col-5 mt-3">
          <label class="form-label" for="balance">{{ trns('Balance') }}</label>
          <input type="number" step="0.01" class="form-control" id="balance" name="balance"
                 value="{{ old('balance', $obj->balance) }}">
        </div>

        {{-- Status --}}
        <div class="col-5 mt-3">
          <label class="form-label" for="status">{{ trns('Status') }}</label>
          <select class="form-control" id="status" name="status">
            <option value=1 {{ old('status', $obj->status) == 'active' ? 'selected' : '' }}>
              {{ trns('Active') }}
            </option>
            <option value=0 {{ old('status', $obj->status) == 'inactive' ? 'selected' : '' }}>
              {{ trns('Inactive') }}
            </option>
          </select>
        </div>

        {{-- Last Sync --}}
        <div class="col-5 mt-3">
          <label class="form-label" for="last_sync">{{ trns('Last Sync') }}</label>
          <input type="datetime-local" class="form-control" id="last_sync" name="last_sync"
                 value="{{ old('last_sync', $obj->last_sync ? \Carbon\Carbon::parse($obj->last_sync)->format('Y-m-d\TH:i') : '') }}">
        </div>

      </div>

      <button type="submit" class="btn btn-primary mt-3">{{ trns('update') }}</button>
      <a href="{{ route($route.'.index') }}" class="btn btn-secondary mt-3">{{ trns('cancel') }}</a>
    </form>
  </div>
</div>
@endsection
