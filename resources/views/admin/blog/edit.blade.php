@extends('adminlte::page')

@section('title', 'تعديل العمل')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="text-bold text-dark">تعديل العمل: <span class="text-primary">{{ $blog->title }}</span></h1>
        <a href="{{ route('admin.blog.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">
            <i class="fas fa-arrow-right"></i> العودة للقائمة
        </a>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <form action="{{ route('admin.blog.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card shadow-lg border-0" style="border-radius: 20px;">
                    <div class="card-body p-5">
                        <div class="row">
                            {{-- البيانات الأساسية --}}
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label for="title" class="font-weight-bold text-dark">عنوان العمل</label>
                                    <input type="text" name="title" id="title"
                                        class="form-control form-control-lg border-primary-soft shadow-sm"
                                        value="{{ $blog->title }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="media" class="font-weight-bold text-dark">تغيير ملف العرض (صورة أو
                                        فيديو)</label>
                                    <div class="custom-file shadow-sm">
                                        <input type="file" name="image" class="custom-file-input" id="media"
                                            accept="image/*,video/*">
                                        <label class="custom-file-label" for="media">اختر ملفاً جديداً...</label>
                                    </div>
                                    <small class="text-muted mt-2 d-block">اتركها فارغة إذا كنت لا ترغب في تغيير الملف
                                        الحالي.</small>
                                </div>
                            </div>

                            {{-- المعاينة --}}
                            <div class="col-md-6 text-center">
                                <label class="font-weight-bold d-block text-dark mb-3">الملف الحالي / المعاينة</label>
                                <div id="previewWrapper" class="p-2 border rounded shadow-sm bg-light"
                                    style="min-height: 200px; display: flex; align-items: center; justify-content: center;">
                                    @if ($blog->image)
                                        {{-- افترضنا هنا وجود كود منطقي للتحقق من نوع الملف --}}
                                        <img id="currentMedia" src="{{ asset('storage/' . $blog->image) }}"
                                            class="img-fluid rounded" style="max-height: 250px;">
                                    @else
                                        <span class="text-muted">لا يوجد ملف</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-white border-0 text-right p-4">
                        <button class="btn btn-success btn-lg px-5 shadow rounded-pill" type="submit">
                            <i class="fas fa-save mr-1"></i> حفظ التحديثات
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@stop

@section('css')
    <style>
        .btn-success {
            background-color: #28a745 !important;
            border-color: #28a745 !important;
            transition: 0.3s;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3) !important;
        }

        .form-control-lg {
            border-radius: 12px !important;
        }

        .border-primary-soft {
            border: 1px solid #dee2e6;
        }

        .border-primary-soft:focus {
            border-color: #007bff;
            box-shadow: 0 0 10px rgba(0, 123, 255, 0.2);
        }
    </style>
@stop

@section('js')
    <script>
        $(document).ready(function() {
            $('#media').on('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        let element;
                        if (file.type.startsWith('image/')) {
                            element = $('<img>', {
                                src: event.target.result,
                                class: 'img-fluid rounded',
                                style: 'max-height: 250px;'
                            });
                        } else {
                            element = $('<video>', {
                                src: event.target.result,
                                controls: true,
                                class: 'img-fluid rounded',
                                style: 'max-height: 250px;'
                            });
                        }
                        $('#previewWrapper').html(element);
                        $('.custom-file-label').text(file.name);
                    }
                    reader.readAsDataURL(file);
                }
            });
        });
    </script>
@stop
