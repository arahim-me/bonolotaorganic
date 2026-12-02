<div class="modal fade" id="addSectionImageModal" tabindex="-1" aria-labelledby="addSectionImageModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form action="{{ route('dashboard.section-images.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <input type="hidden" name="section_id" value="{{ $productSection->id }}">

                <div class="modal-header">
                    <h5 class="modal-title" id="addSectionImageModalLabel">
                        Add Section Image
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row">

                        {{-- Title --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" placeholder="Enter title">
                        </div>

                        {{-- Slug --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Slug</label>
                            <input type="text" name="slug" class="form-control"
                                placeholder="Enter slug (optional)">
                        </div>

                        {{-- Sub Title --}}
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Sub Title</label>
                            <input type="text" name="sub_title" class="form-control" placeholder="Enter sub title">
                        </div>

                        {{-- Description --}}
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Enter description"></textarea>
                        </div>

                        {{-- Button --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Button Text</label>
                            <input type="text" name="button" class="form-control" placeholder="e.g. Shop Now">
                        </div>

                        {{-- Return URL --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Return URL</label>
                            <input type="text" name="return_url" class="form-control" placeholder="e.g. /shop">
                        </div>

                        {{-- Left Image --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Left Image</label>
                            <input type="file" name="image_left" class="form-control" accept="image/*">
                        </div>
                        {{-- Right Image --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Right Image</label>
                            <input type="file" name="image_right" class="form-control" accept="image/*">
                        </div>
                        {{-- Background Image --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Background Image</label>
                            <input type="file" name="image_bg" class="form-control"
                                accept="image/jpeg,image/png,image/webp">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Save Image
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
