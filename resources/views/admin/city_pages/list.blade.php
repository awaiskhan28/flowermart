@extends('admin.template.layout')

@section('header')
    <link rel="stylesheet" type="text/css" href="{{ asset('admin_assets/plugins/table/datatable/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin_assets/plugins/table/datatable/custom_dt_customer.css') }}">
@stop

@section('content')
    <div class="card mb-5">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Total: <b class="primary-color">{{ $cityPages->count() }}</b> City Pages</h3>
            @if(GetUserPermissions('city_pages_view'))
                <a href="{{ url('admin/city_pages/create') }}" class="btn-custom btn mr-2 mt-2 mb-2">
                    <i class="fa-solid fa-plus"></i> Create City Page
                </a>
            @endif
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-condensed table-striped table-bordered" id="example2">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Page Title</th>
                            <th>Slug</th>
                            <th>Meta Title</th>
                            <th>Cities</th>
                            <th>Created At</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cityPages as $index => $page)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $page->title }}</td>
                                <td>{{ $page->slug }}</td>
                                <td>{{ $page->meta_title }}</td>
                                <td>
                                    @foreach ($page->cities as $city)
                                        <span class="badge badge-primary">{{ $city->name }}</span>
                                    @endforeach
                                </td>
                                <td>{{ web_date_in_timezone($page->created_at, config('global.datetime_format')) }}</td>
                                <td>
                                    <label class="switch s-icons s-outline s-outline-warning mt-2 mb-2">
                                        <input type="checkbox" class="change_status"
                                            data-id="{{ $page->id }}"
                                            data-url="{{ url('admin/city_pages/change_status') }}"
                                            {{ $page->is_active ? 'checked' : '' }}>
                                        <span class="slider round"></span>
                                    </label>
                                </td>
                                <td class="text-center">
                                    <div class="dropdown custom-dropdown">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink{{ $index }}"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="flaticon-dot-three"></i>
                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink{{ $index }}">
                                            @if(GetUserPermissions('city_pages_view'))
                                                <a class="dropdown-item" href="{{ url('admin/city_pages/edit/' . $page->id) }}">
                                                    <i class="fal fa-edit"></i> Edit
                                                </a>
                                            @endif
                                            @if(GetUserPermissions('city_pages_delete'))
                                                <a class="dropdown-item" data-role="unlink"
                                                    data-message="Do you want to remove this City Page?"
                                                    href="{{ url('admin/city_pages/delete/' . $page->id) }}">
                                                    <i class="fal fa-trash"></i> Delete
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop

@section('script')
    <script src="{{ asset('admin-assets/plugins/table/datatable/datatables.js') }}"></script>
    <script>
        $('#example2').DataTable({
            "paging": true,
            "searching": true,
            "iDisplayLength": {{ config('global.admin_per_pageitems') }},
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
        });
    </script>
@stop
