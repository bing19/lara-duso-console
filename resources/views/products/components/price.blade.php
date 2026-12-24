<div class="block block-mode-hidden">
	<div class="block-header block-header-default">
		<button type="button" class="btn-block-option pl-0 pr-2" data-toggle="block-option" data-action="content_toggle"><i class="si si-arrow-up"></i></button>
		<h3 class="block-title">@lang('a.prices')</h3>
	</div>
	<div class="block-content">	
		<div class="form-group row">
			<div class="col-12 col-md-6">
				<label>@lang('a.price')</label>
				<input type="text" class="form-control" name="price" value="{{ $product['price'] ?? '0.00' }}" required placeholder="@lang('a.price')">
			</div>
			<div class="col-12 col-md-6">
				<label>@lang('a.special_price')</label>
				<input type="text" class="form-control" name="special_price" value="{{ $product['special_price'] ?? '0.00' }}" required placeholder="@lang('a.special_price')">
			</div>
			<div class="col-12">
				<span class="describe">*@lang('a.prices_descr')</span>
			</div>
		</div>
	</div>
</div>
