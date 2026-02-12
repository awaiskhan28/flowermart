@extends('admin.template.layout')

@section('header')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.css">
    <script src="https://cdn.jsdelivr.net/npm/tinymce@5.9.1/tinymce.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@stop

@section('content')
    <div class="card mb-5">
        <div class="card-body">
            <form method="post" id="admin-form" action="{{ url('admin/city_pages/save') }}" enctype="multipart/form-data"
                data-parsley-validate="true">
                @csrf
                <input type="hidden" name="id" value="{{ $cityPage->id ?? '' }}">

                <div class="row">
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label>Page Title <b class="text-danger">*</b></label>
                            <input type="text" name="title" class="form-control" required
                                value="{{ $cityPage->title ?? '' }}">
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="form-group">
                            <label>Slug <b class="text-danger">*</b></label>
                            <input type="text" name="slug" id="slug" class="form-control" required
                                value="{{ $cityPage->slug ?? '' }}">
                        </div>
                    </div>

                    {{-- <div class="col-lg-12">
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control description">{{ $cityPage->description ?? '' }}</textarea>
                        </div>
                    </div> --}}


                    <div class="col-lg-6">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="is_active" class="form-control">
                                <option value="1"
                                    {{ isset($cityPage->is_active) && $cityPage->is_active == 1 ? 'selected' : '' }}>Active
                                </option>
                                <option value="0"
                                    {{ isset($cityPage->is_active) && $cityPage->is_active == 0 ? 'selected' : '' }}>Inactive
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label>Select City <b class="text-danger">*</b></label>
                            <select name="cities[]" class="form-control" required>
                                @foreach ($cities as $city)
                                    <option value="{{ $city->id }}"
                                        {{ (isset($selectedCities) && in_array($city->id, $selectedCities)) || $loop->first ? 'selected' : '' }}>
                                        {{ $city->name }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-info">Choose a specific city or "All" to apply globally.</small>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="form-group">
                            <label>Meta Title</label>
                            <input type="text" name="meta_title" class="form-control"
                                value="{{ $cityPage->meta_title ?? '' }}">
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="form-group">
                            <label>Meta Keyword</label>
                            <input type="text" name="meta_keyword" class="form-control"
                                value="{{ $cityPage->meta_keyword ?? '' }}">
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="form-group">
                            <label>Meta Description</label>
                            <textarea name="meta_description" class="form-control meta_description">{{ $cityPage->meta_description ?? '' }}</textarea>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="form-group">
                            <label>Page Description</label>
                            <textarea name="page_description" class="form-control page_description">{{ $cityPage->page_description ?? '' }}</textarea>
                        </div>
                    </div>

                    {{-- <div class="col-lg-12">
                    <div class="form-group">
                        <label>Select Cities <b class="text-danger">*</b></label>
                        <select name="cities[]" class="form-control" multiple required>
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}" {{ isset($selectedCities) && in_array($city->id, $selectedCities) ? 'selected' : '' }}>{{ $city->name }}</option>
                            @endforeach
                        </select>
                        <small class="text-info">Hold Ctrl/Command to select multiple cities. Select "All" for global visibility.</small>
                    </div>
                </div> --}}


                    <div class="col-lg-12 mt-2">
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@stop


@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        $(document).ready(function() {
            const $slug = $('input[name="slug"]');

            // Slug generator function
            function generateSlug(str) {
                return str
                    .toString()
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '') // Remove accents
                    .replace(/[^\w\s-]/g, '') // Remove non-word chars
                    .trim()
                    .replace(/\s+/g, '-') // Replace spaces with -
                    .replace(/-+/g, '-') // Replace multiple - with single -
                    .toLowerCase();
            }

            // Mark slug as modified manually if changed
            $slug.on('input', function() {
                const cleanedSlug = generateSlug($(this).val());
                $(this).val(cleanedSlug);
                $(this).data('modified', true);
            });

            // Auto-generate slug from title if not manually modified
            const $title = $('input[name="title"]');
            $title.on('input', function() {
                if (!$slug.data('modified')) {
                    const cleanedSlug = generateSlug($(this).val());
                    $slug.val(cleanedSlug);
                }
            });
        });

        tinymce.init({
            selector: 'textarea.page_description',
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
            height: 300
        });

        // AJAX form submission
        $('#admin-form').on('submit', function(e) {
            e.preventDefault();
            tinymce.triggerSave();
            let form = $(this);
            let submitBtn = form.find('button[type="submit"]');
            submitBtn.attr('disabled', true).text('Submitting...');

            $.ajax({
                url: form.attr('action'),
                method: "POST",
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.status === 1) {
                        toastr.success(res.message);
                        setTimeout(() => {
                            window.location.href = "{{ url('admin/city_pages') }}";
                        }, 1500);
                    } else {
                        toastr.error(res.message || 'Something went wrong!');
                        submitBtn.removeAttr('disabled').text('Submit');
                    }
                },
                error: function(xhr) {
                    let msg = 'An error occurred. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    toastr.error(msg);
                    submitBtn.removeAttr('disabled').text('Submit');
                }
            });
        });
    </script>
@stop
