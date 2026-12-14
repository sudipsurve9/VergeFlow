@php $banner = $banner ?? null; @endphp
<div class="mb-3">
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $banner->title ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control">{{ old('description', $banner->description ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label">Image</label>
    <input type="file" name="image" class="form-control" {{ isset($banner) ? '' : 'required' }}>
</div>
<div class="mb-3">
    <label class="form-label">Link</label>
    <input type="text" name="link" class="form-control" value="{{ old('link', $banner->link ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">Button text</label>
    <input type="text" name="button_text" class="form-control" value="{{ old('button_text', $banner->button_text ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">Position</label>
    <select name="position" class="form-control" required>
        @foreach(['home_slider','home_banner','category_banner','product_banner'] as $position)
            <option value="{{ $position }}" @selected(old('position', $banner->position ?? 'home_slider') === $position)>{{ $position }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label">Sort order</label>
    <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $banner->sort_order ?? 0) }}">
</div>
<div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', $banner->is_active ?? true))>
    <label class="form-check-label">Active</label>
</div>
