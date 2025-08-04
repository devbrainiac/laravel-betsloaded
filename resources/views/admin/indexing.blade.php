@extends('admin.layouts.app')

@push('style')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slim-select/2.9.0/slimselect.min.css">
<style>
    .tagify {
        padding: 4px !important;
    }
    .ss-main {
        line-height: normal;
        height: auto;
        font-size: .8571em;
        border: 1px solid #e3e3e3;
        border-radius: 30px;
        padding: 10px 18px;
    }
    .table-option-btn {
        padding: 8px 8px;
        margin: 0;
        background: transparent;
        border: 1px solid #ced4da;
        font-size: 14px;
        border-radius: 5px;
        color: #6c757d;
        line-height: 1;
        transition: all linear 0.3s;
    }
    .table-options input.form-control,
    .table-options select.form-control {
        height: 32px !important;
        border: 1px solid #ced4da !important;
        padding-inline: 12px;
        font-size: 14px;
        color: #6c757d;
    }
    .table-option-btn:hover {
        border-color: #4634ff;
    }
    .table-options select {
        font-size: 14px;
        padding: 8px 8px;
        line-height: 1;
        padding-right: 30px;
        width: max-content !important;
        color: #6c757d;
        background-position: right .5rem center;
        background-blend-mode: hard-light;
    }
    .table-options select:focus,
    .table-options input.form-control:focus {
        box-shadow: none;
        border-color: #4634ff !important;
    }
    .top-filter-title {
        font-size: 13px;
    }
    input[type="range"]:active,
    input[type="range"]:focus {
        box-shadow: none;
    }
    .orientation-sample.portrait {
        width: 40px;
        height: 65px;
        border: 1px solid #cecece;
    }
    .orientation-sample.landscape {
        height: 40px;
        width: 65px;
        border: 1px solid #cecece;
    }
    @media(max-width: 1199px) {
        .table-options select {
            font-size: 12px;
            padding: 6px 6px;
            padding-right: 24px;
            background-position: right .3rem center;
        }
        .table-option-btn {
            padding: 6px 6px;
            font-size: 12px;
        }
        .table-options input.form-control,
        .table-options select.form-control {
            height: 30px !important;
            max-width: 140px;
        }
    }
</style>
@endpush

@section('panel')
<div class="content">
    <div class="row">
        <div class="col-lg-12">
            @switch($mode)
                @case('add')
                    <div class="card b-radius--10">
                        <div class="card-body">
                            <form id="add-indexing-form" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="action" value="add">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Keyword Name <span class="text--danger">*</span></label>
                                            <input type="text" class="form-control @error('keyword') is-invalid @enderror" name="keyword" value="{{ old('keyword') }}" required>
                                            @error('keyword')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Slug <span class="text--danger">*</span></label>
                                            <input type="text" class="form-control @error('slug') is-invalid @enderror" name="slug" value="{{ old('slug') }}" required>
                                            @error('slug')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="required">Meta Keywords</label>
                                            <small class="ms-2 mt-2">Separate multiple keywords by <code>,</code>(comma) or <code>enter</code> key</small>
                                            <input name="meta_keywords" class="form-control @error('meta_keywords') is-invalid @enderror" id="add-meta-keywords" value="{{ old('meta_keywords') }}">
                                            @error('meta_keywords')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Meta Title <span class="text--danger">*</span></label>
                                            <input type="text" class="form-control @error('meta_title') is-invalid @enderror" name="meta_title" value="{{ old('meta_title') }}" required>
                                            @error('meta_title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Meta Description <span class="text--danger">*</span></label>
                                            <textarea name="meta_description" rows="3" class="form-control @error('meta_description') is-invalid @enderror" required>{{ old('meta_description') }}</textarea>
                                            @error('meta_description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Footer Content <span class="text--danger">*</span></label>
                                            <textarea class="form-control nicEdit @error('content') is-invalid @enderror" name="content" rows="10" id="add-content" placeholder="Your footer content">{{ old('content') }}</textarea>
                                            @error('content')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn--primary h-45">Submit</button>
                                    <a href="{{ route('admin.indexing.index') }}" class="btn btn--secondary h-45">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                    @break

                @case('edit')
                    <div class="card b-radius--10">
                        <div class="card-body">
                            <form id="edit-indexing-form" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="action" value="edit">
                                <input type="hidden" name="id" value="{{ $editData->id }}">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Keyword Name <span class="text--danger">*</span></label>
                                            <input type="text" class="form-control @error('keyword') is-invalid @enderror" name="keyword" value="{{ old('keyword', $editData->keyword) }}" required>
                                            @error('keyword')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Slug <span class="text--danger">*</span></label>
                                            <input type="text" class="form-control @error('slug') is-invalid @enderror" name="slug" value="{{ old('slug', $editData->slug) }}" required>
                                            @error('slug')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="required">Meta Keywords</label>
                                            <small class="ms-2 mt-2">Separate multiple keywords by <code>,</code>(comma) or <code>enter</code> key</small>
                                            <input name="meta_keywords" class="form-control @error('meta_keywords') is-invalid @enderror" id="edit-meta-keywords" value="{{ old('meta_keywords', $editData->meta_keywords) }}">
                                            @error('meta_keywords')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Meta Title <span class="text--danger">*</span></label>
                                            <input type="text" class="form-control @error('meta_title') is-invalid @enderror" name="meta_title" value="{{ old('meta_title', $editData->meta_title) }}" required>
                                            @error('meta_title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Meta Description <span class="text--danger">*</span></label>
                                            <textarea name="meta_description" rows="3" class="form-control @error('meta_description') is-invalid @enderror" required>{{ old('meta_description', $editData->meta_description) }}</textarea>
                                            @error('meta_description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Footer Content <span class="text--danger">*</span></label>
                                            <textarea class="form-control nicEdit @error('content') is-invalid @enderror" name="content" rows="10" id="edit-content">{{ old('content', $editData->content) }}</textarea>
                                            @error('content')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn--primary h-45">Submit</button>
                                    <a href="{{ route('admin.indexing.index') }}" class="btn btn--secondary h-45">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                    @break

                @default
                    </br></br></br>
                    <a href="{{ route('admin.indexing.index', ['mode' => 'add']) }}">
                        <button class="btn btn--primary btn-round text-white pull-right addBtn">
                            <i class="now-ui-icons ui-1_simple-add"></i> Add Package
                        </button>
                    </a>
                    </br></br></br>
                    @php
                        $request = request();
                        $tableName = 'indexing';

                        $tableConfiguration = tableConfiguration($tableName);

                        $columns = collect([
                            prepareTableColumn('keyword', 'Keyword', '$item->keyword', filter: 'text'),
                            prepareTableColumn('slug', 'Slug', '$item->slug', filter: 'text'),
                        ]);

                        $action = [
                            'name' => 'Action',
                            'style' => 'dropdown',
                            'show' => 'true',
                            'buttons' => [
                                [
                                    'name' => 'Edit',
                                    'show' => 'true',
                                    'link' => 'route("admin.indexing.index", ["mode" => "edit", "id" => $item->id])',
                                    'icon' => 'la la-pen',
                                ],
                                [
                                    'name' => 'View Page',
                                    'show' => 'true',
                                    'link' => 'route("seoindex", ["slug" => $item->slug]). "/"',
                                    'icon' => 'la la-eye',
                                    
                                ],
                                [
                                    'name' => 'Delete',
                                    'show' => 'true',
                                    'class' => 'confirmationBtn',
                                    'icon' => 'la la-trash',
                                    'attributes' => [
                                        'data-action' => 'route("admin.indexing.delete", $item->id)',
                                        'data-question' => 'trans("Are you sure to delete this indexing entry?")',
                                    ],
                                ],
                            ],
                        ];

                        if ($tableConfiguration) {
                            $visibleColumns = $tableConfiguration->visible_columns;
                        } else {
                            $visibleColumns = $columns->pluck('id')->toArray();
                        }
                    @endphp

                    <x-viser_table.table :data="$indexing" :columns="$columns" :action="$action" :columnConfig="true"
                        :tableName="$tableName" :visibleColumns="$visibleColumns"
                        class="table-responsive--md table-responsive" />
            @endswitch

            <x-confirmation-modal />
        </div>
    </div>
</div>
@endsection

@push('script')
<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Initialize Tagify for meta_keywords if present
        const addMetaKeywordsInput = document.querySelector('#add-meta-keywords');
        let addTagify;
        if (addMetaKeywordsInput) {
            addTagify = new Tagify(addMetaKeywordsInput, {
                whitelist: [],
                dropdown: { enabled: 1 }
            });
        }

        const editMetaKeywordsInput = document.querySelector('#edit-meta-keywords');
        let editTagify;
        if (editMetaKeywordsInput) {
            editTagify = new Tagify(editMetaKeywordsInput, {
                whitelist: [],
                dropdown: { enabled: 1 }
            });

            // Populate meta_keywords for edit form
            const metaKeywords = "{{ old('meta_keywords', isset($editData) ? $editData->meta_keywords : '') }}";
            if (metaKeywords) {
                const keywords = metaKeywords.split(',').map(k => k.trim()).filter(k => k);
                editTagify.addTags(keywords);
            }
        }

        // Auto-generate slug from keyword
        const keywordInput = document.querySelector('input[name="keyword"]');
        const slugInput = document.querySelector('input[name="slug"]');
        if (keywordInput && slugInput) {
            keywordInput.addEventListener('input', function () {
                let slug = keywordInput.value
                    .toLowerCase()
                    .replace(/[^\w\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .trim();
                slugInput.value = slug;
            });
        }

        // Handle form submission via AJAX
        const forms = document.querySelectorAll('#add-indexing-form, #edit-indexing-form');
        forms.forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                let formData = new FormData(this);

                // Append NicEdit content
                const contentTextarea = form.querySelector('#add-content, #edit-content');
                if (contentTextarea) {
                    const editor = nicEditors.findEditor(contentTextarea.id);
                    if (editor) {
                        formData.set('content', editor.getContent());
                    }
                }

                $.ajax({
                    url: "{{ route('admin.indexing.handle') }}",
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                                confirmButtonColor: '#3085d6',
                            }).then(() => {
                                window.location.href = "{{ route('admin.indexing.index') }}";
                            });
                        }
                    },
                    error: function (xhr) {
                        let errors = xhr.responseJSON.errors || {};
                        let errorMessage = 'An error occurred.';
                        if (Object.keys(errors).length) {
                            errorMessage = Object.values(errors)[0][0];
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: errorMessage,
                            confirmButtonColor: '#d33',
                        });
                    }
                });
            });
        });
    });
</script>
@endpush