@extends('admin.template.layout')

@section('content')
    <div class="card mb-5">
        <div class="card-body">
            
              <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Add New SEO Meta Tag</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-primary" href="{{ route('admin.seo_meta_tags.index') }}"> Back</a>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.seo_meta_tags.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Page URL:</strong>
                    <input type="text" name="page_url" class="form-control" placeholder="e.g., /about-us">
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Meta Title:</strong>
                    <input type="text" name="meta_title" class="form-control" placeholder="Meta Title">
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Meta Description:</strong>
                    <textarea class="form-control" style="height:150px" name="meta_description" placeholder="Meta Description"></textarea>
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Meta Keywords (comma-separated):</strong>
                    <input type="text" name="meta_keywords" class="form-control" placeholder="keyword1, keyword2">
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </div>

    </form>
        </div>
    </div>
@stop

