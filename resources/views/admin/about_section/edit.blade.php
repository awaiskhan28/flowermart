@extends('admin.template.layout')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="container">
    <h2>Edit Home Section</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.about_section.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <h4>About Section</h4>
        <div class="form-group">
            <label>About Title</label>
            <input type="text" name="about_title" class="form-control" value="{{ old('about_title', $home->about_title ?? '') }}">
        </div>

        <div class="form-group">
            <label>About Highlight</label>
            <input type="text" name="about_highlight" class="form-control" value="{{ old('about_highlight', $home->about_highlight ?? '') }}">
        </div>

        <div class="form-group">
            <label>About Description</label>
            <textarea name="about_description" id="description" class="form-control description" rows="5">{{ old('about_description', $home->about_description ?? '') }}</textarea>
        </div>

        <div class="form-group">
            <label>Experience Years</label>
            <input type="text" name="experience_years" class="form-control" value="{{ old('experience_years', $home->experience_years ?? '') }}">
        </div>

        <div class="form-group">
            <label>Button Text</label>
            <input type="text" name="button_text" class="form-control" value="{{ old('button_text', $home->button_text ?? '') }}">
        </div>

        <div class="form-group">
            <label>Button Link</label>
            <input type="text" name="button_link" class="form-control" value="{{ old('button_link', $home->button_link ?? '') }}">
        </div>

        <h4>Images</h4>
        @for ($i = 1; $i <= 3; $i++)
            <div class="form-group">
                <label>About Image {{ $i }}</label>
                <input type="file" name="about_img{{ $i }}" class="form-control-file">
                @if(!empty($home->{'about_img' . $i}))
<img src="{{ get_uploaded_image_url($home->{'about_img' . $i}, 'user_image_upload_dir') }}" alt="About Image {{ $i }}" style="max-width: 200px; margin-top: 10px;">
                @endif
            </div>
        @endfor

        <h4>Counters</h4>
        @for ($i = 1; $i <= 4; $i++)
            <div class="form-group">
                <label>Counter {{ $i }} Value</label>
                <input type="text" name="counter_{{ $i }}" class="form-control" value="{{ old('counter_' . $i, $home->{'counter_' . $i} ?? '') }}">
            </div>
        @endfor

        <button type="submit" class="btn btn-primary mt-3">Update</button>
    </form>
</div>
    </div>
</div>

@endsection
@section('script')
<script src="https://cdn.jsdelivr.net/npm/tinymce@5.9.1/tinymce.min.js"></script>

    <script>
      $(document).ready(function() {
     tinymce.init({
        selector: 'textarea.description',
        height: 300,
        plugins: [
                'advlist', 'autolink', 'link', 'image', 'lists', 'charmap', 'preview', 'anchor', 'pagebreak',
                'searchreplace', 'wordcount', 'visualblocks', 'code', 'fullscreen', 'insertdatetime', 'media',
                'table', 'emoticons', 'template', 'help'
            ],
            toolbar: 'undo redo | styles | bold italic | alignleft aligncenter alignright alignjustify | ' +
                'bullist numlist outdent indent | link image | print preview media fullscreen | ' +
                'forecolor backcolor emoticons | help',
            menu: {
                favs: {
                    title: 'My Favorites',
                    items: 'code visualaid | searchreplace | emoticons'
                }
            },
            menubar: 'favs file edit view insert format tools table help',
            content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }',
            link_auto_convert_url: false,
            remove_script_host: false,
            auto_cleanup_word: false,
            relative_urls: false,
            convert_urls: false,
            verify_html: false,
            convert_newlines_to_brs: false,
     
    });
})
</script>
    @endsection