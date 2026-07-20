@extends('adminlte::page')

@section('title', 'إنشاء عمل جديد')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="text-bold text-dark">إنشاء عمل جديد</h1>
        <a href="{{ route('admin.blog.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill shadow-sm">
            <i class="fas fa-arrow-right"></i> العودة للقائمة
        </a>
    </div>
@stop

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="icon fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card card-outline card-primary shadow-lg p-3" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 py-4">
                    <h3 class="card-title text-muted font-weight-bold text-lg"><i class="fas fa-plus-circle mr-2"></i>
                        بيانات العمل الأساسية</h3>
                </div>

                <form action="{{ route('admin.blog.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body px-4">
                        {{-- عنوان العمل --}}
                        <div class="form-group mb-4">
                            <label for="title" class="font-weight-bold text-dark">عنوان العمل</label>
                            <input type="text" name="title" id="title"
                                class="form-control form-control-lg border-primary-soft shadow-sm"
                                placeholder="أدخل عنوان العمل هنا..." required>
                        </div>

                        {{-- رفع الوسائط --}}
                        <div class="form-group mb-3">
                            <label for="media" class="font-weight-bold text-dark">
                                <i class="fas fa-photo-video mr-1 text-primary"></i> ملف العرض (صورة أو فيديو)
                            </label>
                            <div class="custom-file shadow-sm">
                                <input type="file" name="image" class="custom-file-input" id="media"
                                    accept="image/*,video/*" required>
                                <label class="custom-file-label text-right" for="media">اختر ملفاً...</label>
                            </div>
                            <small class="text-muted mt-2 d-block">
                                <i class="fas fa-info-circle"></i> يمكنك رفع صورة أو فيديو لعرض العمل.
                            </small>
                        </div>

                        {{-- منطقة المعاينة (Preview Area) --}}
                        <div class="mt-4 text-center d-none" id="previewContainer">
                            <h6 class="text-muted mb-2 font-weight-bold">معاينة الملف المختـار:</h6>
                            <div id="mediaPreview" class="shadow-sm p-1 bg-white border rounded"
                                style="max-width: 100%; max-height: 400px; overflow: hidden; display: inline-block;">
                            </div>
                        </div>

                    </div>

                    <div class="card-footer bg-white border-0 text-right p-4">
                        <button class="btn btn-primary btn-lg px-5 shadow rounded-pill" type="submit">
                            <i class="fas fa-save mr-1"></i> حفظ العمل
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@stop

@section('css')
    <style>
        .card {
            border-radius: 20px !important;
            border: none !important;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08) !important;
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .custom-file-label {
            border-radius: 12px !important;
            cursor: pointer;
        }

        .btn-primary {
            background-color: #007bff !important;
            border-color: #007bff !important;
            transition: all 0.3s ease;
            font-weight: bold;
        }

        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0, 123, 255, 0.4) !important;
        }

        .form-control-lg {
            border-radius: 12px !important;
            font-size: 1.1rem;
        }

        .border-primary-soft {
            border: 1px solid #ced4da;
            transition: border-color 0.3s;
        }

        .border-primary-soft:focus {
            border-color: #007bff;
            box-shadow: 0 0 10px rgba(0, 123, 255, .3);
        }

        .card-header h3 {
            font-size: 1.4rem;
            color: #343a40;
        }

        .card-body h6 {
            font-size: 1rem;
            color: #6c757d;
        }
    </style>
@stop

@section('js')
    <script>
        $(document).ready(function() {
            // تحديث اسم الملف عند الاختيار
            $('.custom-file-input').on('change', function() {
                let fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').addClass("selected").html(fileName);
            });

            // معاينة الملف (صورة أو فيديو)
            $('#media').on('change', function(e) {
                const file = e.target.files[0];
                const previewContainer = $('#previewContainer');
                const mediaPreview = $('#mediaPreview');

                // إخفاء المعاينة الحالية
                previewContainer.addClass('d-none');
                mediaPreview.empty();

                if (file) {
                    const fileReader = new FileReader();

                    fileReader.onload = function(event) {
                        if (file.type.startsWith('image/')) {
                            // إذا كان الملف صورة
                            const img = $('<img>', {
                                src: event.target.result,
                                class: 'img-fluid rounded shadow-sm',
                                style: 'max-height: 400px; max-width: 100%;'
                            });
                            mediaPreview.append(img);
                        } else if (file.type.startsWith('video/')) {
                            // إذا كان الملف فيديو
                            const video = $('<video>', {
                                src: event.target.result,
                                controls: true,
                                class: 'img-fluid rounded shadow-sm',
                                style: 'max-height: 400px; max-width: 100%;'
                            });
                            mediaPreview.append(video);
                        }

                        // إظهار حاوية المعاينة
                        previewContainer.removeClass('d-none');
                    };

                    fileReader.readAsDataURL(file);
                }
            });
        });
    </script>
@stop
