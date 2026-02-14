@extends('backend.app')

@section('title','Content Category Create Page')

@push('styles')
<style>
    .dropify-wrapper .dropify-message p {
        font-size: 26px;
        margin: 5px 0 0;
    }

    .ck-editor__editable[role="textbox"] {
        min-height: 150px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">

    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h4 class="fs-18 fw-semibold m-0">Content Category</h4>
        </div>

        <div class="text-end">
            <ol class="breadcrumb m-0 py-0">
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="">System Settings</a></li>
            </ol>
        </div>
    </div>

    <div class="row">


        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">Create Category</h5>
                </div><!-- end card header -->

                <div class="card-body">
                    <form class="row" method="POST" action="{{ route('admin.category.store')}}" enctype="multipart/form-data">
                        @csrf

                        {{-- Name --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category Name</label>
                            <input type="text" name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}">
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        {{-- Title --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title"
                                class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title') }}">
                            @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        {{-- Short Description --}}
                        <div class="col-12 mb-3">
                            <label class="form-label">Short Description</label>
                            <textarea name="short_desc"
                                class="form-control @error('short_desc') is-invalid @enderror"
                                rows="3">{{ old('short_desc') }}</textarea>
                            @error('short_desc') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        {{-- Image --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" name="image_url"
                                class="form-control dropify @error('image_url') is-invalid @enderror">
                            @error('image_url') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="text-end">
                            <button class="btn btn-primary">Submit</button>
                            <a href="{{ route('category.index') }}" class="btn btn-warning">Cancel</a>
                        </div>
                    </form>



                </div>
            </div>
        </div>


    </div>

</div> <!-- container-fluid -->
@endsection


@push('scripts')
<script>
    ClassicEditor
        .create(document.querySelector('#description'), {
            height: '500px'
        })
        .catch(error => {
            console.error(error);
        });
    ClassicEditor
        .create(document.querySelector('#description1'), {
            height: '500px'
        })
        .catch(error => {
            console.error(error);
        });
</script>
@endpush