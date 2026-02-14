@extends('backend.app')

@section('title','Create Content')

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
            <h4 class="fs-18 fw-semibold m-0">Create Content</h4>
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
                    <form class="row" method="POST" action="{{ route('admin.content.store')}}" enctype="multipart/form-data">
                        @csrf

                        {{-- Category --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select id="categorySelect" name="category_id" class="form-control @error('category_id') is-invalid @enderror">
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}" data-name="{{ $category->name }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('category_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        {{-- Content Name --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Content Name</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}">
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        {{-- Custom Corner Fields (User ID + Visibility) --}}
                        <div id="customCornerFields" class="row" style="display: none;">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">User</label>
                                <select id="userSelect" name="user_id" class="form-control @error('user_id') is-invalid @enderror">
                                    <option value="">Select User</option>
                                    @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('user_id') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>


                            <div class="col-md-6 mb-3">
                                <label class="form-label">Visibility</label>
                                <select name="visibility" class="form-control @error('visibility') is-invalid @enderror">
                                    <option value="">Select Visibility</option>
                                    <option value="public" {{ old('visibility') == 'public' ? 'selected' : '' }}>Public</option>
                                    <option value="private" {{ old('visibility') == 'private' ? 'selected' : '' }}>Private</option>
                                </select>
                                @error('visibility') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>


                        {{-- Content Text --}}
                        <div class="col-12 mb-3">
                            <label class="form-label">Content Short Desc</label>
                            <textarea id="content" name="content" class="form-control @error('content') is-invalid @enderror">{{ old('content') }}</textarea>
                            @error('content') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        {{-- Audio Upload --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Audio File</label>
                            <input type="file" id="audioInput" name="audio" class="form-control dropify @error('audio') is-invalid @enderror" accept="audio/*">
                            <input type="hidden" name="duration" id="audioDuration">
                            <small id="durationPreview" class="text-muted mt-1"></small>
                            @error('audio') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <audio id="audioPlayer" style="display:none;"></audio>

                        {{-- Cover Image --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Cover Image</label>
                            <input type="file" name="cover_url" class="form-control dropify @error('cover_url') is-invalid @enderror" accept="image/*">
                            @error('cover_url') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="text-end">
                            <button class="btn btn-primary">Submit</button>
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
    document.addEventListener('DOMContentLoaded', function() {
        const audioInput = document.getElementById('audioInput');
        const audioPlayer = document.getElementById('audioPlayer');
        const durationInput = document.getElementById('audioDuration');
        const preview = document.getElementById('durationPreview');

        audioInput.addEventListener('change', function() {
            const file = this.files[0];
            if (!file) {
                durationInput.value = '';
                preview.innerText = '';
                return;
            }

            const url = URL.createObjectURL(file);
            audioPlayer.src = url;

            audioPlayer.addEventListener('loadedmetadata', function() {
                const durationSeconds = audioPlayer.duration;
                const minutes = Math.floor(durationSeconds);
                const seconds = Math.round((durationSeconds - minutes) * 60);

                durationInput.value = Math.floor(durationSeconds);

                preview.innerText = `Duration: ${minutes}:${seconds.toString().padStart(2,'0')}`;
            }, {
                once: true
            });
        });
    });
</script>
<script>
    $(document).ready(function() {
        function toggleCustomCornerFields() {
            var selectedName = $('#categorySelect option:selected').data('name');
            if (selectedName === 'Custom Corner') {
                $('#customCornerFields').slideDown();
            } else {
                $('#customCornerFields').slideUp();
            }
        }

        // On category change
        $('#categorySelect').change(toggleCustomCornerFields);

        // On page load
        toggleCustomCornerFields();
    });
</script>

@endpush