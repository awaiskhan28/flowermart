@extends('admin.template.layout')


@section('content')
   <div class="card">
    <div class="card-body">
        <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>SEO Meta Tags Management</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-success" href="{{ route('admin.seo_meta_tags.create') }}"> Create New Meta Tag</a>
            </div>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Page URL</th>
            <th>Meta Title</th>
            <th>Meta Description</th>
            <th>Meta Keywords</th>
            <th width="280px">Action</th>
        </tr>
        @foreach ($metaTags as $metaTag)
        <tr>
            <td>{{ $loop->iteration }}</td> {{-- You'd need to define $i in the controller or use a loop index if you want numbering --}}
            <td>{{ $metaTag->page_url }}</td>
            <td>{{ $metaTag->meta_title }}</td>
            <td>{{ Str::limit($metaTag->meta_description, 50) }}</td>
            <td>{{ $metaTag->meta_keywords }}</td>
            <td>
                <form action="{{ route('admin.seo_meta_tags.destroy',$metaTag->id) }}" method="POST">
                    {{-- <a class="btn btn-info" href="{{ route('admin.seo_meta_tags.show',$metaTag->id) }}">Show</a> --}}
                    <a class="btn btn-primary" href="{{ route('admin.seo_meta_tags.edit',$metaTag->id) }}">Edit</a>
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
    </div>
   </div>
@stop

