@extends('layouts.default')

@section('page-title')
    <div class="row ms-md-2 d-md-flex flex-md-wrap flex-lg-nowrap">
        <div class="col-12 col-md-7 my-auto">
            <h1 class="ms-2 mb-0 text-main-color-2" style="width: 400px;">Media <small class="fs-4">/ Billboard / Edit</small></h1>
        </div>
    </div>
@stop

@section('content')
<form class="bs-validate" id="slide-create-form" method="POST" action="{{ route('billboard-update') }}">
    @csrf
    <fieldset id="slide-create">
        <div class="mb-5 mb-lg-4 row">
            <div class="col-12 col-lg-12">
                <div class="row mb-4">
                    <label class="col-sm-12 col-lg-12 col-form-label-sm text-start fw-bold">Title<span class="text-danger">*</span></label>
                    <div class="col-sm-12 col-lg-12">
                        <input required type="text" class="form-control form-control-sm" name="title" value="{{ $billboard->title }}">
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-3 ps-lg-3 order-lg-2">
                <input type="hidden" name="color" id="background-color-select" value="#104C7C">

                <div class="row">
                    <div class="col-12">
                        <h5>Icon</h5>
                        <div class="checkgroup" data-checkgroup-checkbox-single="true"
                            data-checkgroup-ajax-toast-position="top-center">
                            @foreach ($icons as $index => $icon)
                                <div class="form-check d-flex align-items-center">
                                    <input class="form-check-input form-check-input-primary me-2" type="radio" name="icon"
                                        value="{{$index}}" id="icon-{{$index}}" @checked($index==$billboard->icon) @required(true) style="margin-top: -4px;">
                                    <label class="form-check-label" for="icon-{{$index}}">
                                        <div class="avatar avatar-sm" style="background-image:url({{asset($icon)}})"></div>
                                    </label>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
                <hr/>
                <div class="mb-4 row">
                    <label class="col-sm-12 col-lg-12 col-form-label-sm fw-bold">Sort </label>
                    <div class="col-sm-12 col-lg-12">
                        <select class="form-select form-slect-sm" name="sort">
                            @for ($sort = 1; $sort <= $max_sort; $sort++)
                                <option value="{{ $sort }}" @selected($sort == $billboard->sort)>{{ $sort }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-9 pe-lg-3 order-lg-1">
                <label class="col-sm-12 col-lg-12 col-form-label-sm text-start fw-bold">Content</label>
                <div class="col-sm-12 col-lg-12 mb-3 mb-lg-0">
                    <div class="billboard-quill editor-edit" data-textarea-name="description">
                        {!! $billboard->description !!}
                    </div>
                    <p class="text-muted smaller mt-2 mb-0">
                        Tip: click an image to resize (25–100%) or align left/center/right. Drag the bottom-right corner to resize freely.
                    </p>
                </div>
                <p class="text-danger smaller">Max <small class="character-count text-danger smaller"></small> character</p>
            </div>
        </div>
        <div class="mb-2 mt-3 row">
            <div class="col-sm-12 col-lg-6 offset-lg-6 justify-content-end d-flex align-items-end">
                <x-button-submit-loading
                    class="btn-sm w--20 me-2 button-green-bg border-radius-10"
                    :form_id="_('slide-create-form')"
                    :fieldset_id="_('slide-create')"
                    :text="_('Update')"
                />
                <a href="{{ route('billboard-index') }}" class="btn btn-light btn-sm w--20 align-self-end border-radius-10">Cancel</a>
            </div>
        </div>
        <input type="hidden" name="billboard_id" value="{{ $billboard->id }}">
    </fieldset>
</form>
@stop

@section('script')
<link href="{{ asset('assets/css/vendor.quilleditor.css') }}" rel="stylesheet">
<style>
    .billboard-quill .ql-toolbar.ql-snow {
        background: #f8f9fa;
        border-color: #ced4da;
    }
    /* Quill turns .billboard-quill into .ql-container — style both forms */
    .billboard-quill.ql-container.ql-snow,
    .billboard-quill .ql-container.ql-snow {
        min-height: 320px;
        background: #104C7C !important;
        background-color: #104C7C !important;
        border-color: #0d3f66;
    }
    .billboard-quill .ql-editor {
        background: #104C7C !important;
        background-color: #104C7C !important;
        color: #ffffff;
        min-height: 320px;
        padding: 1.25rem 1.5rem;
    }
    .billboard-quill .ql-editor.ql-blank::before {
        color: rgba(255, 255, 255, 0.55);
        font-style: normal;
    }
    .billboard-quill .ql-editor img {
        max-width: 100%;
        height: auto;
        cursor: pointer;
    }
    .billboard-quill .ql-editor img.ql-img-left { float: left; margin: 0 1rem 0.75rem 0; }
    .billboard-quill .ql-editor img.ql-img-right { float: right; margin: 0 0 0.75rem 1rem; }
    .billboard-quill .ql-editor img.ql-img-center { display: block; float: none; margin: 0.75rem auto; }
    .ql-snow .ql-picker.ql-size .ql-picker-label::before,
    .ql-snow .ql-picker.ql-size .ql-picker-item::before { content: 'Normal'; }
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="12px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="12px"]::before { content: '12px'; }
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="14px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="14px"]::before { content: '14px'; }
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="16px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="16px"]::before { content: '16px'; }
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="18px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="18px"]::before { content: '18px'; }
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="20px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="20px"]::before { content: '20px'; }
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="24px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="24px"]::before { content: '24px'; }
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="32px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="32px"]::before { content: '32px'; }
    .ql-snow .ql-picker.ql-size .ql-picker-label[data-value="48px"]::before,
    .ql-snow .ql-picker.ql-size .ql-picker-item[data-value="48px"]::before { content: '48px'; }
    .billboard-image-toolbar {
        position: absolute;
        z-index: 1080;
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        padding: 6px;
        background: #111;
        border-radius: 8px;
        box-shadow: 0 6px 20px rgba(0,0,0,.2);
    }
    .billboard-image-toolbar button {
        border: 0;
        border-radius: 4px;
        background: #333;
        color: #fff;
        font-size: 11px;
        padding: 4px 7px;
        cursor: pointer;
    }
    .billboard-image-toolbar button:hover { background: #0d6efd; }
    .billboard-image-toolbar .sep {
        width: 1px;
        background: #555;
        margin: 0 2px;
    }
    body.billboard-resizing-image { user-select: none; cursor: nwse-resize; }
</style>
<script src="{{ asset('assets/js/app/billboard.js') }}?v=104c7c"></script>
@stop
