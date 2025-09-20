@extends('layouts/contentNavbarLayout')

@section('title', trns('Edit Education Level'))

@section('content')
<h4 class="py-3 mb-4">
    <span class="text-muted fw-light">
        <a href="{{ route($route.'.index') }}">{{ trns('Education Levels') }}</a> /
    </span> {{ trns('Edit Education Level') }}
</h4>

<div class="card">
    <div class="card-body">
        <form action="{{ $updateRoute }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row m-3">

                <div class="mb-3 col-md-6">
                    <label for="name" class="form-label">{{ trns('Name') }}</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $obj->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 col-md-6">
                    <label for="education_system_id" class="form-label">{{ trns('Education System') }}</label>
                    <select class="form-select @error('education_system_id') is-invalid @enderror" id="education_system_id" name="education_system_id" required>
                        <option value="">{{ trns('Select Education System') }}</option>
                        @foreach($educationSystems as $system)
                            <option value="{{ $system->id }}" {{ old('education_system_id', $obj->education_system_id) == $system->id ? 'selected' : '' }}>
                                {{ $system->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('education_system_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 col-md-12">
                    <label for="description" class="form-label">{{ trns('Description') }}</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $obj->description) }}</textarea>
                    @error('description')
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
