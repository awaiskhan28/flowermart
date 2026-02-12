<legend>Price, Inventory &amp; Images</legend>
<hr>
<div class="form-row">
    <div class="col-lg-3">
        <div class="form-group profile-form">
            <label>Regular Price <span class="text-danger">*</span></label>
            <input type="text" name="regular_price" oninput="validateNumber(this);" id="regular_price"
                value="{{ $regular_price }}" class="form-control" data-role="regular-price" {{ $readonly }} />
        </div>
    </div>
    <div class="col-lg-3">
        <div class="form-group profile-form">
            <label>Sale Price <span class="text-danger">*</span></label>
            <input type="text" name="sale_price" oninput="validateNumber(this);" data-parsley-lt="#regular_price"
                id="sale_price" value="{{ $sale_price }}" class="form-control" data-role="sale-price"
                {{ $readonly }} />
        </div>
    </div>
    <div class="col-lg-3">
        <div class="form-group profile-form">
            <label>Stock Quantity <span class="text-danger">*</span></label>
            <input type="number" name="stock_quantity" value="{{ $stock_quantity }}" min="0"
                class="form-control" data-role="stock_quantity" {{ $readonly }} />
        </div>
    </div>



    <div class="col-lg-12">
        <div class="form-group profile-form">
            <label>Short Description <span class="text-danger"></span></label>
            <textarea name="product_desc" class="form-control product_desc" id="product_desc" data-role="product_desc">{{ $product_desc }}</textarea>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="form-group profile-form">
            <label>Description <span class="text-danger"></span></label>
            <textarea type="text" id="description" name="product_full_descr" class="form-control description"
                data-role="product_full_descr" {{ $readonly }} />{{ $product_desc_full }}</textarea>
        </div>
    </div>


    <div class="col-md-12 form-group">
        <label>Addition Info<b class="text-danger"></b></label>
        <textarea name="shipment_and_policies" id="addition_info" class="form-control addition_info">
                                {{ $shipment_and_policies }}
                            </textarea>
    </div>

    <div class="row ">
        {{-- <div class="col-lg-6">
                                <label>Youtube Link<b class="text-danger"></b></label>
                                <input type="text" name="youtube_link" class="form-control jqv-input" data-jqv-required="true"
                                    value="{{ $youtube_link }}">
                               </div> --}}

        <div class="col-lg-6">
            <div class="upload-product-img">
                <label for="" class="">Video</label>
                <div id="product-simple-images" class="upload-img-product-items">

                    <div class="image_wrap">
                        <label class="Pic_upload">
                            <input type="file" name="product_video" class="form-control" accept="video/*" />

                            <i class="ti-plus"></i>
                        </label>
                    </div>

                </div>

                @if ($product?->video)
                    <a href="{{ get_uploaded_image_url($product?->video, 'product_image_upload_dir') }}">View</a>
                @endif


            </div>

        </div>
    </div>


    <div class="form-row mt-3">
        <div class="col-lg-6">
            <div class="upload-product-img">
                <label for="" class="">Thumbnail</label>
                <div id="product-simple-images" class="upload-img-product-items">

                    <div class="uploaded-prev-imd input-upload-file-column" <?php echo $readonly ? 'style="display:none;"' : ''; ?>>

                        <div class="image_wrap">
                            <label class="Pic_upload">
                                <input type="file" name="thumbnail" class="upload_pro form-control"
                                    data-role="product-img-upload" multiple
                                    data-parsley-fileextension="webp"
                                    data-parsley-fileextension-message="Only .webp files are supported"
                                    {{ isset($product) && $product != '' ? '' : 'required' }} />
                                <i class="ti-plus"></i>
                            </label>
                        </div>

                    </div>

                    @if ($product?->thumbnail)
                        <div class="uploaded-prev-imd">

                            <img src="{{ get_uploaded_image_url($product?->thumbnail, 'product_image_upload_dir') }}"
                                width="100" height="100">
                            <div class="del-product-img" data-role="product-img-trash" role="button"
                                data-image-file="{{ $product?->thumbnail }}" <?php echo $readonly ? 'data-disabled="1"' : ''; ?>><i
                                    class="far fa-trash-alt"></i> Delete</div>
                        </div>
                    @endif


                </div>
                <small class="text-info">
                    Maximum size should be 2MB.<br> Allowed type is webp.
                </small>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="upload-product-img">
                <label for="" class="">Upload Images (Maximum 5 images)</label>
                <div id="product-simple-images" class="upload-img-product-items">



                    <div class="uploaded-prev-imd input-upload-file-column" <?php echo $readonly ? 'style="display:none;"' : ''; ?>>

                        <div class="image_wrap">
                            <label class="Pic_upload">
                                <input counter="0" type="file" name="product_simple_image[]"
                                    class="upload_pro form-control" data-role="product-img-upload" multiple
                                    data-parsley-fileextension="webp"
                                    data-parsley-fileextension-message="Only .webp files are supported" />
                                <i class="ti-plus"></i>
                            </label>
                        </div>

                    </div>
                    @foreach (json_decode($product?->product_image) ?? [] as $key => $value)
                        <div class="uploaded-prev-imd">

                            <img src="{{ get_uploaded_image_url($value, 'product_image_upload_dir') }}" width="100"
                                height="100">
                            <div class="del-product-img" data-role="product-img-trash" role="button"
                                data-image-file="{{ $value }}" <?php echo $readonly ? 'data-disabled="1"' : ''; ?>><i
                                    class="far fa-trash-alt"></i> Delete</div>
                        </div>
                    @endforeach

                </div>
                <small class="text-info">
                    Maximum size should be 2MB.<br> Allowed type is webp.
                </small>
            </div>
        </div>


        <div class="col-lg-6">
            <div class="form-group profile-form mt-2">
                <label>Image Alt <span class="text-danger">*</span></label>
                <input type="text" name="img_alt" value="{{ $img_alt }}" class="form-control" />
            </div>
        </div>
    </div>
    <input type="hidden" name="image_counter" value="0" id="image_counter">
</div>
<!-- Fancybox CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />

<!-- Fancybox JS -->
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>
<script>
    Fancybox.bind("[data-fancybox]", {
        // Custom options
    });
</script>
