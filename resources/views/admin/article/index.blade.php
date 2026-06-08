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
                                    <a href="{{ route('panel.admin') }}">داشبورد</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">دسته بندی ها</li>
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
                            <h4 class="card-title">General Form</h4>
                            <h6 class="card-subtitle"> All with bootstrap element classies </h6>
                            <table id="zero_config" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>شناسه مقاله</th>
                                        <th>دسته بندی</th>
                                        <th>عنوان مقاله</th>
                                        <th>slug مقاله</th>
                                        <th>وضعیت</th>
                                        <th>تعداد بازدید</th>
                                        <th>تاریح ایجاد مقاله</th>
                                        <th>عملیات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($articles as $article)
                                        <tr>
                                            <td>{{ $article->id }}</td>
                                            <td>{{ $article->category->name }}</td>
                                            <td>{{ $article->title }}</td>
                                            <td>{{ $article->slug }}</td>
                                            <td>{{ $article->status == 1 ? 'فعال' : 'غیرفعال' }}</td>
                                            <td>{{ $article->views }}</td>
                                            <td>{{ $article->created_at->diffForHumans()}}</td>
                                            <td>
                                                <a href="{{ route('panel.articles.edit', $article->id) }}" class="btn btn-primary">ویرایش</a>
                                                <form onclick="return confirm('آیا مطمئن هستید؟')" action="{{ route('panel.articles.destroy', $article->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')

                                                    <input type="submit" class="btn btn-danger" value="حذف">
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>شناسه مقاله</th>
                                        <th>دسته بندی</th>
                                        <th>عنوان مقاله</th>
                                        <th>slug مقاله</th>
                                        <th>وضعیت</th>
                                        <th>تعداد بازدید</th>
                                        <th>تاریح ایجاد مقاله</th>
                                        <th>عملیات</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('footer_script')
    <script src="/admin/extra-libs/DataTables/datatables.min.js"></script>
    <script src="/admin/js/pages/datatable/datatable-basic.init.js"></script>
@endsection
