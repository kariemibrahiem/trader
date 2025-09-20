@extends('layouts/contentNavbarLayout')

@section('title', trns('Create Order'))

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">
    <a href="{{ route($route.'.index') }}">{{ trns('Orders') }}</a> /
  </span> {{ trns('Create Order') }}
</h4>

<div class="card">
  <div class="card-body">
    <form action="{{ route($route.'.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="row m-3">

        {{-- Student --}}
        <div class="col-md-6 mb-3">
          <label for="student_id" class="form-label">{{ trns('Student') }}</label>
          <select name="student_id" id="student_id" class="form-control @error('student_id') is-invalid @enderror" required>
            <option value="">{{ trns('Select Student') }}</option>
            @foreach($students as $student)
              <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                {{ $student->name }}
              </option>
            @endforeach
          </select>
          @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Amount --}}
        <div class="col-md-6 mb-3">
          <label for="amount" class="form-label">{{ trns('Amount') }}</label>
          <input type="number" step="0.01" name="amount" id="amount" 
                 class="form-control @error('amount') is-invalid @enderror"
                 value="{{ old('amount') }}" required>
          @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Paymob Order ID --}}
        <div class="col-md-6 mb-3">
          <label for="paymob_order_id" class="form-label">{{ trns('Paymob Order ID') }}</label>
          <input type="text" name="paymob_order_id" id="paymob_order_id" 
                 class="form-control @error('paymob_order_id') is-invalid @enderror"
                 value="{{ old('paymob_order_id') }}">
          @error('paymob_order_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Transaction ID --}}
        <div class="col-md-6 mb-3">
          <label for="transaction_id" class="form-label">{{ trns('Transaction ID') }}</label>
          <input type="text" name="transaction_id" id="transaction_id" 
                 class="form-control @error('transaction_id') is-invalid @enderror"
                 value="{{ old('transaction_id') }}">
          @error('transaction_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Status --}}
        <div class="col-md-6 mb-3">
          <label for="status" class="form-label">{{ trns('Status') }}</label>
          <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
            <option value="">{{ trns('Select Status') }}</option>
            @foreach(\App\Enums\PaymentStatusEnums::cases() as $status)
              <option value="{{ $status->value }}" {{ old('status') == $status->value ? 'selected' : '' }}>
                {{ trns($status->name) }}
              </option>
            @endforeach
          </select>
          @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

      </div>

      <button type="submit" class="btn btn-primary">{{ trns('create') }}</button>
      <a href="{{ route($route.'.index') }}" class="btn btn-secondary">{{ trns('cancel') }}</a>
    </form>
  </div>
</div>
@endsection
