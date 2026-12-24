<div class="block">
	<form method="post" action="/categories/{{$action}}{{ (isset($category) ? '/' : '') }}{{ $category['id'] ?? ''}}" onsubmit="$('#link').removeAttr('disabled')">
		@csrf
		<input type="hidden" name="parent_id" value="{{ (isset($parent) ? $parent : '0') }}">
		<ul class="nav nav-tabs nav-tabs-block justify-content-end" data-toggle="tabs" role="tablist">
			<li class="nav-item mr-auto block-header">
				<h3 class="block-title">@lang('a.categories')</h3>
			</li>
			@foreach($languages as $language)
			<li class="nav-item">
				<a class="nav-link {{ ($language->is_main == true ? 'active' : '') }}" href="#category-{{$language->short}}">{{$language->name}}</a>
			</li>
			@endforeach
		</ul>
		<div class="block-content tab-content">
			<div class="form-group row">
				@if(isset($parent) && $parent !== 0)
					<div class="col-12">
						<h5>@lang('a.addparentcat') "{{ App\Category::getNameById($parent) }}"</h5>
					</div>
				@endif
				<div class="col-9">
					<label>@lang('a.catpic')</label>
					<div>
						<a href="#" class="modal-media-gallery-launcher btn btn-primary btn-sm" data-folder-target="1" data-cropped-pic-target="#cat-pic-sm" data-cropped-input-target="#cat-pic-input-sm"><i class="fa fa-image"></i> @lang('a.chose')</a>
						<a href="/mediafiles" class="btn btn-sm btn-default pl-0 pr-0" target="_blank"><small>@lang('a.or') @lang('a.uploadnew')</small></a>
					</div>
					<small class="describe">*@lang('a.categsmainpic') (@lang('a.notrequired'))</small>
				</div>
				<input type="hidden" id="cat-pic-input-sm" name="pic_sm" value="{{ $category['avatab_cube'] ?? '' }}">
				<div class="col-3" id="cat-pic-sm" onclick="deletePreview(this)">
					@if(isset($category))
						@if($category['avatab_cube'] !== '' && $category['avatab_cube'] !== null)
							<div class="image-preview-selected" style="background: #f1f1f1; border-radius: 2px; height: 70px; background: url({{ $category['avatab_cube'] }}); background-size: cover; background-position: center;"></div>
						@else
							<div class="image-preview-default"></div>
						@endif
					@else
						<div class="image-preview-default"></div>
					@endif
				</div>
			</div>

			<div class="form-group row">
				<div class="col-9">
					<label>@lang('a.fullpic')</label>
					<div>
						<a href="#" class="modal-media-gallery-launcher btn btn-primary btn-sm" data-folder-target="3" data-cropped-pic-target="#cat-pic-xl" data-cropped-input-target="#cat-pic-input-xl"><i class="fa fa-image"></i> @lang('a.chose')</a>
						<a href="/mediafiles" class="btn btn-sm btn-default pl-0 pr-0" target="_blank"><small>@lang('a.or') @lang('a.uploadnew')</small></a>
					</div>
					<small class="describe">*@lang('a.catpiccuttedasfull') (@lang('a.notrequired')). Рекомендуемые размеры фото 1200x330px</small>
				</div>
				<input type="hidden" id="cat-pic-input-xl" name="pic_xl" value="{{ $category['avatar_big'] ?? '' }}">
				<div class="col-3" id="cat-pic-xl" onclick="deletePreview(this)">
					@if(isset($category))
						@if($category['avatar_big'] !== '' && $category['avatar_big'] !== null)
							<div class="image-preview-selected" style="background: #f1f1f1; border-radius: 2px; height: 70px; background: url({{ $category['avatar_big'] }}); background-size: cover; background-position: center;"></div>
						@else
							<div class="image-preview-default"></div>
						@endif
					@else
						<div class="image-preview-default"></div>
					@endif
				</div>
			</div>

			<div class="form-group row">
				<div class="col-12">
					@if(isset($category))
						@foreach($icons as $key => $icon)
						<div class="custom-control custom-radio custom-control-inline mb-1">
							<input type="radio" class="custom-control-input" value="{{ $icon }}" id="avatar_icon{{ $key }}" name="avatar_icon" {{ ($category['avatar_icon'] == $icon ? 'checked' : '') }}>
							<label class="custom-control-label" for="avatar_icon{{ $key }}"><img src="{{ $icon }}" height="30"></label>
						</div>
						@endforeach
					@else
						@foreach($icons as $key => $icon)
						<div class="custom-control custom-radio custom-control-inline mb-1">
							<input type="radio" class="custom-control-input" value="{{ $icon }}" id="avatar_icon{{ $key }}" name="avatar_icon">
							<label class="custom-control-label" for="avatar_icon{{ $key }}"><img src="{{ $icon }}" height="30"></label>
						</div>
						@endforeach
					@endif
				</div>
				<small class="describe ml-3 mt-2">*@lang('a.caticon') (@lang('a.notrequired'))</small>
			</div>

			<div class="form-group">
				<label for="cat_ids">@lang('a.chose_desten')</label>
				<select class="js-select2 form-control" id="cat_ids" name="cat_ids[]" style="width: 100%;" data-placeholder="@lang('a.chose_desten')" multiple required>
					<option></option>
					@if(isset($category))
						@foreach($domains as $domain)
							<option value="{{ $domain->slug }}" {{ array_search($domain->slug, $category['source'], true) !== false ? 'selected' : '' }}>{{ $domain->name }}</option>
						@endforeach
					@else
						@foreach($domains as $domain)
							<option value="{{ $domain->slug }}">{{ $domain->name }}</option>
						@endforeach
					@endif
				</select>
				<small class="describe">*@lang('a.wheretoputcat') (@lang('a.required'))</small>
			</div>
			@foreach($languages as $language)
			<div class="tab-pane {{ ($language->is_main == true ? 'active' : '') }}" id="category-{{$language->short}}" role="tabpanel">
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
					value="{{ $category[$language->short]['name'] ?? '' }}"
					required>
					<small class="describe">*@lang('a.cattitle') (@lang('a.required'))</small>
				</div>
				<div class="form-group">
					<label for="{{$language->name}}-short_descr">@lang('a.short_descr') ({{$language->name}})</label>
					<textarea
					class="js-maxlength form-control no-resize"
					id="{{$language->short}}-short_descr"
					name="{{$language->short}}[short_descr]"
					maxlength="125"
					placeholder="@lang('a.short_descr')"
					data-always-show="true"
					rows="3"
					required>{{ $category[$language->short]['short_descr'] ?? '' }}</textarea>
					<small class="describe">*@lang('a.shortdescrcat') (@lang('a.required'))</small>
				</div>
				<div class="form-group">
					<label for="">@lang('a.full_descr') ({{$language->name}})</label>
					<textarea
					class="js-simplemde form-control no-resize"
					name="{{$language->short}}[full_descr]"
					placeholder="@lang('a.full_descr')"
					id="{{$language->short}}-full_descr">{{ $category[$language->short]['full_descr'] ?? '' }}</textarea>
					<small class="describe">*@lang('a.fulldescrcat') (@lang('a.notrequired'))</small>
				</div>
			</div>
			@endforeach
			<div class="form-group">
				<label for="link">@lang('a.link')</label>
				<div class="input-group">
					<input type="text"
					class="form-control"
					id="link"
					name="link"
					placeholder="@lang('a.link')"
					value="{{ $category['link'] ?? '' }}"
					required disabled>
					<div class="input-group-append">
						<button type="button" class="btn btn-primary" onclick="$(this).parent().parent().find('input').removeAttr('disabled')">
							<i class="fa fa-lock-open"></i>
						</button>
					</div>
				</div>
				<small class="describe">*@lang('a.catlink') (@lang('a.notrequired'))</small>
			</div>
			<div class="form-group row">
				<div class="col-7">
					<div class="custom-control custom-switch mb-1">
						@if(isset($category))
							<input type="checkbox" class="custom-control-input" id="is_active" name="is_active" {{ $category['is_active'] == 1 ? 'checked' : '' }}>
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
