@extends('admin.layouts.master')

@section('header_style')
    <link rel="stylesheet" type="text/css" href="/admin/libs/select2/dist/css/select2.min.css">
    <link rel="stylesheet" type="text/css" href="/admin/libs/ckeditor/samples/toolbarconfigurator/lib/codemirror/neo.css">
    <link rel="stylesheet" type="text/css" href="/admin/libs/ckeditor/samples/css/samples.css">
@endsection

@section('content')
    <div class="page-wrapper">
        <!-- ============================================================== -->
        <!-- Bread crumb and right sidebar toggle -->
        <!-- ============================================================== -->
        <div class="page-breadcrumb">
            <div class="row">
                <div class="col-5 align-self-center">
                    <h4 class="page-title">ویرایش مقاله</h4>
                </div>
                <div class="col-7 align-self-center">
                    <div class="d-flex align-items-center justify-content-end">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('panel.articles.index') }}">مقالات</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">ویرایش مقاله</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- End Bread crumb and right sidebar toggle -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Container fluid  -->
        <!-- ============================================================== -->
        <div class="container-fluid">
            <!-- ============================================================== -->
            <!-- Start Page Content -->
            <!-- ============================================================== -->
            <!-- row -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">ویرایش مقاله</h4>
                            <h6 class="card-subtitle"> از فرم زیر برای ویرایش دسته بتدی میتوانید استفاده کنید </h6>
                            <form method="POST" action="{{ route('panel.articles.update', $article->id) }}" class="m-t-30" enctype="multipart/form-data">
                                @csrf
                                @method('PATCh')
                                <div class="form-group">
                                    <label for="category_id">نام دسته بندی</label>
                                    <select class="select2 form-control custom-select" id="category_id" name="category_id" style="width: 50%; height:36px;">
                                        <option>انتخاب دسته بندی</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ $category->id == $article->category_id ? 'selected' : ''}}>{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <i class="badge badge-danger">{{ $message }}</i>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="title">عنوان مقاله</label>
                                    <input type="text" class="form-control" name="title" id="title" value="{{ old('title', $article->title) }}" placeholder="عنوان مقاله را وارد کنید">
                                    @error('title')
                                        <i class="badge badge-danger">{{ $message }}</i>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="image">تصویر مقاله</label>
                                    @if ($article->image)
                                        <a href="{{ $article->image }}" target="__blank">مشاهده عکس</a>
                                    @endif
                                    <fieldset class="form-group">
                                        <input type="file" class="form-control-file" name="image" id="image">
                                    </fieldset>
                                    @error('image')
                                        <i class="badge badge-danger">{{ $message }}</i>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="excerpt">خلاصه مقاله</label>
                                    <textarea name="excerpt" id="excerpt" cols="50" rows="15" class="ckeditor">{{ $article->excerpt }}</textarea>
                                    @error('excerpt')
                                        <i class="badge badge-danger">{{ $message }}</i>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="description">متن مقاله</label>
                                    <textarea name="description" id="description" cols="50" rows="15" class="ckeditor">{{ $article->description }}</textarea>
                                    @error('description')
                                        <i class="badge badge-danger">{{ $message }}</i>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="tags">برچسب ها</label>
                                    <select class="select2 form-control custom-select" multiple="" id="tags" name="tags[]" style="width: 50%; height:36px;">
                                        @foreach(explode(',', $article->tags) as $tag)
                                            <option value="{{ $tag }}" {{ in_array($tag, explode(',', $article->tags)) ? 'selected' : ''}}>{{ $tag }}</option>
                                        @endforeach
                                    </select>
                                    @error('tags')
                                        <i class="badge badge-danger">{{ $message }}</i>
                                    @enderror
                                </div>
                                <div class="custom-control custom-checkbox mr-sm-2 m-b-15">
                                    <input type="checkbox" name="status" class="custom-control-input" {{ $article->status == 1 ? 'checked' : '' }} id="status" value="1">
                                    <label class="custom-control-label" for="status">فعال / غیر فعال</label>
                                </div>
                                <div class="custom-control custom-checkbox mr-sm-2 m-b-15">
                                    <input type="checkbox" name="special" class="custom-control-input" {{ $article->special == 1 ? 'checked' : '' }} id="special" value="1">
                                    <label class="custom-control-label" for="special">ویژه؟</label>
                                </div>
                                <button type="submit" class="btn btn-primary">ایجاد</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('footer_script')
    <script src="/admin/libs/select2/dist/js/select2.full.min.js"></script>
    <script src="/admin/libs/select2/dist/js/select2.min.js"></script>
    <script src="/admin/js/pages/forms/select2/select2.init.js"></script>

    <script src="/admin/libs/ckeditor/ckeditor.js"></script>
    <script src="/admin/libs/ckeditor/samples/js/sample.js"></script>

    <script>
        $("#tags").select2({
            tags: true
        });
    </script>
@endsection
