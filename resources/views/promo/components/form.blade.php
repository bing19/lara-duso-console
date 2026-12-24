<div class="block">
	<ul class="nav nav-tabs nav-tabs-block justify-content-end" data-toggle="tabs" role="tablist">
		<li class="nav-item mr-auto block-header">
			<h3 class="block-title">@lang('a.promo')</h3>
		</li>
		@foreach($languages as $language)
		<li class="nav-item">
			<a class="nav-link {{ ($language->is_main == true ? 'active' : '') }}" href="#line-{{$language->short}}">{{$language->name}}</a>
		</li>
		@endforeach
	</ul>

	<div class="block-content">
		<form method="post" action="/promo/{{$action}}{{ (isset($line) ? '/' : '') }}{{ $line[0]->id ?? ''}}">
			@csrf
			<div class="form-group" style="display: none;">
				<label for="domains">@lang('a.append_to')</label>
				<select class="js-select2 form-control" id="domains" name="domains[]" style="width: 100%;" data-placeholder="@lang('a.append_to')" multiple required>
					<option></option>
					@if(isset($line))
						@foreach($domains as $domain) 
							<option value="{{ $domain->slug }}" selected>{{ $domain->name }}</option>
						@endforeach
					@else
						@foreach($domains as $domain) 
							<option value="{{ $domain->slug }}" selected>{{ $domain->name }}</option>
						@endforeach
					@endif
				</select>
				<small class="describe">*@lang('a.choselinesource') (@lang('a.required'))</small>
			</div>
			<div class="tab-content">
				@foreach($languages as $language)
				<div class="tab-pane {{ ($language->is_main == true ? 'active' : '') }}" id="line-{{$language->short}}" role="tabpanel">
					<div class="form-group row">
						<div class="col-9">
							<label>Баннер для акции</label>
							<div>
								<a href="#" class="modal-media-gallery-launcher btn btn-primary btn-sm" data-folder-target="3" data-cropped-pic-target="#cat-pic-sm-{{$language->short}}" data-cropped-input-target="#cat-pic-input-sm-{{$language->short}}"><i class="fa fa-image"></i> @lang('a.chose')</a>
								<a href="/mediafiles" class="btn btn-sm btn-default pl-0 pr-0" target="_blank"><small>@lang('a.or') @lang('a.uploadnew')</small></a>
							</div>
						</div>
						@if(isset($line))
							<input type="hidden" id="cat-pic-input-sm-{{$language->short}}" name="pic_sm_{{$language->short}}" value="@foreach(json_decode($line[0]->banners) as $banner){{$banner->lang == $language->short ? $banner->pic : ''}}@endforeach">
							<div class="col-3" id="cat-pic-sm-{{$language->short}}" onclick="deletePreview(this)">
				                @if($line[0]->banners !== '' && $line[0]->banners !== null)
				                    <div class="image-preview-selected" style="background: #f1f1f1; border-radius: 2px; height: 70px; background: url(@foreach(json_decode($line[0]->banners) as $banner){{$banner->lang == $language->short ? $banner->pic : ''}}@endforeach); background-size: cover; background-position: center;"></div>
				                @else
				                    <div class="image-preview-default"></div>
				                @endif
							</div>
						@else
							<input type="hidden" id="cat-pic-input-sm-{{$language->short}}" name="pic_sm_{{$language->short}}">
							<div class="col-3" id="cat-pic-sm-{{$language->short}}" onclick="deletePreview(this)">
								<div class="image-preview-default"></div>
							</div>
						@endif
					</div>

					<div class="form-group">
						<label for="title">@lang('a.title') ({{$language->name}})</label>
						<input 
						type="text" 
						class="js-maxlength form-control" 
						id="{{$language->short}}-title" 
						name="{{$language->short}}[title]" 
						maxlength="85" 
						placeholder="@lang('a.title')" 
						value="@if(isset($line)) @foreach(json_decode($line[0]->names) as $name){{$name->lang == $language->short ? $name->title : ''}}@endforeach @endif"
						data-always-show="true" required>
						<small class="describe">*@lang('a.linetitle') (@lang('a.required'))</small>
					</div>
				</div>
				@endforeach

				<div class="row">
					<div class="col-12">
						<div id="silent_searchselected2">
							@if(isset($line))
					        	@if(json_decode($line[0]->products) !== null)
									@foreach(json_decode($line[0]->products) as $pid)
										@php $pr = App\Product::getById($pid); @endphp
										<span class="badge badge-primary pl-2 pr-2 mr-0">
											<span class="pr-2" style="cursor: pointer;font-weight: 600" onclick="$(this).parent().remove()">×</span>
											{{ $pr['ru']['title'] }} - <strong>{{ $pr['price'] }} EUR</strong>
											<input type="hidden" name="variations[]" value="{{ $pid }}">
										</span>
									@endforeach
								@endif
							@endif
						</div>
						<input type="text" class="form-control mt-2 mb-2" placeholder="Поиск товаров" id="silent_search2">
						<div id="silent_searchresults2" data-nothing="Ничего не найдено" style="box-shadow: 0 0 1px #00000059;" class="mt-2 mb-3"></div>
					</div>
				</div>
			</div>
			<hr>
			<div class="form-group" style="padding-left: 2px;">
				<label for="title">Ссылка (генерируется автоматически)</label>
				<input type="text" class="form-control mt-2 mb-2" name="link" placeholder="Ссылка (генерируется автоматически)" value="{{ (isset($line[0]->link) ? $line[0]->link : '') ?? '' }}">
			</div>
			<div class="form-group" style="padding-left: 2px;">
				<label for="title">Активна до</label>
				<input type="text" class="js-flatpickr form-control bg-white js-flatpickr-enabled flatpickr-input active" id="example-flatpickr-custom" name="active_till" placeholder="Активна до" value="{{ (isset($line[0]->link) ? \Carbon\Carbon::parse($line[0]->active_till)->format('Y-m-d') : '') }}">
			</div>
			<div class="form-group" style="padding-left: 2px;">
				<input type="submit" class="btn btn-sm btn-primary" value="@lang('a.save')">
			</div>
		</form>
	</div>
</div>