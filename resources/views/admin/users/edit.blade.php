@extends('admin.layouts.master')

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
                                    <a href="{{ route('panel.categories.index') }}">کاربران</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">ویرایش کاربر</li>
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
                            <h4 class="card-title">ویرایش کاربر</h4>
                            <h6 class="card-subtitle"> از فرم زیر برای ویرایش کاربر میتوانید استفاده کنید </h6>
                            <form method="POST" action="{{ route('panel.users.update', $user->id) }}" class="m-t-30">
                                @csrf
                                @method('PATCH')

                                <div class="form-group">
                                    <label for="name">نام کاربر</label>
                                    <input type="text" class="form-control" name="name" value="{{ $user->name }}" id="name" placeholder="نام کاربر را وارد کنید">
                                </div>
                                <div class="form-group">
                                    <label for="email">نام کاربری</label>
                                    <input type="text" class="form-control" name="email" value="{{ $user->email }}" readonly id="email" placeholder="نام کاربری را وارد کنید">
                                </div>
                                <div class="form-group">
                                    <label for="role">نقش کاربر</label>
                                    <select class="select2 form-control custom-select" name="role" id="role">
                                        <option value="0">نقش کاربر را وارد کنید</option>
                                        <option value="admin" {{ ($user->role == 'admin') ? 'selected' : ''}}>ادمین</option>
                                        <option value="author" {{ ($user->role == 'author') ? 'selected' : ''}}>نویسنده</option>
                                    </select>
                                    @error('role')
                                        <i class="badge badge-danger">{{ $message }}</i>
                                    @enderror
                                </div>
                                <div class="custom-control custom-checkbox mr-sm-2 m-b-15">
                                    <input type="checkbox" name="status" class="custom-control-input" {{ ($user->status == 1) ? 'checked' : ''}} id="status" value="1">
                                    <label class="custom-control-label" for="status">فعال / غیر فعال</label>
                                </div>
                                <button type="submit" class="btn btn-primary">ویرایش</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
