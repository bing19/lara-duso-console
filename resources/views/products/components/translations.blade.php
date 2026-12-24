<div class="block">
	<ul class="nav nav-tabs nav-tabs-block justify-content-end" data-toggle="tabs" role="tablist">
		<li class="nav-item mr-auto block-header">
			<h3 class="block-title">@lang('a.edit') <small>@lang('a.categories')</small></h3>
		</li>
		@foreach($languages as $language)
		<li class="nav-item">
			<a class="nav-link {{ ($language->is_main == true ? 'active' : '') }}" href="#product-{{$language->short}}">{{$language->name}}</a>
		</li>
		@endforeach
	</ul>
	<div class="block-content tab-content">

		@foreach($languages as $language)
		<div class="tab-pane {{ ($language->is_main == true ? 'active' : '') }}" id="product-{{$language->short}}" role="tabpanel">
			<div class="form-group">
				<label for="{{$language->name}}-title">@lang('a.title') ({{$language->name}})</label>
				<input 
				type="text" 
				class="js-maxlength form-control" 
				id="{{$language->short}}-title" 
				name="{{$language->short}}[title]" 
				maxlength="40" 
				placeholder="@lang('a.title')" 
				data-always-show="true"
				required>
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
				required></textarea> 
			</div>
			<div class="form-group">
				<label for="">@lang('a.full_descr') ({{$language->name}})</label>
				<textarea 
				class="js-simplemde form-control no-resize"
				name="{{$language->short}}[full_descr]" 
				placeholder="@lang('a.full_descr')" 
				id="{{$language->short}}-full_descr"
				required></textarea> 
			</div>
		</div>
		@endforeach

	</div>
</div>
