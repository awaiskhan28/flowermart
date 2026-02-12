@extends("admin.template.layout")

@section('header')
@stop


@section('content')
    <div class="card mb-5">
      
        <div class="card-body">
            <form method="post" action="{{ url('/admin/faq/update') }}" id="admin-form" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" value="{{$faq->id}}">
                <div class="row  d-flex justify-content-between align-items-center">
                 
                    <div class="col-md-6 form-group">
                        <label>Question<b class="text-danger">*</b></label>
                        <input type="text" name="question" class="form-control jqv-input" data-jqv-required="true" value="{{$faq->title}}">
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Status</label>
                        <select name="active" class="form-control">
                            <option <?= $faq->active == 1 ? 'selected' : '' ?> value="1">Active</option>
                            <option <?= $faq->active == 0 ? 'selected' : '' ?> value="0">Inactive</option>
                        </select>
                    </div>
                   
                    <div class="col-md-12 form-group">
                        <label>Answer<b class="text-danger">*</b></label>
                        <textarea name="answer" class="form-control jqv-input" data-jqv-required="true">{!! $faq->description !!}</textarea>

                    </div>

                 
                    <div class="col-md-12 text-center mt-3">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@stop

@section('script')
    <script src="https://cdn.tiny.cloud/1/p8nc9fhsk5l6b5gztw6uyl0ph971ewrsg8cyf9ci6n1nt4gj/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        App.initFormView();

        // Initialize TinyMCE
        tinymce.init({
            selector: 'textarea[name="answer"]',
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
            setup: function (editor) {
                editor.on('change', function () {
                    tinymce.triggerSave(); // Updates the textarea value
                });
            }
        });

        $('body').off('submit', '#admin-form');
        $('body').on('submit', '#admin-form', function(e) {
            e.preventDefault();

            // Ensure TinyMCE updates textarea before submission
            tinymce.triggerSave();

            var $form = $(this);
            var formData = new FormData(this);

            App.loading(true);
            $form.find('button[type="submit"]')
                .text('Saving')
                .attr('disabled', true);

            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $form.attr('action'),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                dataType: 'json',
                timeout: 600000,
                success: function(res) {
                    App.loading(false);

                    if (res['status'] == 0) {
                        if (typeof res['errors'] !== 'undefined') {
                            var error_def = $.Deferred();
                            var error_index = 0;
                            jQuery.each(res['errors'], function(e_field, e_message) {
                                if (e_message != '') {
                                    $('[name="' + e_field + '"]').eq(0).addClass('is-invalid');
                                    $('<div class="invalid-feedback">' + e_message + '</div>')
                                        .insertAfter($('[name="' + e_field + '"]').eq(0));
                                    if (error_index == 0) {
                                        error_def.resolve();
                                    }
                                    error_index++;
                                }
                            });
                            error_def.done(function() {
                                var error = $form.find('.is-invalid').eq(0);
                                $('html, body').animate({
                                    scrollTop: (error.offset().top - 100),
                                }, 500);
                            });
                        } else {
                            var m = res['message'];
                            App.alert(m, 'Oops!');
                        }
                    } else {
                        App.alert('Success',res['message'],{
                            message: res['message'],
                            title: 'Success',
                            callback: function() {
                                // Redirect to FAQ list or detail on OK button click
                                window.location.href = '/admin/faq';
                            }
                        });
                        setTimeout(function() {
                            if (res['data'] && res['data']['id']) {
                                //const faqUrl = `/admin/faq/${res['data']['id']}`;
                                // window.location.href = faqUrl;
                                 window.location.href = '/admin/faq';
                            } else {
                                // fallback: redirect to FAQ list if no id returned
                                window.location.href = '/admin/faq';
                            }
                        }, 1500);
                    }

                    $form.find('button[type="submit"]')
                        .text('Save')
                        .attr('disabled', false);
                },
                error: function(e) {
                    App.loading(false);
                    $form.find('button[type="submit"]')
                        .text('Save')
                        .attr('disabled', false);
                    App.alert(e.responseText, 'Oops!');
                }
            });
        });


    </script>
@stop
