@extends('layouts.backend')

@section('css_before')
    <link rel="stylesheet" href="{{ asset('js/plugins/magnific-popup/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/dropzone/dist/min/dropzone.min.css') }}">
    <meta name="drop1" content="@lang('a.drop1')">
    <meta name="drop2" content="@lang('a.drop2')">
    <meta name="drop3" content="@lang('a.drop3')">
    <meta name="drop4" content="@lang('a.drop4')">
    <meta name="drop5" content="@lang('a.drop5')">
    <meta name="drop6" content="@lang('a.drop6')">
    <meta name="drop7" content="@lang('a.drop7')">
    <meta name="drop8" content="@lang('a.drop8')">
    <meta name="drop9" content="@lang('a.drop9')">
    <meta name="drop10" content="@lang('a.drop10')">
    <meta name="drop11" content="@lang('a.drop11')">
@endsection

@section('js_after')
    <script src="{{ asset('js/plugins/dropzone/dropzone.min.js') }}"></script>
    <div class="modal" id="modal-media-uploader" tabindex="-1" role="dialog" aria-labelledby="modal-media-uploader" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="block block-themed block-transparent mb-0">
                    <div class="block-header block-header-default-custom">
                        <h3 class="block-title">@lang('a.mediafiles')</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" data-toggle="cropper" data-method="destroy" data-dismiss="modal" aria-label="@lang('a.close')">
                                <i class="fa fa-fw fa-times"></i>
                            </button>
                        </div>
                    </div>

                    <div class="block-content font-size-sm row">
                        <div class="col-12">
                            <div class="btn-group push">
                                <button type="button" class="js-tooltip btn btn-sm btn-primary" data-toggle="cropper" data-method="setDragMode" data-option="move" title="@lang('a.set_drag')">
                                    <i class="fa fa-arrows-alt"></i>
                                </button>
                                <button type="button" class="js-tooltip btn btn-sm btn-primary" data-toggle="cropper" data-method="setDragMode" data-option="crop" title="@lang('a.set_crop')">
                                    <i class="fa fa-crop"></i>
                                </button>
                            </div>
                            <div class="btn-group push">
                                <button type="button" class="js-tooltip btn btn-sm btn-primary" data-toggle="cropper" data-method="zoom" data-option="0.1" title="@lang('a.zoom_in')">
                                    <i class="fa fa-search-plus"></i>
                                </button>
                                <button type="button" class="js-tooltip btn btn-sm btn-primary" data-toggle="cropper" data-method="zoom" data-option="-0.1" title="@lang('a.zoom_out')">
                                    <i class="fa fa-search-minus"></i>
                                </button>
                            </div>
                            <div class="btn-group push">
                                <button type="button" class="js-tooltip btn btn-sm btn-primary" data-toggle="cropper" data-method="setAspectRatio" data-option="1.7777777777777777">
                                    @lang('a.prod_fullwidth')
                                </button>
                                <button type="button" class="js-tooltip btn btn-sm btn-primary" data-toggle="cropper" data-method="setAspectRatio" data-option="1.3333333333333333">
                                    @lang('a.prod_banner')
                                </button>
                                <button type="button" class="js-tooltip btn btn-sm btn-primary" data-toggle="cropper" data-method="setAspectRatio" data-option="1">
                                    @lang('a.prod_avatar')
                                </button>
                            </div>
                            <div class="btn-group push">
                                <button type="button" class="js-tooltip btn btn-sm btn-primary" data-toggle="cropper" data-method="clear" data-dismiss="modal" title="@lang('a.clear')">
                                    <i class="fa fa-times"></i>
                                </button>
                                <button type="button" class="js-tooltip btn btn-sm btn-primary" data-toggle="cropper" data-method="crop" data-dismiss="modal" title="@lang('a.crop')">
                                    <i class="fa fa-check"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-12 col-md-9 mb-3">
                            <div class="mr-1">
                                <img id="js-img-cropper" class="img-fluid" src="/media/global/sm.jpg" alt="photo">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="overflow-hidden mb-2 preview-bg">
                                <div class="js-img-cropper-preview mx-auto overflow-hidden" style="height: 150px;"></div>
                            </div>
                            <form method="post" action="/media-delete">
                                @csrf
                                <input type="hidden" id="js-img-deleter" name="filename">
                                <input type="submit" class="btn btn-sm btn-default delete-file-input" value="@lang('a.deletefile')">
                            </form>
                        </div>
                    </div>
                    <div class="block-content block-content-full text-right border-top">
                        <form id="js-media-uploader-hidden-form" class="d-none" method="post" action="/media-upload-crop">
                            @csrf
                            <input type="hidden" id="js-media-uploader-hidden-aspect" name="aspect" value="1">
                            <input type="hidden" id="js-media-uploader-hidden-x" name="x">
                            <input type="hidden" id="js-media-uploader-hidden-y" name="y">
                            <input type="hidden" id="js-media-uploader-hidden-width" name="width">
                            <input type="hidden" id="js-media-uploader-hidden-height" name="height">
                            <input type="hidden" id="js-media-uploader-hidden-rotate" name="rotate">
                            <input type="hidden" id="js-media-uploader-hidden-scaleX" name="scaleX">
                            <input type="hidden" id="js-media-uploader-hidden-scaleY" name="scaleY">
                            <input type="hidden" id="js-media-uploader-hidden-path" name="path">
                            <input type="hidden" id="js-media-uploader-hidden-orig-width" name="origwidth">
                            <input type="hidden" id="js-media-uploader-hidden-orig-height" name="origheight">
                            <input type="hidden" id="js-media-uploader-cropped-id" value="0">
                            <input type="hidden" id="js-media-uploader-cropped-input" value="0">
                        </form>
                        <button type="button" class="btn btn-sm btn-light" data-toggle="cropper" data-method="destroy" data-dismiss="modal">@lang('a.close')</button>
                        <button type="button" class="btn btn-sm btn-primary" data-toggle="cropper" data-method="crop" data-dismiss="modal"><i class="fa fa-check mr-1"></i>@lang('a.ok')</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal" id="modal-media-preview" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content mgw-auto">
                <div class="block block-themed block-transparent mb-0">
                    <div class="block-content font-size-sm p-0">
                        <img src="/" class="img-fluid text" id="modal-media-preview-img">
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('content')
    @include('layouts.components.breadcrumbs')
    @include('layouts.components.alert')

    <div class="content">
        <div class="row">
            <div class="col-md-8 col-md-8 col-lg-8 col-xl-9">
                @include('media.components.folders')
            </div>
            <div class="col-md-4 col-md-4 col-lg-4 col-xl-3">
                <div class="block">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">@lang('a.uploading') <small>@lang('a.offiles')</small></h3>
                    </div>
                    <div class="block-content">
                        <div class="form-group">
                            <label><small>@lang('a.chose_media')</small></label>
                            <form class="dropzone" action="/upload/multiple">@csrf</form>
                        </div>

                        <form method="post" action="/media-upload" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label><small>@lang('a.drop3')</small></label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" data-toggle="custom-file-input" id="pic-upload" name="pic" title="@lang('a.upload') @lang('a.media')">
                                    <label class="custom-file-label" title="⛶" for="pic-upload">@lang('a.upload')</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <input type="submit" value="@lang('a.upload')" class="btn btn-primary btn-sm">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection