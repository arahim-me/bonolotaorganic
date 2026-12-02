<div class="">
    <div class="card">
        <div class="card-header bg-white">
            <h5 class="mb-0">Section Images</h5>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Title / Description</th>
                        <th>Section</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>


                <tbody>
                    @forelse($productSection->sectionImages as $image)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                @if ($image->image)
                                    <img src="{{ asset('uploads/section-images/' . $image->image ?? 'default.png') }}"
                                        alt="{{ $image->title }}" width="60" height="50" style="object-fit: cover;">
                                @else
                                    <span class="text-muted">No Image</span>
                                @endif
                            </td>

                            <td>
                                <strong>{{ $image->title }}</strong>
                                <p class="text-muted">
                                    {{ Str::limit($image->description, 60) }}
                                </p>
                            </td>

                            <td>{{ $image->section->name ?? 'N/A' }}</td>

                            <td>
                                @if ($image->is_published)
                                    <span class="badge bg-success">Published</span>
                                @else
                                    <span class="badge bg-secondary">Unpublished</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('dashboard.section-images.show', $image->id) }}"
                                    class="btn btn-sm btn-info"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ route('dashboard.section-images.edit', $image->id) }}"
                                    class="btn btn-sm btn-primary"><i class="fa-solid fa-edit"></i></a>

                                <form action="{{ route('dashboard.section-images.destroy', $image->id) }}"
                                    method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure?')">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-images fs-1 text-muted"></i>

                                <h6 class="mt-2">No Section Images Found!</h6>

                                <p class="text-muted mb-3">
                                    There are no images added to this section yet.
                                </p>

                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#addSectionImageModal">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Add New Image
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
</div>

{{-- Add Section Image Modal --}}
@include('dashboard.product-section.modal')
