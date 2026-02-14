@extends('backend.app')

@section('title', 'FAQs')

@section('content')
<div class="container-fluid mt-4">

    <div class="row">

        <!-- LEFT SIDE : FAQ FORM -->
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Add New FAQ</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.faqs.store')}}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">Question</label>
                            <input type="text" name="question" id="question" class="form-control @error('question') is-invalid @enderror" value="{{ old('question') }}" placeholder="Enter question">
                            @error('question')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Answer</label>
                            <textarea name="answer" id="answer" class="form-control @error('answer') is-invalid @enderror" rows="2" placeholder="Enter answer">{{ old('answer') }}</textarea>
                            @error('answer')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            Save FAQ
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- RIGHT SIDE : FAQ LIST -->
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">FAQ List</h5>
                </div>
                <div class="card-body">

                    <div class="accordion" id="faqAccordion">

                        @forelse($faqs as $faq)
                        <div class="accordion-item mb-2">
                            <h2 class="accordion-header" id="heading{{ $faq->id }}">
                                <button class="accordion-button collapsed custom-accordion-btn" type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapse{{ $faq->id }}">
                                   <strong> {{ $faq->question }}</strong>
                                </button>
                            </h2>
                            <style>
                                .custom-accordion-btn {
                                    font-weight: 400;
                                    font-size: 16px;
                                }
                            </style>


                            <div id="collapse{{ $faq->id }}"
                                class="accordion-collapse collapse"
                                data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    {{ $faq->answer }}

                                    <div class="mt-3 d-flex gap-2">
                                        <a href="{{ route('admin.faqs.edit', $faq->id)}}" class="btn btn-sm btn-primary">Edit</a>

                                        <form action="{{ route('admin.faqs.delete', $faq->id) }}" method="POST" class="delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <p class="text-muted text-center">No FAQs found</p>
                        @endforelse

                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection