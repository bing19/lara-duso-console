<div class="block">
	<ul class="nav nav-tabs nav-tabs-block justify-content-end" data-toggle="tabs" role="tablist">
		<li class="nav-item mr-auto block-header">
			<h3 class="block-title">@lang('a.galleries')</h3>
		</li>
		@foreach($languages as $language)
		<li class="nav-item">
			<a class="nav-link {{ ($language->is_main == true ? 'active' : '') }}" href="#gallery-{{$language->short}}">{{$language->name}}</a>
		</li>
		@endforeach
	</ul>

	<div class="block-content">
		<form method="post" action="/galleries/{{$action}}{{ (isset($gallery) ? '/' : '') }}{{ $gallery['id'] ?? ''}}">
			@csrf
			<div class="form-group row">
				<label for="photo-appender" class="pl-3">@lang('a.create_gallery')</label>
				<div class="col-12 mb-2">
					<div class="btn-group btn-group-sm" role="group">
						<button type="button" class="btn btn-default text-danger" onclick="changeWhereToGetPics('text-danger', '3')">
							Загруженные
						</button>
						<button type="button" class="btn btn-default text-info" onclick="changeWhereToGetPics('text-info', '1.7777777777777777')">
							@lang('a.fullwidth')
						</button>
						<button type="button" class="btn btn-default text-primary" onclick="changeWhereToGetPics('text-primary', '1.3333333333333333')">
							@lang('a.banners')
						</button>
						<button type="button" class="btn btn-default text-warning" onclick="changeWhereToGetPics('text-warning', '1')">
							@lang('a.common')
						</button>
					</div>
				</div>
				<div class="col-12 d-flex flex-row flex-wrap" id="photo-appender">
					@if(isset($gallery))
						@foreach($gallery['slides'] as $slide) 
							<div draggable="true" data-slimage="{{ $slide->image }}" style="--background: url({{ $slide->image }})" class="medium-gpreview medium-gpreview-linker">
								<input type="hidden" name="gimage[]" value="{{ $slide->image }}">
								<div class="medium-gpreview-linkerinput">
									<a href="javascript:;" onclick="picRemoverHandler(`{{ $slide->image }}`)">🗙 Удалить фото</a>
									<input type="text" name="link[]" class="form-control form-control-sm" style="width: 120px;" placeholder="@lang('a.link')" value="{{ $slide->link ?? '' }}">
								</div>
							</div>
						@endforeach
					@endif
					<a href="#" 
						class="modal-append-gallery-launcher btn btn-default btn-sm" 
						data-folder-target="1.7777777777777777"
						id="selector-text-info" 
						data-cropped-pic-target="#photo-appender" 
						data-cropped-input-target="#photo-appender"
						style="padding: 30px 38px;margin: 2px; background-color: #f1f1f1;display: none;">
						<i class="fa fa-image text-info"></i>
					</a>
					<a href="#" 
						class="modal-append-gallery-launcher btn btn-default btn-sm" 
						data-folder-target="1.3333333333333333" 
						id="selector-text-primary" 
						data-cropped-pic-target="#photo-appender" 
						data-cropped-input-target="#photo-appender"
						style="padding: 30px 38px;margin: 2px; background-color: #f1f1f1;display: none;">
						<i class="fa fa-image text-primary"></i>
					</a>
					<a href="#" 
						class="modal-append-gallery-launcher btn btn-default btn-sm" 
						data-folder-target="1" 
						id="selector-text-warning" 
						data-cropped-pic-target="#photo-appender" 
						data-cropped-input-target="#photo-appender"
						style="padding: 30px 38px;margin: 2px; background-color: #f1f1f1;display: none;">
						<i class="fa fa-image text-warning"></i>
					</a>
					<a href="#" 
						class="modal-append-gallery-launcher btn btn-default btn-sm" 
						data-folder-target="3"
						id="selector-text-danger" 
						data-cropped-pic-target="#photo-appender" 
						data-cropped-input-target="#photo-appender"
						style="padding: 30px 38px;margin: 2px; background-color: #f1f1f1;display: inline-block;">
						<i class="fa fa-image text-danger"></i>
					</a>
				</div>
				<div class="col-12">
					<small class="describe">*@lang('a.chosepicsforgallery') (@lang('a.required'))</small>
				</div>
			</div>
			<div class="form-group" style="display: none;">
				<label for="domains">@lang('a.append_to')</label>
				<select class="js-select2 form-control" id="domains" name="domains[]" style="width: 100%;" data-placeholder="@lang('a.append_to')" multiple required>
					<option></option>
					@if(isset($gallery))
						@foreach($domains as $domain) 
							<option value="{{ $domain->slug }}" selected>{{ $domain->name }}</option>
						@endforeach
					@else
						@foreach($domains as $domain) 
							<option value="{{ $domain->slug }}" selected>{{ $domain->name }}</option>
						@endforeach
					@endif
				</select>
				<small class="describe">*@lang('a.chosegallerysource') (@lang('a.required'))</small>
			</div>
			<div class="tab-content">
				@foreach($languages as $language)
				<div class="tab-pane {{ ($language->is_main == true ? 'active' : '') }}" id="gallery-{{$language->short}}" role="tabpanel">
					<div class="form-group">
						<label for="title">@lang('a.title') ({{$language->name}})</label>
						<input 
						type="text" 
						class="js-maxlength form-control" 
						id="{{$language->short}}-title" 
						name="{{$language->short}}[title]" 
						maxlength="85" 
						placeholder="@lang('a.title')" 
						value="{{ $gallery[$language->short]['title'] ?? '' }}"
						data-always-show="true" required>
						<small class="describe">*@lang('a.gallerytitle') (@lang('a.required'))</small>
					</div>
					<div class="form-group">
						<label for="short_descr">@lang('a.short_descr') ({{$language->name}})</label>
						@csrf
						<textarea 
						class="form-controls" 
						id="{{$language->short}}-short_descr" 
						name="{{$language->short}}[short_descr]" 
						placeholder="@lang('a.descr')" 
						rows="6" required>{{ $gallery[$language->short]['short_descr'] ?? '' }}</textarea> 
						<small class="describe">*@lang('a.galleryshortdescr') (@lang('a.notrequired'))</small>
					</div>
				</div>
				@endforeach
			</div>
			<div class="form-group" style="padding-left: 2px;">
				<input type="submit" class="btn btn-sm btn-primary" value="@lang('a.save')">
			</div>
		</form>
	</div>
</div>