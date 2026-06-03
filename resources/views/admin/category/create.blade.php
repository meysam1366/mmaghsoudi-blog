@extends('admin.layouts.master')

@section('content')
    <div class="page-wrapper">
        <!-- ============================================================== -->
        <!-- Bread crumb and right sidebar toggle -->
        <!-- ============================================================== -->
        <div class="page-breadcrumb">
            <div class="row">
                <div class="col-5 align-self-center">
                    <h4 class="page-title">دسته بندی ها</h4>
                </div>
                <div class="col-7 align-self-center">
                    <div class="d-flex align-items-center justify-content-end">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('panel.categories.index') }}">دسته بندی ها</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">ایجاد دسته بندی</li>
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
                            <h4 class="card-title">ایجاد دسته بندی</h4>
                            <h6 class="card-subtitle"> از فرم زیر برای ایجاد دسته بتدی جدید میتوانید استفاده کنید </h6>
                            <form method="POST" action="{{ route('panel.categories.store') }}" class="m-t-30">
                                @csrf
                                <div class="form-group">
                                    <label for="name">نام دسته بندی</label>
                                    <input type="text" class="form-control" name="name" id="name" value="{{ old('name') }}" placeholder="نام دسته بندی را وارد کنید">
                                    @error('name')
                                        <i class="badge badge-danger">{{ $message }}</i>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="title">عنوان دسته بندی</label>
                                    <input type="text" class="form-control" name="title" id="title" value="{{ old('title') }}" placeholder="عنوان دسته بندی را وارد کنید">
                                    @error('title')
                                        <i class="badge badge-danger">{{ $message }}</i>
                                    @enderror
                                </div>
                                <div class="custom-control custom-checkbox mr-sm-2 m-b-15">
                                    <input type="checkbox" name="status" class="custom-control-input" checked id="status" value="1">
                                    <label class="custom-control-label" for="status">فعال / غیر فعال</label>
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
