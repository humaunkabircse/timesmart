@extends('layouts.admin')

@section('title', 'Page SEO Settings')

@section('content')
    <div class="container-fluid">
        <!-- Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="mb-sm-0">Page SEO Settings</h4>
                        <p class="text-muted mb-0 mt-1">
                            Set per-page meta tags, Open Graph and Twitter Card info.
                            New index pages are added automatically once registered in
                            <code>SeoController::getPredefinedPages()</code>.
                        </p>
                    </div>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.seo.index') }}">SEO Settings</a></li>
                            <li class="breadcrumb-item active">Page SEO</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header border-0 d-flex align-items-center justify-content-between">
                        <h5 class="card-title mb-0">Static &amp; Index Pages</h5>
                        <span class="badge bg-primary-subtle text-primary fs-12">
                            {{ count($predefinedPages) }} pages registered
                        </span>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table class="table table-centered align-middle table-nowrap mb-0">
                                <thead class="text-muted table-light">
                                    <tr>
                                        <th scope="col">Page Name</th>
                                        <th scope="col">Path</th>
                                        <th scope="col">OG Image</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Last Updated</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($predefinedPages as $path => $name)
                                        @php $seo = $existingSeos[$path] ?? null; @endphp
                                        <tr>
                                            <td class="fw-medium">{{ $name }}</td>
                                            <td><code>{{ $path }}</code></td>
                                            <td>
                                                @if($seo && $seo->og_image)
                                                    <img src="{{ asset('storage/' . $seo->og_image) }}" alt="OG"
                                                        class="img-thumbnail rounded"
                                                        style="max-width:80px; max-height:45px; object-fit:cover;">
                                                @else
                                                    <span class="text-muted small">—</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($seo)
                                                    <span class="badge bg-success-subtle text-success">Custom SEO</span>
                                                @else
                                                    <span class="badge bg-light text-muted">Using Global</span>
                                                @endif
                                            </td>
                                            <td class="text-muted small">
                                                {{ $seo ? $seo->updated_at->diffForHumans() : '—' }}
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('admin.seo.pages.edit', ['path' => $path]) }}"
                                                        class="btn btn-sm btn-primary">
                                                        <i class="ri-edit-line me-1"></i>
                                                        {{ $seo ? 'Edit SEO' : 'Set SEO' }}
                                                    </a>
                                                    @if($seo)
                                                        <form action="{{ route('admin.seo.pages.destroy', $seo) }}" method="POST"
                                                            onsubmit="return confirm('Delete custom SEO for this page?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                                <i class="ri-delete-bin-line"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection