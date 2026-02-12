@extends("admin.template.layout")

@section("header")
    <link rel="stylesheet" href="{{ asset('admin_assets/plugins/table/datatable/datatables.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_assets/plugins/table/datatable/custom_dt_customer.css') }}">
@stop

@section("content")
<div class="card mb-5">
    <div class="card-body">
        <div class="dataTables_wrapper container-fluid dt-bootstrap4">
                <table class="table table-condensed table-striped" id="example2">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Customer name</th>
                            <th>Rating</th>
                            <th width="30%">Comment</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($list as $index => $item)
                            <tr>
                                <td>{{ $item->iteration}}</td>
                                <td>{{ get_date_in_timezone($item->created_at) }}</td>
                                <td>{{ rating_type($item->type) }}<br><strong>{{ $item->name_product }}</strong></td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->rating }}</td>
                                <td>{{ $item->comment }}</td>
                                <td class="text-center">
                                    <div class="dropdown custom-dropdown">
                                        <a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                                            <i class="flaticon-dot-three"></i>
                                        </a>
                                        <div class="dropdown-menu">
                                            @if(!$item->reply)
                                                {{-- <a class="dropdown-item edit-message" data-message="{{ $item->comment }}" data-ratingid="{{ $item->id }}" href="javascript:void(0)"><i class="flaticon-pencil-1"></i> Reply</a> --}}
                                            @else
                                                {{-- <a class="dropdown-item" href="{{ url('admin/rating/view_reply/'.$item->id) }}"><i class="flaticon-pencil-1"></i> View Reply</a> --}}
                                            @endif
                                            <a class="dropdown-item" data-role="unlink" data-message="Do you want to remove this details?" href="{{ url('admin/rating/delete/'.$item->id) }}"><i class="flaticon-delete-1"></i> Delete</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="text-right">
                    {{ $list->links() }}
                </div>
           
        </div>
    </div>
</div>

<!-- Reply Modal -->
<div class="modal" id="editcomment">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Reply</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form id="messageedit" method="POST" action="{{ url('admin/reply_comment') }}" enctype="multipart/form-data" data-parsley-validate>
                @csrf
                <input type="hidden" name="commentid" id="comment_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Reply Comment <b class="text-danger">*</b></label>
                        <input type="text" name="reply" class="form-control" required data-parsley-required-message="Enter Comment">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop

@section("script")
<script src="{{ asset('admin-assets/plugins/table/datatable/datatables.js') }}"></script>
<script>
$(function() {
    // Open modal with correct comment ID
    $('body').on('click', '.edit-message', function() {
        const ratingId = $(this).data('ratingid');
        $('#comment_id').val(ratingId);
        $('#editcomment').modal('show');
    });

    // Submit reply form via AJAX
    $('body').on('submit', '#messageedit', function(e) {
        e.preventDefault();
        const $form = $(this);
        const formData = new FormData(this);

        $('.invalid-feedback').remove();
        App.loading(true);

        $form.find('button[type="submit"]').text('Saving...').prop('disabled', true);

        $.ajax({
            type: 'POST',
            url: $form.attr('action'),
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(res) {
                App.loading(false);

                if (res.status === 0 && res.errors) {
                    $.each(res.errors, function(field, message) {
                        const input = $(`[name="${field}"]`).first();
                        input.addClass('is-invalid');
                        input.after(`<div class="invalid-feedback">${message}</div>`);
                    });
                    const firstError = $form.find('.is-invalid').first();
                    $('html, body').animate({ scrollTop: firstError.offset().top - 100 }, 500);
                } else if (res.status === 0) {
                    App.alert(res.message, 'Oops!');
                } else {
                    App.alert(res.message);
                    setTimeout(() => window.location.href = "{{url('/admin/rating')}}", 1500);
                }

                $form.find('button[type="submit"]').text('Save').prop('disabled', false);
            },
            error: function(e) {
                App.loading(false);
                App.alert(e.responseText, 'Oops!');
                $form.find('button[type="submit"]').text('Save').prop('disabled', false);
            }
        });
    });
});
</script>
@stop
