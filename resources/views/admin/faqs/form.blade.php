@extends('admin.layouts.app')

@section('title', $isEdit ? 'Edit FAQ' : 'Add FAQ')
@section('heading', $isEdit ? 'Edit FAQ' : 'Add New FAQ')

@section('topbar_actions')
  <a href="{{ route('admin.faqs.index') }}" class="ww-btn-outline">← Back to FAQs</a>
@endsection

@section('content')
  <div class="ww-card p-4">
    <form action="{{ $isEdit ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}" method="POST">
      @csrf
      @if ($isEdit)
        @method('PUT')
      @endif

      <div class="row g-3">
        <div class="col-12">
          <label for="question" class="form-label fw-semibold small">Question *</label>
          <input id="question" name="question" type="text" class="form-control" value="{{ old('question', $faq->question) }}" required />
        </div>
        <div class="col-12">
          <label for="answer" class="form-label fw-semibold small">Answer *</label>
          <textarea id="answer" name="answer" rows="4" class="form-control" required>{{ old('answer', $faq->answer) }}</textarea>
        </div>
        <div class="col-md-5">
          <label for="category" class="form-label fw-semibold small">Category *</label>
          <input id="category" name="category" type="text" class="form-control" value="{{ old('category', $faq->category) }}" placeholder="General" required />
        </div>
        <div class="col-md-3">
          <label for="display_order" class="form-label fw-semibold small">Display Order</label>
          <input id="display_order" name="display_order" type="number" min="0" class="form-control" value="{{ old('display_order', $faq->display_order) }}" />
        </div>
        <div class="col-md-4 d-flex align-items-end">
          <div class="form-check mb-2">
            <input type="hidden" name="is_published" value="0" />
            <input id="is_published" name="is_published" type="checkbox" value="1" class="form-check-input" @checked(old('is_published', $faq->is_published)) />
            <label for="is_published" class="form-check-label small fw-semibold">Published on FAQ page</label>
          </div>
        </div>
      </div>

      <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
        <a href="{{ route('admin.faqs.index') }}" class="ww-btn-outline">Cancel</a>
        <button type="submit" class="ww-btn-dark">{{ $isEdit ? 'Save Changes' : 'Create FAQ' }}</button>
      </div>
    </form>
  </div>
@endsection
