<div class="block">
    <form method="post" action="/ads/add">
        @csrf
        <ul class="nav nav-tabs nav-tabs-block justify-content-end" data-toggle="tabs" role="tablist">
            <li class="nav-item mr-auto block-header">
                <h3 class="block-title">Рекламный баннер</h3>
            </li>
        </ul>
        <div class="block-content">

            <div class="form-group row">
                <div class="col-9">
                    <label>@lang('a.pic')</label>
                    <div>
                        <a href="#" class="modal-media-gallery-launcher btn btn-primary btn-sm" data-folder-target="3" data-cropped-pic-target="#cat-pic-xl" data-cropped-input-target="#cat-pic-input-xl"><i class="fa fa-image"></i> @lang('a.chose')</a>
                        <a href="/mediafiles" class="btn btn-sm btn-default pl-0 pr-0" target="_blank"><small>@lang('a.or') @lang('a.uploadnew')</small></a>
                    </div>
                </div>
                <input type="hidden" id="cat-pic-input-xl" name="pic_xl" value="{{ $ad['pic'] ?? '' }}" required>
                <div class="col-3" id="cat-pic-xl" onclick="deletePreview(this)">
                    @if(isset($ad))
                        @if($ad['pic'] !== '' && $ad['pic'] !== null)
                            <div class="image-preview-selected" style="background: #f1f1f1; border-radius: 2px; height: 70px; background: url({{ $ad['pic'] }}); background-size: cover; background-position: center;"></div>
                        @else
                            <div class="image-preview-default"></div>
                        @endif
                    @else
                        <div class="image-preview-default"></div>
                    @endif
                </div>
                <div class="col-12">
                    <small class="describe" style="text-transform: capitalize;">*<span style="text-transform: initial; font-weight: bold;">@lang('a.available_sizes'):</span> 380x710px, 260x710px, 1400x90px. @lang('a.required'). </small>
                </div>
            </div>

            <div class="form-group">
                <label for="campaigns">Язык</label>
                <select class="js-select2 form-control" id="lang" name="lang" style="width: 100%;" data-placeholder="Язык" required>
                    <option></option>
                    <option value="ru">Русский</option>
                    <option value="ua">Украинский</option>
                    <option value="en">Английский</option>
                </select>
                <small class="describe">*@lang('a.required')</small>
            </div>

            <div class="form-group">
                <label for="campaigns">@lang('a.size')</label>
                <select class="js-select2 form-control" id="size" name="size" style="width: 100%;" data-placeholder="@lang('a.size')" required>
                    <option></option>
                    <option value="380x710px">380x710px</option>
                    <option value="260x710px">260x710px</option>
                    <option value="1400x90px">1400x90px</option>
                </select>
                <small class="describe">*@lang('a.required')</small>
            </div>

            <div class="form-group">
                <label for="campaigns">@lang('a.campaign')</label>
                <select class="js-select2 form-control" id="campaigns" name="campaigns[]" style="width: 100%;" data-placeholder="@lang('a.campaign')" multiple required>
                    <option></option>
                    @if(isset($ad))
                        @foreach($campaigns as $campaign) 
                            <option value="{{ $campaign->id }}" {{ array_search($campaign->id, $ad['source'], true) !== false ? 'selected' : '' }}>{{ $campaign->name }}</option>
                        @endforeach
                    @else
                        @foreach($campaigns as $campaign) 
                            <option value="{{ $campaign->id }}">{{ $campaign->name }}</option>
                        @endforeach
                    @endif
                </select>
                <small class="describe">*@lang('a.choose_campaign') @lang('a.required')</small>
            </div>

                <div class="form-group">
                    <label for="title">@lang('a.title')</label>
                    <input 
                    type="text" 
                    class="js-maxlength form-control" 
                    id="title" 
                    name="title" 
                    maxlength="35" 
                    placeholder="@lang('a.title')" 
                    data-always-show="true"
                    value="{{ $ad['title'] ?? '' }}" 
                    required>
                    <small class="describe" style="text-transform: capitalize;">*@lang('a.required')</small>
                </div>
                
            <div class="form-group">
                <label for="link">@lang('a.link')</label>
                <div class="input-group">
                    <input type="text" 
                    class="form-control" 
                    id="link" 
                    name="link" 
                    placeholder="@lang('a.link')" 
                    value="{{ $ad['link'] ?? '' }}" 
                    required>
                </div>
                <small class="describe" style="text-transform: capitalize;">*@lang('a.required')</small>
            </div>
            <div class="form-group row">
                <div class="col-7">
                    <div class="custom-control custom-switch mb-1">
                        @if(isset($ad))
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" {{ $ad['is_active'] == 1 ? 'checked' : '' }}>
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