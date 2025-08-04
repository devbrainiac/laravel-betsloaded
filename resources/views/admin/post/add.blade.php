@extends('admin.layouts.app')
@section('panel')

@push('style')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css">
<style>
    .tagify{
        padding: 4px !important;
    }
</style>
@endpush

<div class="content">
    <div class="row">
        <div class="col-lg-12">
        <form action="{{ route('admin.post.submit') }}" method="POST" enctype="multipart/form-data">
    @csrf


                <div class="card ">

                    <div class="card-header ">
                    </div>

                    <div class="card-body ">
                        
                    <div class="row">
                        <div class="col-md-6 pr-1">
                            <div class="form-group">
                                <label class="required">Post Title</label>
                                <input type="text" class="form-control" name="title">
                            </div>
                        </div>
                        <div class="col-md-6 pl-1">
                            <div class="form-group">
                                <label>Slug</label>
                                <input type="text" class="form-control" name="slug" disabled>
                            </div>
                        </div>
                    </div>


                    <div class="row">
                    <div class="col-md-12">
                                <div class="form-group">
                                    <label>@lang('Content') <span class="text--danger">*</span></label>
                                    <textarea class="form-control nicEdit" name="body" rows="10" placeholder="@lang('Your post content')"></textarea>
                                </div>
                            </div>
                    </div>


                    <div class="row">
                            <div class="col-xl-4">
                                <div class="form-group">
                                    <label>SEO Image</label>
                                    <div class="image--uploader w-100">
    <div class="image-upload-wrapper">
        <div class="image-upload-preview"  style="">
        </div>
        <div class="image-upload-input-wrapper">
            <input type="file" class="image-upload-input" name="image_input" id="image-upload-input1" accept=".png, .jpg, .jpeg">
            <label for="image-upload-input1" class="bg--primary"><i class="la la-cloud-upload"></i></label>
        </div>
    </div>

        <div class="mt-2">
            <small class="mt-3 text-muted"> Supported Files:                <b>.png, .jpg, .jpeg.</b>  Image will be resized into <b>1180x600</b>px             </small>
        </div>

</div>

                                </div>
                            </div>

                            <div class="col-xl-8 mt-xl-0 mt-4">
                            <div class="form-group">
                                    <label class="required">@lang('Meta Keywords')</label>
                                    <small class="ms-2 mt-2  ">@lang('Separate multiple keywords by') <code>,</code>(@lang('comma')) @lang('or') <code>@lang('enter')</code> @lang('key')</small>
                                    <input name="meta_keywords" class="form-control" style="padding: 0px 0px !important;" id="meta_keywords">
                                </div>
                               <div class="form-group">
                                    <label for="social_title" class="required">Meta Title</label>
                                    <input type="text" class="form-control" name="meta_title" required="" id="meta_title">
                                </div>
                                <div class="form-group">
                                    <label for="social_description" class="required">Meta Description</label>
                                    <textarea name="meta_description" rows="3" class="form-control" required="" id="meta_description"></textarea>
                                </div>
                                                                    <div class="form-group">
                                        <button type="submit" class="btn btn--primary w-100 h-45">Submit</button>
                                    </div>
                                                            </div>
                        </div>


                    </div>

                </div>

            </form>
        </div>
    </div>
</div>

@endsection


@push('script')

<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let metaKeywordsInput = document.querySelector('#meta_keywords');
        new Tagify(metaKeywordsInput, {
            whitelist: [],
            dropdown: { enabled: 1 }
        });
    });
</script>


<script>
    document.addEventListener("DOMContentLoaded", function () {
        const titleInput = document.querySelector('input[name="title"]');
        const slugInput = document.querySelector('input[name="slug"]');

        titleInput.addEventListener('input', function () {
            let slug = titleInput.value
                .toLowerCase()
                .replace(/[^\w\s-]/g, '') // Remove special characters
                .replace(/\s+/g, '-') // Replace spaces with hyphens
                .trim();
            slugInput.value = slug;
        });
    });
</script>



<script>
    document.addEventListener("DOMContentLoaded", function () {
        const imageInput = document.getElementById('image-upload-input1');
        const imagePreview = document.querySelector('.image-upload-preview');

        imageInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                let reader = new FileReader();
                reader.onload = function (e) {
                    imagePreview.style.backgroundImage = `url(${e.target.result})`;
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });
</script>



@endpush