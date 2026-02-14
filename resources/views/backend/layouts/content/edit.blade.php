@extends('backend.app')

@section('title','Edit Content')

@push('styles')
<style>
    .dropify-wrapper .dropify-message p {
        font-size: 20px;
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
            <h4 class="fs-18 fw-semibold m-0">Edit Content</h4>
        </div>

        <div class="text-end">
            <ol class="breadcrumb m-0 py-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Content</li>
            </ol>
        </div>
    </div>

    <div class="row">

        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">Content Details</h5>
                </div><!-- end card header -->

                <div class="card-body">
                    <form class="row" method="POST"
                        action="{{ route('admin.content.update', $content->id) }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Category --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select id="categorySelect" name="category_id"
                                class="form-control @error('category_id') is-invalid @enderror">
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    data-name="{{ $category->name }}"
                                    {{ old('category_id', $content->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('category_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        {{-- Content Name --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Content Name</label>
                            <input type="text" name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $content->name) }}">
                        </div>

                        {{-- Custom Corner --}}
                        <div id="customCornerFields" class="row" style="display:none;">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">User</label>
                                <select name="user_id"
                                    class="form-control @error('user_id') is-invalid @enderror">
                                    <option value="">Select User</option>
                                    @foreach($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ old('user_id', $content->user_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Visibility</label>
                                <select name="visibility"
                                    class="form-control @error('visibility') is-invalid @enderror">
                                    <option value="">Select Visibility</option>
                                    <option value="public"
                                        {{ old('visibility', $content->visibility) == 'public' ? 'selected' : '' }}>
                                        Public
                                    </option>
                                    <option value="private"
                                        {{ old('visibility', $content->visibility) == 'private' ? 'selected' : '' }}>
                                        Private
                                    </option>
                                </select>
                            </div>
                        </div>

                        {{-- Content --}}
                        <div class="col-12 mb-3">
                            <label class="form-label">Content</label>
                            <textarea id="content" name="content"
                                class="form-control">{{ old('content', $content->content) }}</textarea>
                        </div>

                        {{-- Audio --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Audio File</label>
                            <input type="file" id="audioInput" name="audio"
                                class="form-control dropify"
                                data-default-file="{{ $content->audio ? asset($content->audio) : '' }}"
                                accept="audio/*">

                            <input type="hidden" name="duration" id="audioDuration"
                                value="{{ $content->duration }}">

                            <small id="durationPreview" class="text-muted">
                                Current Duration: {{ gmdate('i:s', $content->duration) }}
                            </small>
                            @if($content->audio)
                            <div class="mt-2">
                                <audio controls style="width: 100%;">
                                    <source src="{{ asset($content->audio) }}" type="audio/mpeg">
                                    Your browser does not support the audio element.
                                </audio>
                            </div>
                            @endif
                        </div>

                        <audio id="audioPlayer" style="display:none;"></audio>

                        {{-- Cover --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Cover Image</label>
                            <input type="file" name="cover_url"
                                class="form-control dropify"
                                data-default-file="{{ $content->cover_url ? asset($content->cover_url) : '' }}">
                        </div>

                        <div class="text-end">
                            <button class="btn btn-primary">Update</button>
                            <a href="{{ route('admin.content.index') }}" class="btn btn-warning">Cancel</a>
                        </div>
                    </form>

                </div>

            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    ClassicEditor
        .create(document.querySelector('#content'))
        .catch(error => {
            console.error(error);
        });
</script>
<script>
    $(document).ready(function() {
        function toggleCustomCornerFields() {
            let name = $('#categorySelect option:selected').data('name');
            if (name === 'Custom Corner') {
                $('#customCornerFields').slideDown();
            } else {
                $('#customCornerFields').slideUp();
            }
        }

        $('#categorySelect').on('change', toggleCustomCornerFields);
        toggleCustomCornerFields(); // page load
    });
</script>
<script>
    document.getElementById('audioInput').addEventListener('change', function() {
        const file = this.files[0];
        if (!file) return;

        const audio = document.getElementById('audioPlayer');
        audio.src = URL.createObjectURL(file);

        audio.onloadedmetadata = function() {
            const seconds = Math.floor(audio.duration);
            document.getElementById('audioDuration').value = seconds;

            const m = Math.floor(seconds / 60);
            const s = seconds % 60;
            document.getElementById('durationPreview').innerText =
                `Duration: ${m}:${s.toString().padStart(2,'0')}`;
        };
    });
</script>

@endpush