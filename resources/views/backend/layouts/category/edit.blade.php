@extends('backend.app')

@section('title','Edit Content Category')

@push('styles')
<style>
    .dropify-wrapper .dropify-message p {
        font-size: 26px;
        margin: 5px 0 0;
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
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Edit Category</li>
            </ol>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">Edit Category</h5>
                </div>

                <div class="card-body">
                    <form class="row"
                        method="POST"
                        action="{{ route('admin.category.update', $category->id)}}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Name --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category Name</label>
                            <input type="text" name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $category->name) }}">
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        {{-- Title --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title"
                                class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title', $category->title) }}">
                            @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        {{-- Short Description --}}
                        <div class="col-12 mb-3">
                            <label class="form-label">Short Description</label>
                            <textarea name="short_desc"
                                class="form-control @error('short_desc') is-invalid @enderror"
                                rows="3">{{ old('short_desc', $category->short_desc) }}</textarea>
                            @error('short_desc') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>


                        <div class="mb-3">
                            <label class="form-label">Category Image</label>

                            <input
                                type="file"
                                name="image_url"
                                class="form-control dropify w-50 @error('image_url') border-danger @enderror"
                                data-height="100"
                                data-default-file="{{ isset($category) && $category->image_url ? asset($category->image_url) : '' }}">

                            @error('image_url')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>



                        {{-- Buttons --}}
                        <div class="col-12 text-end">
                            <button class="btn btn-primary">Update</button>
                            <a href="{{ route('category.index') }}" class="btn btn-warning">Cancel</a>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection