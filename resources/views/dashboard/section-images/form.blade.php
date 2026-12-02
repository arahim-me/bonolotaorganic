<div class="row">
    {{-- Left Side: Information --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Section Image Information</h5>
            </div>

            <div class="card-body">

                {{-- Section --}}
                <div class="mb-3">
                    <label class="form-label">Section <span class="text-danger">*</span></label>

                    <select class="form-select" name="section_id" required>
                        <option value="">Select Section</option>
                        @foreach ($sections as $section)
                            <option value="{{ $section->id }}" @selected(old('section_id', $sectionImage->section_id ?? '') == $section->id)>
                                {{ $section->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Title --}}
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control"
                        value="{{ old('title', $sectionImage->title ?? '') }}" placeholder="Enter title">

                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Slug --}}
                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control"
                        value="{{ old('slug', $sectionImage->slug ?? '') }}" placeholder="Enter slug (optional)">

                    @error('slug')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Sub Title --}}
                <div class="mb-3">
                    <label class="form-label">Sub Title</label>
                    <input type="text" name="sub_title" class="form-control"
                        value="{{ old('sub_title', $sectionImage->sub_title ?? '') }}" placeholder="Enter sub title">

                    @error('sub_title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="4" class="form-control" placeholder="Enter description">{{ old('description', $sectionImage->description ?? '') }}</textarea>

                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Button and URL --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Button Text</label>
                        <input type="text" name="button" class="form-control"
                            value="{{ old('button', $sectionImage->button ?? '') }}" placeholder="e.g. Shop Now">

                        @error('button')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Return URL</label>
                        <input type="text" name="return_url" class="form-control"
                            value="{{ old('return_url', $sectionImage->return_url ?? '') }}" placeholder="e.g. /shop">

                        @error('return_url')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Right Side: Images and Settings --}}
    <div class="col-lg-4">

        {{-- Main Image --}}
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Left Image</h5>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Select Image</label>
                    <input type="file" name="image_left" class="form-control"
                        accept="image/jpeg,image/png,image/webp">

                    @error('image_left')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                @if (isset($sectionImage) && $sectionImage->image_left)
                    <div class="mb-3">
                        <img src="{{ asset('uploads/section-images/' . $sectionImage->image_left) }}"
                            class="img-fluid rounded border"
                            style="max-height: 150px; width: 100%; object-fit: contain;" alt="Left Image">
                    </div>
                @endif
            </div>
        </div>

        {{-- Right Image --}}
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Right Image</h5>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Select Right Image</label>
                    <input type="file" name="image_right" class="form-control"
                        accept="image/jpeg,image/png,image/webp">

                    @error('image_right')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                @if (isset($sectionImage) && $sectionImage->image_right)
                    <div class="mb-3">
                        <img src="{{ asset('uploads/section-images/' . $sectionImage->image_right) }}"
                            class="img-fluid rounded border"
                            style="max-height: 150px; width: 100%; object-fit: contain;" alt="Right Image">
                    </div>
                @endif
            </div>
        </div>
        {{-- Background Image --}}
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Background Image</h5>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Select Background Image</label>

                    <input type="file" name="image_bg" class="form-control"
                        accept="image/jpeg,image/png,image/webp">

                    @error('image_bg')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                @if (isset($sectionImage) && $sectionImage->image_bg)
                    <div class="mb-3">
                        <img src="{{ asset('uploads/section-images/' . $sectionImage->image_bg ?? 'default.png') }}"
                            class="img-fluid rounded border"
                            style="max-height: 150px; width: 100%; object-fit: contain;" alt="Background Image">
                    </div>
                @endif
            </div>
        </div>

        {{-- Publish Status --}}
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Settings</h5>
            </div>

            <div class="card-body">

                <div class="form-check form-switch mb-3">
                    <input type="hidden" name="is_published" value="0">

                    <input type="checkbox" name="is_published" value="1" class="form-check-input"
                        id="is_published" @checked(old('is_published', $sectionImage->is_published ?? false))>

                    <label class="form-check-label" for="is_published">
                        Published
                    </label>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-save me-1"></i>
                    {{ $buttonText ?? 'Save Image' }}
                </button>

                <button type="button" class="btn btn-light w-100 mt-2" data-bs-dismiss="modal">
                    Cancel
                </button>

            </div>
        </div>

    </div>
</div>
