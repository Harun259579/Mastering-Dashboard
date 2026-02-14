@extends('backend.app')

@section('title', 'Content Page')

@push('styles')
<link href="{{asset('backend/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('backend/libs/datatables.net-buttons-bs5/css/buttons.bootstrap5.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('backend/libs/datatables.net-keytable-bs5/css/keyTable.bootstrap5.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('backend/libs/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('backend/libs/datatables.net-select-bs5/css/select.bootstrap5.min.css')}}" rel="stylesheet" type="text/css" />
@endpush


@section('content')
<div class="container-fluid">

    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h4 class="fs-18 fw-semibold m-0">Request A Story Page</h4>
        </div>

        <div class="text-end">
            <ol class="breadcrumb m-0 py-0">
                <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                <li class="breadcrumb-item active">Data Tables</li>
            </ol>
        </div>
    </div>

    <!-- Datatables  -->
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header d-flex justify-content-between">
                    <h5 class="card-title mb-0">Request Page</h5>
                   
                </div>


                <div class="card-body">
                    <table id="datatable" class="table table-bordered dt-responsive table-responsive nowrap">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Clild Name</th>
                                <th>Age Range</th>
                                <th>Pet Name</th>
                                <th>Story Tone</th>
                                <th>Visibility</th>
                                <th class="text-center">Request Status</th>
                                <th class="text-center">Payment Status</th>
                                <!-- <th>Action</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($requests as $key => $request)
                            <tr>
                                <td>{{ $key + 1 }}</td>

                                <td>{{ $request->user_name }}</td>

                                <td>{{ $request->age_range }}</td>

                                <td>{{ $request->pet_name }}</td>

                                <td>{{ $request->story_tone }}</td>

                                <td>{{ $request->visibility }}</td>

                                <td class="text-center">
                                    @if ($request->status === 'approved')
                                    <span class="badge bg-success">
                                        <i class="mdi mdi-check-circle me-1"></i> Approved
                                    </span>
                                    @else
                                    <div class="form-check form-switch d-inline-block">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            onclick="showStatusChangeAlert({{ $request->id }}, this)">
                                    </div>
                                    @endif
                                </td>




                                <td class="text-center">
                                    @if ($request->payment_status === 'paid')
                                    <span class="badge bg-success">
                                        <i class="mdi mdi-check-circle me-1"></i> Paid
                                    </span>
                                    @else
                                    <span class="badge bg-danger">
                                        <i class="mdi mdi-alert-circle me-1"></i> Unpaid
                                    </span>
                                    @endif
                                </td>



                                <!-- <td>
                                    <div class="d-flex gap-2">
                                        <a href=""
                                            class="btn btn-sm btn-primary ">
                                            Edit
                                        </a>

                                        <form action="" class="delete-form"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td> -->
                            </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- <script>
    $(function() {
        $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('category.index') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'image',
                    name: 'image',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'title',
                    name: 'title'
                },
                {
                    data: 'status',
                    name: 'status',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                },
            ]
        });
    });
</script> -->

<script>
    function showStatusChangeAlert(id, el) {
        Swal.fire({
            title: 'Approve this request?',
            text: 'This action cannot be undone!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, approve'
        }).then((result) => {
            if (result.isConfirmed) {
                statusChange(id);
            } else {
                el.checked = false;
            }
        });
    }

    function statusChange(id) {
        let url = "{{ route('request.content.status', ':id') }}";
        url = url.replace(':id', id);

        $.get(url, function(resp) {
            Swal.fire({
                icon: 'success',
                title: resp.message,
                timer: 1500,
                showConfirmButton: false
            });

            location.reload(); // Approved badge show হবে
        });
    }
</script>


@endpush