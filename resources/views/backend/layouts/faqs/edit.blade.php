@extends('backend.app')

@section('title', 'Edit FAQ')

@section('content')
<div class="container-fluid mt-4">

    <div class="row">

        <!-- LEFT SIDE : EDIT FORM -->
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Edit FAQ</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.faqs.update', $faq->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-bold">Question</label>
                            <input type="text"
                                name="question"
                                class="form-control"
                                value="{{ old('question', $faq->question) }}"
                                placeholder="Enter question">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Answer</label>
                            <textarea name="answer"
                                rows="4"
                                class="form-control"
                                placeholder="Enter answer">{{ old('answer', $faq->answer) }}</textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success w-100">
                                Update FAQ
                            </button>

                            <a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-secondary w-100">
                                Cancel
                            </a>
                        </div>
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
                        @foreach($faqs as $item)
                        <div class="accordion-item mb-2 {{ $item->id == $faq->id ? 'border-warning' : '' }}">
                            <h2 class="accordion-header">
                                <button class="accordion-button {{ $item->id == $faq->id ? '' : 'collapsed' }}"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faq{{ $item->id }}">
                                    {{ $item->question }}
                                </button>
                            </h2>

                            <div id="faq{{ $item->id }}"
                                class="accordion-collapse collapse {{ $item->id == $faq->id ? 'show' : '' }}">
                                <div class="accordion-body">
                                    {{ $item->answer }}

                                    <div class="mt-3">
                                        <a href="{{ route('admin.faqs.edit', $item->id) }}"
                                            class="btn btn-sm btn-warning">
                                            Edit
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection