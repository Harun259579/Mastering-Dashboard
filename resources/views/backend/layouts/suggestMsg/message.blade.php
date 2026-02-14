@extends('backend.app')

@section('title', 'All Messages')

@section('content')
<div class="container-fluid mt-4">
    <h3>Contact Messages</h3>

    <table class="table table-bordered table-striped" id="messagesTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Submitted At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

</div>

<!-- Message Modal -->
<div class="modal fade" id="messageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Message Content</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="modalMessageContent"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $('#messagesTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('user.suggest.message') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'name',
                    name: 'user.name'
                },
                {
                    data: 'email',
                    name: 'user.email'
                },
                {
                    data: 'phone',
                    name: 'user.phone'
                },
                {
                    data: 'created_at',
                    name: 'created_at'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }
            ]
        });
    });
</script>

<script>
    $(document).on('click', '.view-message', function() {
        let message = $(this).data('message');
        $('#modalMessageContent').text(message);
        $('#messageModal').modal('show');
    });
</script>
@endpush