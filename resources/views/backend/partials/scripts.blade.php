<!-- Vendor -->
<script src="{{asset('backend/js/head.js')}}"></script>
<script src="{{asset('backend/libs/jquery/jquery.min.js')}}"></script>
<script src="{{asset('backend/libs/bootstrap/js/bootstrap.bundle.min.js')}}"></script>




<script src="{{asset('backend/libs/simplebar/simplebar.min.js')}}"></script>
<script src="{{asset('backend/libs/node-waves/waves.min.js')}}"></script>
<script src="{{asset('backend/libs/waypoints/lib/jquery.waypoints.min.js')}}"></script>
<script src="{{asset('backend/libs/jquery.counterup/jquery.counterup.min.js')}}"></script>
<script src="{{asset('backend/libs/feather-icons/feather.min.js')}}"></script>



<!-- Apexcharts JS -->
<script src="{{asset('backend/libs/apexcharts/apexcharts.min.js')}}"></script>

<!-- Widgets Init Js -->
<script src="{{asset('backend/js/pages/crm-dashboard.init.js')}}"></script>

<!-- App js-->
<script src="{{asset('backend/js/app.js')}}"></script>

<!-- ==================== -->
<!-- Datatables js -->
<script src="{{asset('backend/libs/datatables.net/js/jquery.dataTables.min.js')}}"></script>

<!-- dataTables.bootstrap5 -->
<script src="{{asset('backend/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js')}}"></script>
<script src="{{asset('backend/libs/datatables.net-buttons/js/dataTables.buttons.min.js')}}"></script>

{{-- <!-- buttons.colVis -->--}}
<script src="{{asset('backend/libs/datatables.net-buttons/js/buttons.colVis.min.js')}}"></script>
<script src="{{asset('backend/libs/datatables.net-buttons/js/buttons.flash.min.js')}}"></script>
<script src="{{asset('backend/libs/datatables.net-buttons/js/buttons.html5.min.js')}}"></script>
<script src="{{asset('backend/libs/datatables.net-buttons/js/buttons.print.min.js')}}"></script>

<!-- buttons.bootstrap5 -->
<script src="{{asset('backend/libs/datatables.net-buttons-bs5/js/buttons.bootstrap5.min.js')}}"></script>

<!-- dataTables.keyTable -->
<script src="{{asset('backend/libs/datatables.net-keytable/js/dataTables.keyTable.min.js')}}"></script>
<script src="{{asset('backend/libs/datatables.net-keytable-bs5/js/keyTable.bootstrap5.min.js')}}"></script>

<!-- dataTable.responsive -->
<script src="{{asset('backend/libs/datatables.net-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{asset('backend/libs/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js')}}"></script>

<!-- dataTables.select -->
<script src="{{asset('backend/libs/datatables.net-select/js/dataTables.select.min.js')}}"></script>
<script src="{{asset('backend/libs/datatables.net-select-bs5/js/select.bootstrap5.min.js')}}"></script>

<!-- Datatable Demo App Js -->
<script src="{{asset('backend/js/pages/datatable.init.js')}}"></script>
<!-- =================== -->

{{-- dropify start--}}

<script src="{{ asset('backend/js/dropify.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('.dropify').dropify();
    });
</script>

<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
</script>
{{-- dropify end--}}


{{-- sweetalert--}}
<script src="{{ asset('backend/cdn/js/sweetalert2@11.js') }}"></script>

{{-- delete--}}
<script src="{{ asset('backend/js/code.js') }}"></script>


<script src="{{ asset('backend/js/ckeditor.js') }}"></script>


<!-- Template js-->
<script src="{{asset('backend/js/script.js')}}"></script>

<!-- Yajra -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>


@stack('scripts')

<!-- login js-->