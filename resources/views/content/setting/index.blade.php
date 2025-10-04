{{-- @extends('layouts/contentNavbarLayout')

@section('title', trns($route))

@section('content')
<h4 class="py-3 mb-4">
    <span class="text-muted fw-light">
        <a href="{{ route('dashboard-analytics') }}">{{ trns('Dashboard') }}</a> /
    </span> {{ trns($route) }}
</h4>

<div class="card">
    <div class="card-body">
        <div class="row">
            <form id="updateForm" class="updateForm" enctype="multipart/form-data">
                @csrf
                @method('PUT') <!-- important for update -->

                <div class="row">
                    <!-- Cancel days -->
                    <div class="col-4">
                        <div class="form-group">
                            <label for="site_name" class="form-control-label">{{ trns('site_name') }}</label>
                            <input type="string" class="form-control" placeholder="the site title" name="site_name"
                                id="site_name" min="1"
                                value="{{ old('site_name', $settings['site_name'] ?? '') }}">
                        </div>
                    </div>

                    <!-- Loyalty points -->
                    <div class="col-4">
                        <div class="form-group">
                            <label for="vat_value" class="form-control-label">{{ trns('vat_value') }}</label>
                            <input type="number" class="form-control" min="1" name="vat_value"
                                id="vat_value" value="{{ $settings['vat_value'] ?? '' }}">
                        </div>
                    </div>

                    <!-- Point value -->
                    <div class="col-4">
                        <div class="form-group">
                            <label for="phone" class="form-control-label">{{ trns('phone') }}</label>
                            <input type="number" class="form-control" min="1" name="phone"
                                id="phone" value="{{ $settings['phone'] ?? '' }}">
                        </div>
                    </div>

                    <!-- Double trip discount -->
                    <div class="col-4">
                        <div class="form-group">
                            <label for="email"
                                class="form-control-label">{{ trns('email') }}</label>
                            <input type="email" class="form-control" min="1" name="email"
                                id="email" value="{{ $settings['email'] ?? '' }}">
                        </div>
                    </div>
                   
                   
                    <!-- Double trip discount -->
                    <div class="col-4">
                        <div class="form-group">
                            <label for="max_capital"
                                class="form-control-label">{{ trns('max_capital') }}</label>
                            <input type="number" class="form-control" min="1" name="max_capital"
                                id="max_capital" value="{{ $settings['max_capital'] ?? '' }}">
                        </div>
                    </div>
                    
                    <!-- Double trip discount -->
                    <div class="col-4">
                        <div class="form-group">
                            <label for="min_capital"
                                class="form-control-label">{{ trns('min_capital') }}</label>
                            <input type="number" class="form-control" min="1" name="min_capital"
                                id="min_capital" value="{{ $settings['min_capital'] ?? '' }}">
                        </div>
                    </div>
                    
                    <!-- Double trip discount -->
                    <div class="col-4">
                        <div class="form-group">
                            <label for="max_grid"
                                class="form-control-label">{{ trns('max_grid') }}</label>
                            <input type="number" class="form-control" min="1" name="max_grid"
                                id="max_grid" value="{{ $settings['max_grid'] ?? '' }}">
                        </div>
                    </div>
                    
                    <!-- Double trip discount -->
                    <div class="col-4">
                        <div class="form-group">
                            <label for="min_grid"
                                class="form-control-label">{{ trns('min_grid') }}</label>
                            <input type="number" class="form-control" min="1" name="min_grid"
                                id="min_grid" value="{{ $settings['min_grid'] ?? '' }}">
                        </div>
                    </div>
                    
                    <!-- Double trip discount -->
                    <div class="col-4">
                        <div class="form-group">
                            <label for="max_sprade"
                                class="form-control-label">{{ trns('max_sprade') }}</label>
                            <input type="number" class="form-control" min="1" name="max_sprade"
                                id="max_sprade" value="{{ $settings['max_sprade'] ?? '' }}">
                        </div>
                    </div>
                    
                    <!-- Double trip discount -->
                    <div class="col-4">
                        <div class="form-group">
                            <label for="min_sprade"
                                class="form-control-label">{{ trns('min_sprade') }}</label>
                            <input type="number" class="form-control" min="1" name="min_sprade"
                                id="min_sprade" value="{{ $settings['min_sprade'] ?? '' }}">
                        </div>
                    </div>
                    
                    <!-- Double trip discount -->
                    <div class="col-4">
                        <div class="form-group">
                            <label for="bot_api"
                                class="form-control-label">{{ trns('bot_api') }}</label>
                            <input type="number" class="form-control" min="1" name="bot_api"
                                id="bot_api" value="{{ $settings['bot_api'] ?? '' }}">
                        </div>
                    </div>


                     

                   
                    <!-- File uploads -->
                    <div class="col-6">
                        <div class="form-group">
                            <label for="logo" class="form-control-label">{{ trns('logo') }}</label>
                            <input type="file" class="form-control" name="logo" id="logo"
                                data-default-file="{{ getFile(asset($settings['logo'] ?? '')) }}">
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-group">
                            <label for="favicon" class="form-control-label">{{ trns('favicon') }}</label>
                            <input type="file" class="form-control" name="favicon" id="favicon"
                                data-default-file="{{ getFile(asset($settings['favicon'] ?? '')) }}">
                        </div>
                    </div>


                    <div class="col-12">
                        <div class="form-group">
                            <h4 for="lat" class="form-control-label" style="display:block">
                                {{ trns('association_location_on_the_map') }}</h4>
                            <label for="lat"
                                class="form-control-label">{{ trns('Select from the map and automatically determine the latitude and longitude') }}</label>
                            <div id="map" style="height: 400px;"></div>
                        </div>
                    </div>
                    
                    <!-- Double trip discount -->
                    <div class="col-4">
                        <div class="form-group">
                            <label for="lat"
                                class="form-control-label">{{ trns('lat') }}</label>
                            <input type="number" class="form-control" min="1" name="lat"
                                id="lat" value="{{ $settings['lat'] ?? '' }}">
                        </div>
                    </div>
                    
                    <!-- Double trip discount -->
                    <div class="col-4">
                        <div class="form-group">
                            <label for="long"
                                class="form-control-label">{{ trns('long') }}</label>
                            <input type="number" class="form-control" min="1" name="long"
                                id="long" value="{{ $settings['long'] ?? '' }}">
                        </div>
                    </div>
              

                    <div class="col-12">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary" id="updateButton">{{ trns('update') }}</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('ajaxCalls')

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-sA+oYy5rjphsyV6qLdX5lFh3ugMQAxTVvD+FA2z6+3Y=" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-oRkS4hJ2kMRSR2J7DHOY7FTh5E3uX9U4I9znKzJxM7E=" crossorigin=""></script>
<script>
$(document).ready(function() {
    // Initialize dropify
    $('.dropify').dropify();

    // Form submission
    $('#updateForm').on('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);

        $.ajax({
            method: "POST",
            url: "{{ route('setting.update') }}",
            data: formData,
            processData: false,
            contentType: false,
            cache: false,
            beforeSend: function() {
                $('#updateButton').html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);
            },
            success: function(data) {
                if (data.status == 200) {
                    toastr.success(data.message);
                    $('#updateButton').html('{{ trns('update') }}').prop('disabled', false);
                }
            },
            error: function(xhr) {
                var errors = xhr.responseJSON.errors;
                $.each(errors, function(key, value) {
                    toastr.error(value);
                });
                $('#updateButton').html('{{ trns('update') }}').prop('disabled', false);
            }
        });
    });

  

    // Initialize map
    function getIconPath(extension) {
        const iconMap = {
            // Microsoft Office
            'xlsx': '{{ asset('svgs/excel.svg') }}',
            'xls': '{{ asset('svgs/excel.svg') }}',
            'docx': '{{ asset('svgs/word.svg') }}',
            'doc': '{{ asset('svgs/word.svg') }}',

            // PDF
            'pdf': '{{ asset('svgs/pdf.svg') }}',


            // Default fallback
            'default': '{{ asset('svgs/file.svg') }}'
        };

        return iconMap[extension] || iconMap['default'];
    }
    var map = L.map('map').setView([{{ $settings['lat'] ?? '30.0444' }}, {{ $settings['long'] ?? '31.2357' }}], 13);
    const map = L.map('map').setView([24.7136, 46.6753], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        const marker = L.marker([24.7136, 46.6753], {
                draggable: true
            }).addTo(map)
            .bindPopup('Drag me to set location')
            .openPopup();

        marker.on('dragend', function(e) {
            const {
                lat,
                lng
            } = e.target.getLatLng();
            $('#lat').val(lat.toFixed(6));
            $('#long').val(lng.toFixed(6));
        });

        map.on('click', function(e) {
            const {
                lat,
                lng
            } = e.latlng;
            marker.setLatLng([lat, lng]);
            $('#lat').val(lat.toFixed(6));
            $('#long').val(lng.toFixed(6));
        });

        @if (isset($locations))
            @foreach ($locations as $location)
                L.marker([{{ $location->lat }}, {{ $location->lng }}])
                    .addTo(map)
                    .bindPopup('<b>{{ $location->name }}</b><br>{{ $location->description }}');
            @endforeach
        @endif


        // Update marker position when lat/long inputs change
        function updateMarkerPosition() {
            let lat = parseFloat($("#lat").val());
            let long = parseFloat($("#long").val());

            if (!isNaN(lat) && !isNaN(long)) {
                marker.setLatLng([lat, long]);
                map.panTo([lat, long]);
            }
        }

        // Listen for input changes on both fields
        $("#lat, #long").on("input", updateMarkerPosition);
});
</script>
@endsection
 --}}































@extends('layouts/contentNavbarLayout')

@section('title', trns($route))

@section('content')
<h4 class="py-3 mb-4">
    <span class="text-muted fw-light">
        <a href="{{ route('dashboard-analytics') }}">{{ trns('Dashboard') }}</a> /
    </span> {{ trns($route) }}
</h4>

<div class="card">
    <div class="card-body">
        <div class="row">
            <form id="updateForm" action="{{ route("settings.store") }}" class="updateForm" enctype="multipart/form-data">
                @csrf
                @method('POST')

                <div class="row">
                    <!-- site_name -->
                    <div class="col-3">
                        <div class="form-group">
                            <label for="site_name" class="form-control-label">{{ trns('site_name') }}</label>
                            <input type="text" class="form-control" placeholder="the site title" 
                                name="site_name" id="site_name"
                                value="{{ old('site_name', $settings['site_name'] ?? '') }}">
                        </div>
                    </div>

                    {{-- <!-- vat_value -->
                    <div class="col-3">
                        <div class="form-group">
                            <label for="vat_value" class="form-control-label">{{ trns('vat_value') }}</label>
                            <input type="number" class="form-control" min="1" name="vat_value" id="vat_value"
                                value="{{ old('vat_value', $settings['vat_value'] ?? '') }}">
                        </div>
                    </div> --}}

                    <!-- phone -->
                    <div class="col-3">
                        <div class="form-group">
                            <label for="phone" class="form-control-label">{{ trns('phone') }}</label>
                            <input type="text" class="form-control" name="phone" id="phone"
                                value="{{ old('phone', $settings['phone'] ?? '') }}">
                        </div>
                    </div>

                    <!-- email -->
                    <div class="col-3">
                        <div class="form-group">
                            <label for="email" class="form-control-label">{{ trns('email') }}</label>
                            <input type="email" class="form-control" name="email" id="email"
                                value="{{ old('email', $settings['email'] ?? '') }}">
                        </div>
                    </div>
{{-- 
                    <!-- max_capital -->
                    <div class="col-6">
                        <div class="form-group">
                            <label for="max_capital" class="form-control-label">{{ trns('max_capital') }}</label>
                            <input type="number" class="form-control" min="1" name="max_capital" id="max_capital"
                                value="{{ old('max_capital', $settings['max_capital'] ?? '') }}">
                        </div>
                    </div>

                    <!-- min_capital -->
                    <div class="col-6">
                        <div class="form-group">
                            <label for="min_capital" class="form-control-label">{{ trns('min_capital') }}</label>
                            <input type="number" class="form-control" min="1" name="min_capital" id="min_capital"
                                value="{{ old('min_capital', $settings['min_capital'] ?? '') }}">
                        </div>
                    </div>

                    <!-- max_grid -->
                    <div class="col-6">
                        <div class="form-group">
                            <label for="max_grid" class="form-control-label">{{ trns('max_grid') }}</label>
                            <input type="number" class="form-control" min="1" name="max_grid" id="max_grid"
                                value="{{ old('max_grid', $settings['max_grid'] ?? '') }}">
                        </div>
                    </div>

                    <!-- min_grid -->
                    <div class="col-6">
                        <div class="form-group">
                            <label for="min_grid" class="form-control-label">{{ trns('min_grid') }}</label>
                            <input type="number" class="form-control" min="1" name="min_grid" id="min_grid"
                                value="{{ old('min_grid', $settings['min_grid'] ?? '') }}">
                        </div>
                    </div>

                    <!-- max_sprade -->
                    <div class="col-6">
                        <div class="form-group">
                            <label for="max_sprade" class="form-control-label">{{ trns('max_sprade') }}</label>
                            <input type="number" class="form-control" min="1" name="max_sprade" id="max_sprade"
                                value="{{ old('max_sprade', $settings['max_sprade'] ?? '') }}">
                        </div>
                    </div>

                    <!-- min_sprade -->
                    <div class="col-6">
                        <div class="form-group">
                            <label for="min_sprade" class="form-control-label">{{ trns('min_sprade') }}</label>
                            <input type="number" class="form-control" min="1" name="min_sprade" id="min_sprade"
                                value="{{ old('min_sprade', $settings['min_sprade'] ?? '') }}">
                        </div>
                    </div> --}}

                    <!-- bot_api -->
                    <div class="col-12">
                        <div class="form-group">
                            <label for="bot_api" class="form-control-label">{{ trns('bot_api') }}</label>
                            <input type="text" class="form-control" name="bot_api" id="bot_api"
                                value="{{ old('bot_api', $settings['bot_api'] ?? '') }}">
                        </div>
                    </div>

                    <!-- lat -->
                    <div class="col-6">
                        <div class="form-group">
                            <label for="lat" class="form-control-label">{{ trns('lat') }}</label>
                            <input type="text" class="form-control" name="lat" id="lat"
                                value="{{ old('lat', $settings['lat'] ?? '') }}">
                        </div>
                    </div>

                    <!-- long -->
                    <div class="col-6">
                        <div class="form-group">
                            <label for="long" class="form-control-label">{{ trns('long') }}</label>
                            <input type="text" class="form-control" name="long" id="long"
                                value="{{ old('long', $settings['long'] ?? '') }}">
                        </div>
                    </div>

                    <!-- logo -->
                    <div class="col-6">
                        <div class="form-group">
                            <label for="logo" class="form-control-label">{{ trns('logo') }}</label>
                            <input accept="image/*" type="file" class="form-control dropify" name="logo" id="logo"
                                data-default-file="{{ getFile($settings['logo'] ?? '') }}">
                        </div>
                        @if(isset($settings['logo']) && $settings['logo'])
                            <div class="mt-2">
                                <img src="{{ getFile($settings['logo']) }}" alt="Current Logo" class="rounded" width="100">
                            </div>
                        @endif
                    </div>

                    <!-- favicon -->
                    <div class="col-6">
                        <div class="form-group">
                            <label for="favicon" class="form-control-label">{{ trns('favicon') }}</label>
                            <input accept="image/*" type="file" class="form-control dropify" name="favicon" id="favicon"
                                data-default-file="{{ getFile($settings['favicon'] ?? '') }}">
                        </div>
                        @if(isset($settings['favicon']) && $settings['favicon'])
                            <div class="mt-2">
                                <img src="{{ getFile($settings['favicon']) }}" alt="Current Favicon" class="rounded" width="100">
                            </div>
                        @endif
                    </div>

                    <div class="col-12">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary" id="updateButton">{{ trns('update') }}</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function () {
    console.log("test2");

    $('#updateForm').on('submit', function (event) {
        event.preventDefault();

        var formData = new FormData(this);

        $.ajax({
            method: "POST",
            url: "{{ route('settings.store') }}",
            data: formData,
            processData: false,
            contentType: false,
            cache: false,
            beforeSend: function () {
                $('#updateButton').html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);
            },
            success: function (data) {
                if(data.status == 200){
                    toastr.success(data.message);
                    window.location.reload();
                }else{
                    toastr.error(data.message);
                }
            },
            error: function (xhr) {
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    $.each(xhr.responseJSON.errors, function (key, value) {
                        toastr.error(value);
                    });
                } else {
                    toastr.error("Something went wrong");
                }
                $('#updateButton').html('{{ trns('update') }}').prop('disabled', false);
            }
        });
    });
});
</script>
@endsection
