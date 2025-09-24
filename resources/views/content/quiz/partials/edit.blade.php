@extends('layouts/contentNavbarLayout')

@section('title', trns('Edit Quiz'))

@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">
            <a href="{{ route($route . '.index') }}">{{ trns('Quizzes') }}</a> /
        </span> {{ trns('Edit Quiz') }}
    </h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ $updateRoute }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row m-3">

                    {{-- Title Arabic --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="title_ar">{{ trns('Title') }} ({{ trns('Arabic') }})</label>
                        <input type="text" class="form-control @error('title.ar') is-invalid @enderror" id="title_ar"
                            name="title[ar]" value="{{ old('title.ar', $obj->getTranslation('title', 'ar')) }}" required>
                        @error('title.ar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Title English --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="title_en">{{ trns('Title') }} ({{ trns('English') }})</label>
                        <input type="text" class="form-control @error('title.en') is-invalid @enderror" id="title_en"
                            name="title[en]" value="{{ old('title.en', $obj->getTranslation('title', 'en')) }}" required>
                        @error('title.en')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    {{-- Teacher --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="teacher_id">{{ trns('Teacher') }}</label>
                        <select class="form-select @error('teacher_id') is-invalid @enderror" id="teacher_id"
                            name="teacher_id" required>
                            <option value="">{{ trns('Select Teacher') }}</option>
                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}"
                                    {{ old('teacher_id', $obj->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('teacher_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Subject --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="subject_id">{{ trns('Subject') }}</label>
                        <select class="form-select @error('subject_id') is-invalid @enderror" id="subject_id"
                            name="subject_id" required>
                            <option value="">{{ trns('Select Subject') }}</option>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->id }}"
                                    {{ old('subject_id', $obj->subject_id) == $subject->id ? 'selected' : '' }}>
                                    {{ $subject->getTranslation('name', app()->getLocale()) }}
                                </option>
                            @endforeach
                        </select>
                        @error('subject_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Education Level --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="education_level_id">{{ trns('Education Level') }}</label>
                        <select class="form-select @error('education_level_id') is-invalid @enderror"
                            id="education_level_id" name="education_level_id" required>
                            <option value="">{{ trns('Select Level') }}</option>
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

                    {{-- Academic Year --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="academic_year">{{ trns('Academic Year') }}</label>
                        <select class="form-select @error('academic_year') is-invalid @enderror" id="academic_year"
                            name="academic_year" required>
                            <option value="">{{ trns('Select Year') }}</option>
                            @php
                                $currentYear = now()->year;
                                $selectedYear = old('academic_year', $obj->academic_year ?? '');
                            @endphp
                            @for ($year = $currentYear; $year <= $currentYear + 5; $year++)
                                <option value="{{ $year }}"
                                    {{ (string) $selectedYear === (string) $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endfor
                        </select>
                        @error('academic_year')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Date --}}
                    <div class="col-12 mb-3">
                        <label class="form-label" for="date">{{ trns('Quiz_Date') }}</label>
                        <input value="{{ old('date', $obj->date) }}" type="date"
                            class="form-control @error('date') is-invalid @enderror" id="date" name="date" required>
                        @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Start Time --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="start_time">{{ trns('Start Time') }}</label>
                        <input type="time" class="form-control @error('start_time') is-invalid @enderror" id="start_time"
                            name="start_time" value="{{ old('start_time', $obj->start_time) }}" required>
                        @error('start_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- End Time --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="end_time">{{ trns('End Time') }}</label>
                        <input type="time" class="form-control @error('end_time') is-invalid @enderror" id="end_time"
                            name="end_time" value="{{ old('end_time', $obj->end_time) }}" required>
                        @error('end_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Time Limit --}}
                    <div class="col-md-12 mb-3">
                        <label class="form-label" for="time_limit">{{ trns('Time Limit (Minutes)') }}</label>
                        <input type="number" class="form-control @error('time_limit') is-invalid @enderror" id="time_limit"
                            name="time_limit" value="{{ old('time_limit', $obj->time_limit) }}" required>
                        @error('time_limit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>



                </div>

                <button type="submit" class="btn btn-primary">{{ trns('Update') }}</button>
                <a href="{{ route($route . '.index') }}" class="btn btn-secondary">{{ trns('Cancel') }}</a>
            </form>
        </div>
    </div>
@endsection
