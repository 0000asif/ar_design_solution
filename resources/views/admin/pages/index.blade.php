@extends('admin.masterAdmin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="box-title">Dynamic Pages</h5>
        {{-- <a href="{{ route('pages.create') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-plus"></i> New Page
        </a> --}}
    </div>

    <div class="card-body">
        @include('components.alert')

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead style="background: #f1f1f1;">
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th>Last Updated</th>
                        <th style="width: 200px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pages as $key => $page)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $page->title }}</strong>
                                <div style="font-size: 12px; color: #777;">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($page->content), 90) }}
                                </div>
                            </td>
                            <td><code>/{{ $page->slug }}</code></td>
                            <td>
                                @if ($page->is_active)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-danger">Hidden</span>
                                @endif
                            </td>
                            <td>{{ $page->updated_at ? $page->updated_at->format('d M Y, h:i A') : '-' }}</td>
                            <td>
                                <a href="{{ route('pages.edit', $page->id) }}" class="btn btn-sm btn-info">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                                <a href="{{ url('/' . $page->slug) }}" target="_blank" class="btn btn-sm btn-secondary">
                                    <i class="fa fa-eye"></i> View
                                </a>
                                <form action="{{ route('pages.destroy', $page->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this page?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No pages found. Create your first page.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection