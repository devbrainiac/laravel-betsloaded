@extends('admin.layouts.app')
@section('panel')

@push('style')
<style>
    .image-preview {
        width: 300px;
        height: 250px;
        border: 1px dashed #ccc;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 10px;
    }
    .image-preview img {
        max-width: 100%;
        max-height: 100%;
    }
    .form-section {
        display: none;
    }
    .form-section.active {
        display: block;
    }
</style>
@endpush

<div class="content">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="title">New Ad</h5>
                </div>

                <div class="card-body">
                    <!-- Ad Type Selector -->
                    <div class="form-group">
                        <label for="ad_type">Ad Type</label>
                        <select name="ad_type" id="ad_type" class="form-control">
                            <option value="image">Image Ad</option>
                            <option value="link">Link Ad</option>
                        </select>
                    </div>

                    <!-- Form for Image Ad -->
                    <form action="{{ route('admin.ads.add') }}" method="POST" enctype="multipart/form-data" class="form-section" id="image-ad-form">
                        @csrf
                        <input type="hidden" name="ad_type" value="image">

                        <!-- Image Upload -->
                        <div class="form-group">
                            <label for="ads_image" class="bmd-label-floating">Ads Image</label>
                            <div class="image-preview" id="imagePreview">
                                <span>Select Image</span>
                            </div>
                            <input type="file" name="ads_image" id="ads_image" class="form-control" accept="image/*" required>
                            <small class="text-danger">Header: 728px by 90px, Footer Sticky: 680px by 60px, Below View More/Above Free Punter: 300px by 250px</small>
                        </div>

                        <!-- Ads Position -->
                        <div class="form-group">
                            <label for="ads_position_image" class="bmd-label-floating">Ads Position</label>
                            <select name="ads_position" id="ads_position_image" class="form-control" required>
                                <option value="Header">Header</option>
                                <option value="Footer Sticky">Footer Sticky</option>
                                <option value="Below View More Prediction Button">Below View More Prediction Button</option>
                                <option value="Above Free Punter Picks">Above Free Punter Picks</option>
                            </select>
                        </div>

                        <!-- Website URL -->
                        <div class="form-group">
                            <label for="website_url_image" class="bmd-label-floating">Website URL (if any)</label>
                            <input type="url" name="website_url" id="website_url_image" class="form-control" value="{{ old('website_url') }}">
                        </div>

                        <!-- Contract Expiry -->
                        <div class="form-group">
                            <label for="contract_expiry_image" class="bmd-label-floating">Contract Expiry</label>
                            <input type="date" name="contract_expiry" id="contract_expiry_image" class="form-control" value="{{ old('contract_expiry') }}">
                        </div>

                        <br>
                        <button type="submit" class="btn btn-primary btn-round">Upload Image Ad</button>
                    </form>

                    <!-- Form for Link Ad -->
                    <form action="{{ route('admin.ads.add') }}" method="POST" class="form-section" id="link-ad-form">
                        @csrf
                        <input type="hidden" name="ad_type" value="link">

                        <!-- Website URL -->
                        <div class="form-group">
                            <label for="website_url_link" class="bmd-label-floating">Website URL</label>
                            <input type="url" name="website_url" id="website_url_link" class="form-control" value="{{ old('website_url') }}" required>
                        </div>

                        <!-- Anchor Text -->
                        <div class="form-group">
                            <label for="anchor_text" class="bmd-label-floating">Anchor Text (if any)</label>
                            <input type="text" name="anchor_text" id="anchor_text" class="form-control" value="{{ old('anchor_text') }}">
                        </div>

                        <!-- Contract Expiry -->
                        <div class="form-group">
                            <label for="contract_expiry_link" class="bmd-label-floating">Contract Expiry</label>
                            <input type="date" name="contract_expiry" id="contract_expiry_link" class="form-control" value="{{ old('contract_expiry') }}">
                        </div>
                        
                        <!-- Ads Position -->
                        <div class="form-group">
                            <label for="ads_position_link" class="bmd-label-floating">Ads Position</label>
                            <select name="ads_position_link" id="ads_position_link" class="form-control" required>
                                <option value="Header">Header</option>
                                <option value="Footer">Footer </option>
                                
                            </select>
                        </div>

                        <br>
                        <button type="submit" class="btn btn-primary btn-round">Add Link Ad</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('script')
<script>
    const adTypeSelect = document.getElementById('ad_type');
    const imageAdForm = document.getElementById('image-ad-form');
    const linkAdForm = document.getElementById('link-ad-form');

    function toggleForms() {
        if (adTypeSelect.value === 'image') {
            imageAdForm.classList.add('active');
            linkAdForm.classList.remove('active');
        } else {
            imageAdForm.classList.remove('active');
            linkAdForm.classList.add('active');
        }
    }

    adTypeSelect.addEventListener('change', toggleForms);
    // Show image form by default
    toggleForms();

    // Image preview for image ad
    document.getElementById('ads_image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('imagePreview');
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                preview.innerHTML = '';
                preview.appendChild(img);
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush

@endsection