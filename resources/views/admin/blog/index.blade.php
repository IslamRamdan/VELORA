@extends('adminlte::page')

@section('title', 'عرض الأعمال')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="text-bold text-dark">إدارة الأعمال</h1>
        <a href="{{ route('admin.blog.create') }}" class="btn btn-primary shadow-sm rounded-pill px-4">
            <i class="fas fa-plus-circle mr-1"></i> إضافة عمل جديد
        </a>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded" role="alert">
            <i class="icon fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <div class="card shadow-sm border-0" style="border-radius: 15px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="text-center" style="width: 60px">#</th>
                            <th>الوسائط</th>
                            <th>العنوان</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($blogs as $blog)
                            <tr>
                                <td class="text-center font-weight-bold">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="media-preview-box">
                                        @php $fileExt = pathinfo($blog->image, PATHINFO_EXTENSION); @endphp
                                        @if (in_array($fileExt, ['mp4', 'mov', 'avi']))
                                            <div class="bg-dark text-white rounded d-flex align-items-center justify-content-center"
                                                style="width: 65px; height: 65px;">
                                                <i class="fas fa-play"></i>
                                            </div>
                                        @else
                                            <img src="{{ asset('storage/' . $blog->image) }}" class="rounded shadow-sm"
                                                style="width: 65px; height: 65px; object-fit: cover;">
                                        @endif
                                    </div>
                                </td>
                                <td class="font-weight-bold text-dark">{{ $blog->title }}</td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="{{ route('admin.blog.edit', $blog->id) }}"
                                            class="btn btn-sm btn-info text-white mx-1" style="border-radius: 8px;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.blog.destroy', $blog->id) }}" method="POST"
                                            onsubmit="return confirm('هل أنت متأكد؟');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger mx-1"
                                                style="border-radius: 8px;">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="fas fa-folder-open fa-3x mb-3"></i><br>
                                    لا توجد أعمال مضافة حالياً.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .table thead th {
            border-top: none !important;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }

        .media-preview-box img,
        .media-preview-box div {
            transition: transform 0.2s;
        }

        .media-preview-box img:hover {
            transform: scale(1.1);
            cursor: pointer;
        }

        .btn-group .btn {
            padding: 0.4rem 0.8rem;
        }
    </style>
@stop
