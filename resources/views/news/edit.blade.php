@extends('layouts.backend')

@section('css_before')
    <link rel="stylesheet" href="{{ asset('js/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/ion-rangeslider/css/ion.rangeSlider.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/ion-rangeslider/css/ion.rangeSlider.skinHTML5.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/dropzone/dist/min/dropzone.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/trumbowyg/dist/ui/trumbowyg.css') }}">
@endsection

@section('js_after')
    <script src="{{ asset('js/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('js/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js') }}"></script>
    <script src="{{ asset('js/plugins/bootstrap-maxlength/bootstrap-maxlength.min.js') }}"></script>
    <script src="{{ asset('js/plugins/select2/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('js/plugins/jquery.maskedinput/jquery.maskedinput.min.js') }}"></script>
    <script src="{{ asset('js/plugins/ion-rangeslider/js/ion.rangeSlider.min.js') }}"></script>
    <script src="{{ asset('js/plugins/dropzone/dropzone.min.js') }}"></script>
    <script src="{{ asset('js/plugins/trumbowyg/dist/trumbowyg.js') }}"></script>
    <script>
        jQuery(function(){ 
            One.helpers(['datepicker', 'colorpicker', 'maxlength', 'select2', 'masked-inputs', 'rangeslider']); 
        });
        jQuery('textarea').trumbowyg();
    </script>
@endsection

@section('content')
    @include('layouts.components.breadcrumbs')
    @include('layouts.components.alert')
    <form class="content" method="post" action="/news/update/{{ $post['id'] }}">
        <div class="row">
            <div class="col-md-7 col-xl-8">
                <div class="block">

                    <ul class="nav nav-tabs nav-tabs-block justify-content-end" data-toggle="tabs" role="tablist">
                        <li class="nav-item mr-auto block-header">
                            <h3 class="block-title">@lang('a.news') <small>@lang('a.ofacompany')</small></h3>
                        </li>
                        @foreach($languages as $language)
                        <li class="nav-item">
                            <a class="nav-link {{ ($language->is_main == true ? 'active' : '') }}" href="#news-{{$language->short}}">{{$language->name}}</a>
                        </li>
                        @endforeach
                    </ul>

                    <div class="block-content tab-content">
                        @foreach($languages as $language)
                        <div class="tab-pane {{ ($language->is_main == true ? 'active' : '') }}" id="news-{{$language->short}}" role="tabpanel">
                            <div class="form-group">
                                <label for="title">@lang('a.title') ({{$language->name}})</label>
                                <input 
                                    type="text" 
                                    class="js-maxlength form-control" 
                                    id="{{$language->short}}-title" 
                                    name="{{$language->short}}[title]" 
                                    maxlength="85" 
                                    placeholder="@lang('a.title')"
                                    value="{{ $post[$language->short]['title'] }}"
                                    data-always-show="true">
                            </div>
                            <div class="form-group">
                                <label for="full_descr">@lang('a.descr') ({{$language->name}})</label>
                                 @csrf
                                <textarea 
                                    class="form-controls" 
                                    id="{{$language->short}}-full_descr" 
                                    name="{{$language->short}}[full_descr]" 
                                    placeholder="@lang('a.descr')" 
                                    rows="6">{{ $post[$language->short]['full_descr'] }}</textarea> 
                            </div>
                        </div>
                        @endforeach
                    </div>

                </div>
            </div>

            <div class="col-md-5 col-xl-4">
                <div class="block">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">@lang('a.settings') <small>@lang('a.additional')</small></h3>
                    </div>
                    <div class="block-content">
                        
                        <div class="form-group row">
                            <div class="col-9">
                                <label>@lang('a.newspic')</label>
                                <div>
                                    <a href="#" class="modal-media-gallery-launcher btn btn-primary btn-sm" data-folder-target="1.7777777777777777" data-cropped-pic-target="#news-pic-sm" data-cropped-input-target="#news-pic-input-sm"><i class="fa fa-image"></i> @lang('a.chose')</a>
                                    <a href="/mediafiles" class="btn btn-sm btn-default pl-0 pr-0" target="_blank"><small>@lang('a.or') @lang('a.uploadnew')</small></a>
                                </div>
                            </div>
                            <input type="hidden" id="news-pic-input-sm" name="pic_sm" value="{{ $post['pic'] }}" required>
                            <div class="col-3" id="news-pic-sm" onclick="deletePreview(this)">
                                @if($post['pic'] !== '' && $post['pic'] !== null)
                                    <div class="image-preview-selected" style="background: #f1f1f1; border-radius: 2px; height: 70px; background: url({{ $post['pic'] }}); background-size: cover; background-position: center;"></div>
                                @else
                                    <div class="image-preview-default"></div>
                                @endif
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="news_ids">@lang('a.chose_news_categs')</label>
                            <select class="js-select2 form-control" id="news_ids" name="cat_ids[]" style="width: 100%;" data-placeholder="@lang('a.chose_news_categs')" multiple>
                                <option></option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->link }}" {{ array_search($category->link, $post['categories'], true) !== false ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <a href="#" onclick="$('.add-news-cated').slideToggle()"><small>@lang('a.addnewscated')</small></a>
                            <div class="add-news-cated mt-2" style="display: none;">
                                <div class="add-news-cated-container container pt-2 pb-3" style="background: #f1f1f1">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="add-news-category-custom">@lang('a.name')</label>
                                                <input type="text" class="js-maxlength form-control" id="add-news-category-custom" maxlength="25" placeholder="@lang('a.name')" data-always-show="true">
                                            </div>
                                        </div>
                                        <div class="col-12 d-none">
                                            <div class="custom-control custom-switch custom-control-primary mb-1">
                                                <input type="checkbox" class="custom-control-input" id="add-news-category-is-active" checked="">
                                                <label class="custom-control-label" for="add-news-category-is-active">@lang('a.addtothisnews')</label>
                                            </div>
                                        </div>
                                        <div class="col-8">
                                            <small>*@lang('a.incautotranslate')</small>
                                        </div>
                                        <div class="col-4 text-right">
                                            <a class="btn btn-primary btn-sm text-white" id="add-news-category-submitter" style="cursor: pointer;">@lang('a.add')</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="domains">@lang('a.append_to')</label>
                            <select class="js-select2 form-control" id="domains" name="domains[]" style="width: 100%;" data-placeholder="@lang('a.append_to')" multiple required>
                                <option></option>
                                @foreach($domains as $domain)
                                <option value="{{ $domain->slug }}" {{ array_search($domain->slug, $post['source'], true) !== false ? 'selected' : '' }}>{{ $domain->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group row">
                            <div class="col-7">
                                <label class="d-block">@lang('a.publishing')</label>
                                <div class="custom-control custom-checkbox custom-control-inline custom-control-primary">
                                    <input type="checkbox" class="custom-control-input" id="is_active" name="is_active"  {{ $post['is_active'] == 1 ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_active">@lang('a.publish')</label>
                                </div>
                            </div>
                            <div class="col-5 mt-4 text-right">
                                <input type="submit" class="btn btn-primary btn-sm mt-1" value="@lang('a.save')">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection