@extends('layouts/contentNavbarLayout')

@section('title', trns('Create Subject'))

@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">
            <a href="{{ route($route . '.index') }}">{{ trns('Subjects') }}</a> /
        </span> {{ trns('Create Subject') }}
    </h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route($route . '.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row m-3">

                    {{-- Name --}}
                    {{-- Arabic Name --}}
                    <div class="mb-3 col-md-6">
                        <label for="name_ar" class="form-label">{{ trns('Name') }} {{ trns('Arabic') }}</label>
                        <input type="text" class="form-control @error('name.ar') is-invalid @enderror" id="name_ar"
                            name="name[ar]" value="{{ old('name.ar') }}" required>
                        @error('name.ar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- English Name --}}
                    <div class="mb-3 col-md-6">
                        <label for="name_en" class="form-label">{{ trns('Name') }} {{ trns('English') }}</label>
                        <input type="text" class="form-control @error('name.en') is-invalid @enderror" id="name_en"
                            name="name[en]" value="{{ old('name.en') }}" required>
                        @error('name.en')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    {{-- Education Level --}}
                    <div class="mb-3 col-md-6">
                        <label for="education_level_id" class="form-label">{{ trns('Education Level') }}</label>
                        <select class="form-select @error('education_level_id') is-invalid @enderror"
                            id="education_level_id" name="education_level_id" required>
                            <option value="">{{ trns('Select Education Level') }}</option>
                            @foreach ($educationLevels as $level)
                                <option value="{{ $level->id }}"
                                    {{ old('education_level_id') == $level->id ? 'selected' : '' }}>
                                    {{ $level->getTranslation('name', app()->getLocale()) }}
                                </option>
                            @endforeach
                        </select>
                        @error('education_level_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Image --}}
                    <div class="mb-3 col-md-6">
                        <label for="image" class="form-label">{{ trns('Image') }}</label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image"
                            name="image" accept="image/*">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- Actions --}}
                <button type="submit" class="btn btn-primary">{{ trns('create') }}</button>
                <a href="{{ route($route . '.index') }}" class="btn btn-secondary">{{ trns('cancel') }}</a>
            </form>
        </div>
    </div>
@endsection
