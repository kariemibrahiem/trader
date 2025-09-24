@extends('layouts/contentNavbarLayout')

@section('title', trns('Edit Subject'))

@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">
            <a href="{{ route($route . '.index') }}">{{ trns('Subjects') }}</a> /
        </span> {{ trns('Edit Subject') }}
    </h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route($route . '.update', $obj->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row m-3">

                    {{-- Name --}}
                    {{-- Arabic Name --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="name_ar">{{ trns('Name') }} {{ trns('Arabic') }}</label>
                        <input type="text" class="form-control @error('name.ar') is-invalid @enderror" id="name_ar"
                            name="name[ar]" value="{{ old('name.ar', $obj->getTranslation('name', 'ar')) }}" required>
                        @error('name.ar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- English Name --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="name_en">{{ trns('Name') }} {{ trns('English') }}</label>
                        <input type="text" class="form-control @error('name.en') is-invalid @enderror" id="name_en"
                            name="name[en]" value="{{ old('name.en', $obj->getTranslation('name', 'en')) }}" required>
                        @error('name.en')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    {{-- Education Level --}}
                    <div class="col-md-6 mb-3">
                        <label for="education_level_id" class="form-label">{{ trns('Education Level') }}</label>
                        <select class="form-select @error('education_level_id') is-invalid @enderror"
                            id="education_level_id" name="education_level_id" required>
                            <option value="">{{ trns('Select Education Level') }}</option>
                            @foreach ($educationLevels as $level)
                                <option value="{{ $level->id }}"
                                    {{ old('education_level_id', $obj->education_level_id) == $level->id ? 'selected' : '' }}>
                                    {{ $level->getTranslation('name', app()->getLocale()) }}
                                </option>
                            @endforeach
                        </select>
                        @error('education_level_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Image --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="image">{{ trns('Image') }}</label>
                        <input class="form-control @error('image') is-invalid @enderror" type="file" id="image"
                            name="image" accept="image/*">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if ($obj->image)
                            <div class="mt-2">
                                <img src="{{ asset($obj->image) }}" alt="Current Image" class="rounded border"
                                    width="120">
                            </div>
                        @endif
                    </div>

                </div>

                {{-- Actions --}}
                <button type="submit" class="btn btn-primary">{{ trns('update') }}</button>
                <a href="{{ route($route . '.index') }}" class="btn btn-secondary">{{ trns('cancel') }}</a>
            </form>
        </div>
    </div>
@endsection
