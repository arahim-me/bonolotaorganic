@extends('layouts.dashboard')

@section('title', $title ?? 'Product Section Details')

@section('content')

    <div class="py-3 py-lg-4">
        <div class="row align-items-center">
            <div class="col">
                <h4 class="page-title mb-0">
                    {{ $title ?? 'Product Section Details' }}
                </h4>
            </div>

            <div class="col-auto">
                <a href="{{ route('dashboard.product-sections.index') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back
                </a>

                <a href="{{ route('dashboard.product-sections.edit', $productSection->id) }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-pencil-square me-1"></i> Edit
                </a>
            </div>
        </div>
    </div>

    <div class="row">

        {{-- Section Information --}}
        <div class="col-lg-8 mb-3">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Section Information</h5>
                </div>

                <div class="card-body">
                    <table class="table table-bordered align-middle mb-0">

                        <tr>
                            <th>Name</th>
                            <td>{{ $productSection->name }}</td>
                        </tr>

                        <tr>
                            <th>Slug</th>
                            <td>{{ $productSection->slug ?? 'N/A' }}</td>
                        </tr>

                        <tr>
                            <th>Description</th>
                            <td>{{ $productSection->description ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if ($productSection->is_published)
                                    <span class="badge bg-success">Published</span>
                                @else
                                    <span class="badge bg-secondary">Unpublished</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>


        {{-- Section Images List --}}
        @include('dashboard.product-section.table')

    </div>


@endsection
