@extends('admin.layouts.master')

@section('header_style')
    <link rel="stylesheet" type="text/css" href="/admin/libs/select2/dist/css/select2.min.css">
@endsection

@section('content')
    <div class="page-wrapper">
        <!-- ============================================================== -->
        <!-- Bread crumb and right sidebar toggle -->
        <!-- ============================================================== -->
        <div class="page-breadcrumb">
            <div class="row">
                <div class="col-5 align-self-center">
                    <h4 class="page-title">کاربران</h4>
                </div>
                <div class="col-7 align-self-center">
                    <div class="d-flex align-items-center justify-content-end">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('panel.users.index') }}">کاربران</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">ایجاد کاربر</li>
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
                            <h4 class="card-title">ایجاد کاربر</h4>
                            <h6 class="card-subtitle"> از فرم زیر برای ایجاد کاربر جدید میتوانید استفاده کنید </h6>
                            <form method="POST" action="{{ route('panel.users.store') }}" class="m-t-30">
                                @csrf
                                <div class="form-group">
                                    <label for="name">نام کاربر</label>
                                    <input type="text" class="form-control" name="name" id="name" value="{{ old('name') }}" placeholder="نام کاربر را وارد کنید">
                                    @error('name')
                                        <i class="badge badge-danger">{{ $message }}</i>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="email">نام کاربری</label>
                                    <input type="email" class="form-control" name="email" id="email" value="{{ old('email') }}" placeholder="نام کاربری را وارد کنید">
                                    @error('email')
                                        <i class="badge badge-danger">{{ $message }}</i>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="role">نقش کاربر</label>
                                    <select class="select2 form-control custom-select" name="role" id="role">
                                        <option value="0">نقش کاربر را وارد کنید</option>
                                        <option value="admin">ادمین</option>
                                        <option value="author">نویسنده</option>
                                    </select>
                                    @error('role')
                                        <i class="badge badge-danger">{{ $message }}</i>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="password">رمز عبور</label>
                                    <input type="password" class="form-control" name="password" id="password" value="{{ old('password') }}" placeholder="رمز عبور را وارد کنید">
                                    @error('password')
                                        <i class="badge badge-danger">{{ $message }}</i>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="password_confirm">تکرار رمز عبور</label>
                                    <input type="password" class="form-control" name="password_confirmation" id="password_confirm" value="{{ old('password_confirm') }}" placeholder="رمز عبور را وارد کنید">
                                    @error('password_confirmation')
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

@section('footer_script')
    <script src="/admin/libs/select2/dist/js/select2.full.min.js"></script>
    <script src="/admin/libs/select2/dist/js/select2.min.js"></script>
    <script src="/admin/js/pages/forms/select2/select2.init.js"></script>
@endsection
