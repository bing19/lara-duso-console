<div class="block">
    <form method="post" action="/brands/{{$action}}{{ (isset($brand) ? '/' : '') }}{{ $brand['id'] ?? ''}}" onsubmit="$('#link').removeAttr('disabled')">
        @csrf
        <ul class="nav nav-tabs nav-tabs-block justify-content-end" data-toggle="tabs" role="tablist">
            <li class="nav-item mr-auto block-header">
                <h3 class="block-title">@lang('a.brands')</h3>
            </li>
            @foreach($languages as $language)
            <li class="nav-item">
                <a class="nav-link {{ ($language->is_main == true ? 'active' : '') }}" href="#brand-{{$language->short}}">{{$language->name}}</a>
            </li>
            @endforeach
        </ul>
        <div class="block-content tab-content">
            <div class="form-group row">
                <div class="col-9">
                    <label>@lang('a.brandpic')</label>
                    <div>
                        <a href="#" class="modal-media-gallery-launcher btn btn-primary btn-sm" data-folder-target="3" data-cropped-pic-target="#cat-pic-sm" data-cropped-input-target="#cat-pic-input-sm"><i class="fa fa-image"></i> @lang('a.chose')</a>
                        <a href="/mediafiles" class="btn btn-sm btn-default pl-0 pr-0" target="_blank"><small>@lang('a.or') @lang('a.uploadnew')</small></a>
                    </div>
                </div>
                <input type="hidden" id="cat-pic-input-sm" name="pic_sm" value="{{ $brand['brand_avatar'] ?? '' }}" required>
                <div class="col-3" id="cat-pic-sm" onclick="deletePreview(this)">
                    @if(isset($brand))
                        @if($brand['brand_avatar'] !== '' && $brand['brand_avatar'] !== null)
                            <div class="image-preview-selected" style="background: #f1f1f1; border-radius: 2px; height: 70px; background: url({{ $brand['brand_avatar'] }}); background-size: cover; background-position: center;"></div>
                        @else
                            <div class="image-preview-default"></div>
                        @endif
                    @else
                        <div class="image-preview-default"></div>
                    @endif
                </div>
                <div class="col-12">
                    <small class="describe">*@lang('a.brandpic') (@lang('a.required')) 300x130px</small>
                </div>
            </div>

            <div class="form-group row">
                <div class="col-9">
                    <label>@lang('a.fullpic')</label>
                    <div>
                        <a href="#" class="modal-media-gallery-launcher btn btn-primary btn-sm" data-folder-target="1.7777777777777777" data-cropped-pic-target="#cat-pic-xl" data-cropped-input-target="#cat-pic-input-xl"><i class="fa fa-image"></i> @lang('a.chose')</a>
                        <a href="/mediafiles" class="btn btn-sm btn-default pl-0 pr-0" target="_blank"><small>@lang('a.or') @lang('a.uploadnew')</small></a>
                    </div>
                </div>
                <input type="hidden" id="cat-pic-input-xl" name="pic_xl" value="{{ $brand['brand_banner'] ?? '' }}" required>
                <div class="col-3" id="cat-pic-xl" onclick="deletePreview(this)">
                    @if(isset($brand))
                        @if($brand['brand_banner'] !== '' && $brand['brand_banner'] !== null)
                            <div class="image-preview-selected" style="background: #f1f1f1; border-radius: 2px; height: 70px; background: url({{ $brand['brand_banner'] }}); background-size: cover; background-position: center;"></div>
                        @else
                            <div class="image-preview-default"></div>
                        @endif
                    @else
                        <div class="image-preview-default"></div>
                    @endif
                </div>
                <div class="col-12">
                    <small class="describe">*@lang('a.brandpiccuttedasfull') (@lang('a.notrequired'))</small>
                </div>
            </div>

            <div class="form-group">
                <label for="cat_ids">@lang('a.chose_desten')</label>
                <select class="js-select2 form-control" id="cat_ids" name="cat_ids[]" style="width: 100%;" data-placeholder="@lang('a.chose_desten')" multiple required>
                    <option></option>
                    @if(isset($brand))
                        @foreach($domains as $domain) 
                            <option value="{{ $domain->slug }}" {{ array_search($domain->slug, $brand['source'], true) !== false ? 'selected' : '' }}>{{ $domain->name }}</option>
                        @endforeach
                    @else
                        @foreach($domains as $domain) 
                            <option value="{{ $domain->slug }}">{{ $domain->name }}</option>
                        @endforeach
                    @endif
                </select>
                <small class="describe">*@lang('a.wheretoputbrand') (@lang('a.required'))</small>
            </div>
            @foreach($languages as $language)
            <div class="tab-pane {{ ($language->is_main == true ? 'active' : '') }}" id="brand-{{$language->short}}" role="tabpanel">
                <div class="form-group">
                    <label for="{{$language->name}}-title">@lang('a.title') ({{$language->name}})</label>
                    <input 
                    type="text" 
                    class="js-maxlength form-control" 
                    id="{{$language->short}}-title" 
                    name="{{$language->short}}[title]" 
                    maxlength="25" 
                    placeholder="@lang('a.title')" 
                    data-always-show="true"
                    value="{{ $brand[$language->short]['name'] ?? '' }}" 
                    required>
                    <small class="describe">*@lang('a.brandname') (@lang('a.required'))</small>
                </div>
                <div class="form-group">
                    <label for="{{$language->name}}-short_descr">@lang('a.short_descr') ({{$language->name}})</label>
                    <textarea 
                    class="js-maxlength form-control no-resize" 
                    id="{{$language->short}}-short_descr" 
                    name="{{$language->short}}[short_descr]" 
                    maxlength="225" 
                    placeholder="@lang('a.short_descr')" 
                    data-always-show="true" 
                    rows="3"
                    required>{{ $brand[$language->short]['short_descr'] ?? '' }}</textarea> 
                    <small class="describe">*@lang('a.brandcutdesc') (@lang('a.required'))</small>
                </div>
                <div class="form-group">
                    <label for="">@lang('a.full_descr') ({{$language->name}})</label>
                    <textarea 
                    class="js-simplemde form-control no-resize"
                    name="{{$language->short}}[full_descr]" 
                    placeholder="@lang('a.full_descr')" 
                    id="{{$language->short}}-full_descr"
                    >{{ $brand[$language->short]['full_descr'] ?? '' }}</textarea> 
                    <small class="describe">*@lang('a.brandfulldesc') (@lang('a.notrequired'))</small>
                </div>
                <div class="form-group">
                    <label for="{{$language->short}}-meta_title">@lang('a.meta_title') ({{$language->name}})</label>
                    <input
                    type="text"
                    class="js-maxlength form-control"
                    id="{{$language->short}}-meta_title"
                    name="{{$language->short}}[meta_title]"
                    maxlength="255"
                    placeholder="@lang('a.meta_title')"
                    data-always-show="true"
                    value="{{ $brand[$language->short]['meta_title'] ?? '' }}">
                    <small class="describe">@lang('a.meta_title_hint')</small>
                </div>
                <div class="form-group">
                    <label for="{{$language->short}}-meta_description">@lang('a.meta_description') ({{$language->name}})</label>
                    <textarea
                    class="js-maxlength form-control no-resize"
                    id="{{$language->short}}-meta_description"
                    name="{{$language->short}}[meta_description]"
                    maxlength="255"
                    rows="3"
                    placeholder="@lang('a.meta_description')"
                    data-always-show="true">{{ $brand[$language->short]['meta_description'] ?? '' }}</textarea>
                    <small class="describe">@lang('a.meta_description_hint')</small>
                </div>
            </div>
            @endforeach
        </div>
        @include('components.faq')
        <div class="block-content">
            <div class="form-group">
                <label for="link">@lang('a.link')</label>
                <div class="input-group">
                    <input type="text" 
                    class="form-control" 
                    id="link" 
                    name="link" 
                    placeholder="@lang('a.link')" 
                    value="{{ $brand['link'] ?? '' }}" 
                    required disabled>
                    <div class="input-group-append">
                        <button type="button" class="btn btn-primary" onclick="$(this).parent().parent().find('input').removeAttr('disabled')">
                            <i class="fa fa-lock-open"></i>
                        </button>
                    </div>
                </div>
                <small class="describe">*@lang('a.brandlink') (@lang('a.notrequired'))</small>
            </div>
            <div class="form-group row">
                <div class="col-7">
                    <div class="custom-control custom-switch mb-1">
                        @if(isset($brand))
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" {{ $brand['is_active'] == 1 ? 'checked' : '' }}>
                        @else
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active">
                        @endif
                        <label class="custom-control-label" for="is_active">@lang('a.publish')</label>
                    </div>
                </div>
                <div class="col-5 text-right">
                    <input type="submit" value="@lang('a.save')" class="btn btn-primary btn-sm">
                </div>
            </div>

        </div>
    </form>
</div>
