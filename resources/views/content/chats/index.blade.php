@extends('layouts/contentNavbarLayout')

@section('title', trns($route))

@section('content')
<h4 class="py-3 mb-4">
    <span class="text-muted fw-light">
        <a href="{{ route('dashboard-analytics') }}">{{ trns('Dashboard') }}</a> /
    </span> {{ trns($route) }}
</h4>

<style>
    select[name="usersTable_length"] {
        margin-top: 10px;
        margin-bottom: 10px;
    }
    input[type="search"]{
        margin-top: 10px;
        margin-bottom: 10px;
    }


    /* Container for DataTables search */
.dataTables_filter {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 1rem;
}

/* Style the label text "Search:" */
.dataTables_filter label {
  font-weight: 500;
  color: #888;
  font-size: 14px;
  margin: 0;
  display: flex;
  align-items: center;
  gap: 6px;
}

/* Style the search input */
.dataTables_filter input[type="search"] {
  font-family: inherit;
  font-size: 14px;
  padding: 6px 10px;
  border-radius: 6px;
  border: 1px solid #ccc;
  background-color: #fff;
  transition: all 0.3s ease;
}

/* Hover effect */
.dataTables_filter input[type="search"]:hover {
  border-color: #999;
}

/* Focus effect */
.dataTables_filter input[type="search"]:focus {
  border-color: #38caef;
  box-shadow: 0 0 5px rgba(56, 202, 239, 0.4);
  outline: none;
}

    
</style>

<hr class="my-5" />

<!-- Card -->
<div class="card">
  <h5 class="card-header d-flex justify-content-between align-items-center flex-wrap">
    <div class="d-flex align-items-center mb-2 mb-md-0">
      <span class="me-3 fw-bold">{{ trns($route) }}</span>
      <ul class="list-unstyled users-list m-0 avatar-group d-flex align-items-center">
        <li class="avatar avatar-xs pull-up me-1">
          <img src="{{ asset('assets/img/avatars/5.png') }}" class="rounded-circle">
        </li>
        <li class="avatar avatar-xs pull-up me-1">
          <img src="{{ asset('assets/img/avatars/6.png') }}" class="rounded-circle">
        </li>
        <li class="avatar avatar-xs pull-up me-1">
          <img src="{{ asset('assets/img/avatars/7.png') }}" class="rounded-circle">
        </li>
      </ul>
    </div>
        <div>
      
      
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
            <th>{{ trns('firstParticipate') }}</th>
            <th>{{ trns('secondParticipate') }}</th>
            <th>{{ trns('created_at') }}</th>
            <th>{{ trns('details') }}</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<!-- DataTables CSS/JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

<!-- Toastr -->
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
            { data: 'from_user', name: 'from_user' },
            { data: 'to_user', name: 'to_user' },
            { data: 'created_at', name: 'created_at' },
            { data: 'details', name: 'details', orderable: false, searchable: false }
        ],
        order: [[2, "desc"]],
        language: {
            sZeroRecords: "No records found",
            sProcessing: "Processing...",
            sSearch: "Search:",
            oPaginate: {
                sPrevious: "Previous",
                sNext: "Next"
            }
        }
    });
});

    
</script>



@endpush
