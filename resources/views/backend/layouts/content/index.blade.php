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
            <h4 class="fs-18 fw-semibold m-0">Contents</h4>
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
                    <h5 class="card-title mb-0">Content Page</h5>
                    <a href="{{ route('admin.content.create') }}" class="btn btn-primary">
                        Add New
                    </a>
                </div>


                <div class="card-body">
                    <table id="datatable" class="table table-bordered dt-responsive table-responsive nowrap">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Content Image</th>
                                <th>Content Name</th>
                                <th>Category Category</th>
                                <th>Audio</th>
                                <th class="text-center">Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($contents as $key => $content)
                            <tr>
                                <td>{{ $key + 1 }}</td>

                                <td>
                                    @if($content->cover_url)
                                    <img src="{{ asset($content->cover_url) }}"
                                        width="50" height="50" class="rounded">
                                    @else
                                    <span class="text-muted">No Image</span>
                                    @endif
                                </td>

                                <td>{{ $content->name }}</td>

                                <td>{{ $content->category->name }}</td>
                                <td>
                                    @if($content->audio)
                                    <audio controls style="width: 150px; height: 30px;">
                                        <source src="{{ asset($content->audio) }}" type="audio/mpeg">
                                        Your browser does not support the audio element.
                                    </audio>
                                    @else
                                    No audio available
                                    @endif
                                </td>



                                <td>
                                    <div class="d-flex justify-content-center align-items-center">
                                        <div class="form-check form-switch m-0">
                                            <input class="form-check-input"
                                                type="checkbox"
                                                {{ $content->status == 'active' ? 'checked' : '' }}
                                                onclick="showStatusChangeAlert({{ $content->id }}, this)">
                                        </div>
                                    </div>
                                </td>


                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.content.edit', $content->id)}}"
                                            class="btn btn-sm btn-primary ">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.content.delete', $content->id)}}" class="delete-form"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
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
            title: 'Are you sure?',
            text: 'You want to change status?',
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: 'Yes'
        }).then((result) => {
            if (result.isConfirmed) {
                statusChange(id);
            } else {
                el.checked = !el.checked;
            }
        });
    }

    function statusChange(id) {
        let url = "{{ route('admin.content.status', ':id') }}";
        url = url.replace(':id', id);

        $.get(url, function(resp) {
            Swal.fire({
                icon: 'success',
                title: resp.message,
                timer: 1200,
                showConfirmButton: false
            });

            // ✅ simple reload
            setTimeout(() => {
                location.reload();
            }, 1200);
        });
    }
</script>


@endpush