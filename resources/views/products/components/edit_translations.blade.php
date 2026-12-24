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
		<input type="hidden" name="is_top" value="{{ $product['is_top'] }}">
		<input type="hidden" name="is_sale" value="{{ $product['is_sale'] }}">
		<input type="hidden" name="reviewCount" value="{{ $product['reviewCount'] }}">
		<input type="hidden" name="rating" value="{{ $product['rating'] }}">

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
				value="{{ $product[$language->short]['title'] }}" 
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
				required>{{ $product[$language->short]['short_descr'] }}</textarea> 
			</div>
			<div class="form-group">
				<label for="">@lang('a.full_descr') ({{$language->name}})</label>
				<textarea 
				class="js-simplemde form-control no-resize"
				name="{{$language->short}}[full_descr]" 
				placeholder="@lang('a.full_descr')" 
				id="{{$language->short}}-full_descr"
				required>{{ $product[$language->short]['full_descr'] }}</textarea> 
			</div>
		</div>
		@endforeach

		<div>
			<input type="text" class="form-control mb-2" name="product_link" value="{{ $product['link'] }}" placeholder="Ссылка на товар">
		</div>
		<div class="custom-control custom-switch mb-1 mt-3">
			@if(isset($product))
				<input type="checkbox" class="custom-control-input" id="is_popular" name="is_popular" {{ $product['is_active'] == 1 ? 'checked' : '' }}>
			@else
				<input type="checkbox" class="custom-control-input" id="is_popular" name="is_popular">
			@endif
			<label class="custom-control-label" for="is_popular">Популярый товар</label>
		</div>
		<div class="custom-control custom-switch mb-4">
			@if(isset($product))
				<input type="checkbox" class="custom-control-input" id="is_mainpaged" name="is_mainpaged" {{ $product['is_active'] == 1 ? 'checked' : '' }}>
			@else
				<input type="checkbox" class="custom-control-input" id="is_mainpaged" name="is_mainpaged">
			@endif
			<label class="custom-control-label" for="is_popular">Отображать на главной</label>
		</div>
	</div>
</div>
