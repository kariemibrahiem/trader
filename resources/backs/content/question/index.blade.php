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
{{--      <button class="btn btn-success" id="bulkStatusUpdate">{{trns("Update_Selected")}}</button>--}}
{{--      <button class="btn btn-danger" id="deleteSelected">{{ trns("Delete_Selected") }}</button>--}}
      <a href="{{ route($route . '.create') }}" class="btn btn-primary">{{ trns('Add_New') }} {{ $route }}</a>
      <a href="{{ route('quizs.index') }}" class="btn btn-success">{{ trns('back') }}</a>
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
        <table class="table table-bordered">
            <thead>
            <tr>
                <th><input type="checkbox" id="select-all"></th>
                <th>{{ trns('title') }}</th>
                <th>{{ trns('quiz_id') }}</th>
                <th>{{ trns('score') }}</th>
                <th>{{ trns('Actions') }}</th>
            </tr>
            </thead>
            <tbody>
            @foreach($questions as $question)
                <tr>
                    <td><input type="checkbox" class="row-checkbox" value="{{ $question->id }}"></td>
                    <td>{{ $question->title }}</td>
                    <td>{{ $question->quiz->title ?? '-' }}</td>
                    <td>{{ $question->score }}</td>
                    <td>
                        @php $user = Auth::guard('admin')->user(); @endphp

                        @if($user && $user->can("questions_edit"))
                            <a href="{{ route($route.'.edit', $question->id) }}"
                               class="btn btn-info btn-sm rounded-pill me-1"
                               title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                        @endif

                        @if($user && $user->can("questions_delete"))
                            <form method="POST" action="{{ route($route.'.destroy', $question->id) }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm rounded-pill"
                                        onclick="return confirm('{{ trns('are_you_sure') }}')"
                                        title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        @endif

                        @if($user && $user->can("questions_read"))
                            <button type="button" class="btn btn-primary btn-sm rounded-pill"
                                    onclick="window.location.href='{{ route('questions.index') }}?quiz_id={{ $question->quiz_id }}'">
                                {{ trns("questions") }}
                            </button>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
  </div>
</div>
@endsection


