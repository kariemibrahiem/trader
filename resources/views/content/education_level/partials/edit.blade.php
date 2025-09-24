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

                {{-- Arabic Name --}}
                <div class="mb-3 col-md-6">
                    <label for="name_ar" class="form-label">{{ trns('Name') }} {{ trns('Arabic') }}</label>
                    <input type="text" 
                           class="form-control @error('name.ar') is-invalid @enderror" 
                           id="name_ar" 
                           name="name[ar]" 
                           value="{{ old('name.ar', $obj->getTranslation('name', 'ar')) }}" 
                           required>
                    @error('name.ar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- English Name --}}
                <div class="mb-3 col-md-6">
                    <label for="name_en" class="form-label">{{ trns('Name') }} {{ trns('English') }}</label>
                    <input type="text" 
                           class="form-control @error('name.en') is-invalid @enderror" 
                           id="name_en" 
                           name="name[en]" 
                           value="{{ old('name.en', $obj->getTranslation('name', 'en')) }}" 
                           required>
                    @error('name.en')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Education System --}}
                <div class="mb-3 col-12">
                    <label for="education_system_id" class="form-label">{{ trns('Education System') }}</label>
                    <select class="form-select @error('education_system_id') is-invalid @enderror" 
                            id="education_system_id" 
                            name="education_system_id" 
                            required>
                        <option value="">{{ trns('Select Education System') }}</option>
                        @foreach($educationSystems as $system)
                            <option value="{{ $system->id }}" 
                                {{ old('education_system_id', $obj->education_system_id) == $system->id ? 'selected' : '' }}>
                                {{ $system->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('education_system_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Arabic Description --}}
                <div class="mb-3 col-md-6">
                    <label for="description_ar" class="form-label">{{ trns('Description') }} {{ trns('Arabic') }}</label>
                    <textarea class="form-control @error('description.ar') is-invalid @enderror" 
                              id="description_ar" 
                              name="description[ar]" 
                              rows="3">{{ old('description.ar', $obj->getTranslation('description', 'ar')) }}</textarea>
                    @error('description.ar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- English Description --}}
                <div class="mb-3 col-md-6">
                    <label for="description_en" class="form-label">{{ trns('Description') }} {{ trns('English') }}</label>
                    <textarea class="form-control @error('description.en') is-invalid @enderror" 
                              id="description_en" 
                              name="description[en]" 
                              rows="3">{{ old('description.en', $obj->getTranslation('description', 'en')) }}</textarea>
                    @error('description.en')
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
