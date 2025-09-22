@extends('layouts/contentNavbarLayout')

@section('title', trns($route))

@section('content')
<h4 class="py-3 mb-4">
    <span class="text-muted fw-light">
        <a href="{{ route('dashboard-analytics') }}">{{ trns('Dashboard') }}</a> /
    </span> {{ trns($route) }}
</h4>

<hr class="my-5" />

<div class="card">
    <h5 class="card-header d-flex justify-content-between align-items-center flex-wrap">
        <div class="d-flex align-items-center mb-2 mb-md-0">
            <span class="me-3 fw-bold">{{ trns($route) }}</span>
        </div>
        <div>
            <button class="btn btn-success" id="bulkStatusUpdate">{{ trns("Update_Selected") }}</button>
            <button class="btn btn-danger" id="deleteSelected">{{ trns("Delete_Selected") }}</button>
            <a href="{{ route($route . ".create") }}" class="btn btn-primary">{{ trns("Add_New") }}</a>
        </div>
    </h5>

    <!-- Delete Selected Modal -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" role="dialog" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ trns('confirm_deletion') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>{{ trns('are_you_sure_you_want_to_delete_selected_items') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ trns('cancel') }}</button>
                    <button type="button" class="btn btn-danger" id="confirm-delete-btn">{{ trns('delete') }}</button>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive text-nowrap">
            <table class="table table-bordered" id="usersTable">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="select-all"></th>
                        <th>{{ trns('Name') }}</th>
                        <th>{{ trns('Email') }}</th>
                        <th>{{ trns('Phone') }}</th>
                        <th>{{ trns('Address') }}</th>
                        <th>{{ trns('Profile Image') }}</th>
                        <th>{{ trns('experince') }}</th>
                        <th>{{ trns('Gender') }}</th>
                        <th>{{ trns('Status') }}</th>
                        <th>{{ trns('Qualification') }}</th>
                        <th>{{ trns('Description') }}</th>
                        <th>{{ trns('Education Level') }}</th>
                        <th>{{ trns('CV') }}</th>
                        <th>{{ trns('Email Verified At') }}</th>
                        <th>{{ trns('Course Type') }}</th>
                        <th>{{ trns('Actions') }}</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function () {
    const table = $('#usersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route($route . ".index") }}',
        columns: [
            {
                data: 'id',
                orderable: false,
                searchable: false,
                render: function(data) {
                    return `<input type="checkbox" class="row-checkbox delete-checkbox" value="${data}">`;
                }
            },
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'phone', name: 'phone' },
            { data: 'address', name: 'address' },
            { data: 'profile_image', name: 'profile_image' },
            { data: 'experince', name: 'experince' },
            { data: 'gender', name: 'gender' },
            { data: 'status', name: 'status' },
            { data: 'qualification', name: 'qualification' },
            { data: 'description', name: 'description' },
            { data: 'education_level_id', name: 'education_level_id' },
            { data: 'cv', name: 'cv' },
            { data: 'email_verified_at', name: 'email_verified_at' },
            { data: 'course_type', name: 'course_type' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[1, "DESC"]],
    });

    // Select all checkbox
    $('#select-all').on('click', function () {
        const isChecked = $(this).is(':checked');
        $('.delete-checkbox').prop('checked', isChecked);
    });

    $(document).on('change', '.delete-checkbox', function() {
        if(!$(this).is(':checked')) {
            $('#select-all').prop('checked', false);
        }
    });

    // Bulk Delete
    $('#deleteSelected').on('click', function () {
        const selected = $('.delete-checkbox:checked').map(function() {
            return $(this).val();
        }).get();

        if(selected.length === 0){
            alert('{{ trns("Please select at least one user.") }}');
            return;
        }

        $('#deleteConfirmModal').modal('show');

        $('#confirm-delete-btn').off('click').on('click', function() {
            $.ajax({
                url: '{{ route($route . ".destroySelected") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    ids: selected
                },
                success: function(response) {
                    if(response.status === 200){
                        toastr.success('{{ trns("deleted_successfully") }}');
                        $('#deleteConfirmModal').modal('hide');
                        $('#select-all').prop('checked', false);
                        $('.delete-checkbox').prop('checked', false);
                        table.ajax.reload();
                    } else {
                        toastr.error('{{ trns("something_went_wrong") }}');
                    }
                },
                error: function() {
                    toastr.error('{{ trns("something_went_wrong") }}');
                    $('#deleteConfirmModal').modal('hide');
                }
            });
        });
    });

    // Bulk Status Update
    $('#bulkStatusUpdate').on('click', function () {
        const selectedIds = $('.delete-checkbox:checked').map(function() { return $(this).val(); }).get();
        if(selectedIds.length === 0){
            alert('{{ trns("Please select at least one user.") }}');
            return;
        }
        $.ajax({
            type: 'POST',
            url: '{{ route($route . ".updateColumnSelected") }}',
            data: { _token: '{{ csrf_token() }}', ids: selectedIds, status: 'Active' },
            success: function(data){
                if(data.status === 200){
                    toastr.success("Updated Successfully");
                    table.ajax.reload();
                } else {
                    toastr.error("Something went wrong");
                }
            },
            error: function(){ toastr.error("AJAX Error"); }
        });
    });

});



 $(document).on('click', '.statusBtn', function() {
            let id = $(this).data('id');

            var val = $(this).is(':checked') ? 1 : 0;

            let ids = [id];

            $.ajax({
                type: 'POST',
                url: '{{ route($route . '.updateColumnSelected') }}',
                data: {
                    "_token": "{{ csrf_token() }}",
                    'ids': ids,
                },
                success: function(data) {
                    if (data.status === 200) {
                        if (val !== 0) {
                            toastr.success('Success', "");
                        } else {
                            toastr.warning('Success', "");
                        }
                    } else {
                        toastr.error('Error', "");
                    }
                },
                error: function() {
                    toastr.error('Error', "{{ trns('something_went_wrong') }}");
                }
            });
        });
</script>
@endpush
