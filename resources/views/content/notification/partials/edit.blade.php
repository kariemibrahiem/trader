@extends('layouts/contentNavbarLayout')

@section('title', trns('Edit Admin'))

@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet" />

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">
    <a href="{{ route($route.'.index') }}">{{ trns('Users') }}</a> /
  </span> {{ trns('Edit Admin') }}
</h4>

<div class="card">
  <div class="card-body">
    <form action="{{ route($route.'.update', $obj->id) }}" method="POST" id="notificationForm" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="row m-3">

        {{-- title --}}
        <div class="mb-3 col-md-6">
          <label for="title" class="form-label">{{ trns('title') }} <span class="text-danger">*</span></label>
          <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                 value="{{ old('title', $obj->title) }}" required />
          @error('title')
            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
          @enderror
        </div>

        {{-- message --}}
        <div class="mb-3 col-md-6">
          <label for="message" class="form-label">{{ trns('message') }} <span class="text-danger">*</span></label>
          <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" required>{{ old('message', $obj->message) }}</textarea>
          @error('message')
            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
          @enderror
        </div>

        {{-- model --}}
        <div class="mb-3 col-md-6">
          <label for="model" class="form-label">{{ trns('model') }} <span class="text-danger">*</span></label>
          <select class="form-select select2 @error('model') is-invalid @enderror" id="modelType" name="model" required>
            <option value="">{{ trns('select_model') }}</option>
            @foreach($models as $model)
              <option value="{{ $model }}" {{ old('model', $selectedModel ?? '') == $model ? 'selected' : '' }}>
                {{ class_basename($model) }}
              </option>
            @endforeach
          </select>
          @error('model')
            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
          @enderror
        </div>

        {{-- model_ids --}}
        <div class="mb-3 col-md-6">
          <label for="model_ids" class="form-label">{{ trns('model_name') }} <span class="text-danger">*</span></label>
          <select class="form-select select2 @error('model_ids') is-invalid @enderror" id="model_ids" name="model_ids[]" multiple required>
              @foreach($modelInstances as $instance)
                <option value="{{ $instance->id }}"
                    {{ in_array($instance->id, old('model_ids', $selectedInstances ?? [])) ? 'selected' : '' }}>
                    {{ $instance->name }}
                </option>
              @endforeach
          </select>
          @error('model_ids')
            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
          @enderror
        </div>



      </div>

      <button type="submit" class="btn btn-primary">{{ trns('update') }}</button>
      <a href="{{ route($route.'.index') }}" class="btn btn-secondary">{{ trns('cancel') }}</a>
    </form>
  </div>
</div>

<script>
$(document).ready(function() {
    $(".select2").select2({
        placeholder: "{{ trns('select_model_name') }}"
    });

    // Load model instances on model change
    $('#modelType').on('change', function() {
        const modelSelect = $(this).val();
        if(!modelSelect) return;

        $.ajax({
            url: '{{ route("notifications.getModelInstances") }}',
            type: 'POST',
            data: {
                model_type: modelSelect,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                const modelIdsSelect = $('#model_ids');
                modelIdsSelect.empty();
                response.forEach(function(instance) {
                    const option = new Option(instance.name, instance.id, false, false);
                    modelIdsSelect.append(option);
                });
                modelIdsSelect.trigger('change');
            },
            error: function(xhr) {
                console.error('Error fetching model instances:', xhr);
            }
        });
    });

    // Optional: AJAX form submission like create
    $(document).on("submit", "#notificationForm", function(e){
        e.preventDefault();
        const form = $(this);
        form.find('button[type="submit"]').prop('disabled', true);

        $.ajax({
            url: form.attr('action'),
            method: form.attr('method'),
            data: new FormData(this),
            processData: false,
            contentType: false,
            success: function(response) {
                toastr.success("{{ trns('Notification updated successfully') }}");
                window.location.href = "{{ route($route.'.index') }}";
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    Object.keys(errors).forEach(function(key) {
                        const input = form.find(`[name="${key}"]`);
                        input.addClass('is-invalid');
                        if (input.next('.invalid-feedback').length === 0) {
                            input.after(`<span class="invalid-feedback" role="alert"><strong>${errors[key][0]}</strong></span>`);
                        } else {
                            input.next('.invalid-feedback').html(`<strong>${errors[key][0]}</strong></span>`);
                        }
                    });
                } else {
                    toastr.error("{{ trns('An error occurred. Please try again.') }}");
                }
                form.find('button[type="submit"]').prop('disabled', false);
            }
        });
    });
});
</script>
@endsection
