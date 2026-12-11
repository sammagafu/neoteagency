@extends('layouts.admin')
@section('heading', $insight->exists ? 'Edit insight' : 'New insight')

@section('content')
    <form method="POST" enctype="multipart/form-data"
          action="{{ $insight->exists ? route('admin.insights.update', $insight) : route('admin.insights.store') }}"
          class="admin-card max-w-3xl space-y-5">
        @csrf
        @if ($insight->exists) @method('PUT') @endif

        <div>
            <label class="admin-label" for="title">Title</label>
            <input id="title" name="title" value="{{ old('title', $insight->title) }}" required class="admin-input">
        </div>
        <div>
            <label class="admin-label" for="excerpt">Excerpt</label>
            <textarea id="excerpt" name="excerpt" rows="2" class="admin-input">{{ old('excerpt', $insight->excerpt) }}</textarea>
        </div>
        <div>
            <x-admin.quill
                id="content"
                name="content"
                label="Content"
                :value="old('content', $insight->content)"
                placeholder="Write the insight…"
            />

        </div>
        <div>
            <label class="admin-label" for="cover">Cover image</label>
            <input id="cover" name="cover" type="file" accept="image/*" class="admin-input">
        </div>
        <div>
            <label class="admin-label">Categories</label>
            <div class="mt-2 flex flex-wrap gap-3">
                @foreach ($categories as $category)
                    <label class="inline-flex items-center gap-2 text-sm">
                        <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                               @checked(in_array($category->id, old('categories', $selectedCategories)))>
                        {{ $category->name }}
                    </label>
                @endforeach
            </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="admin-label" for="published_at">Published at</label>
                <input id="published_at" name="published_at" type="datetime-local"
                       value="{{ old('published_at', optional($insight->published_at)->format('Y-m-d\TH:i')) }}" class="admin-input">
            </div>
            <div class="flex items-end pb-2">
                <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $insight->is_published))> Published</label>
            </div>
        </div>
        <div class="flex gap-3">
            <button class="btn-primary" type="submit">Save</button>
            <a href="{{ route('admin.insights.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
@endsection
