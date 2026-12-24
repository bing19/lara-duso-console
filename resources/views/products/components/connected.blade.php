<div class="block block-mode-hidden">
	<div class="block-header block-header-default">
		<button type="button" class="btn-block-option pl-0 pr-2" data-toggle="block-option" data-action="content_toggle"><i class="si si-arrow-up"></i></button>
		<h3 class="block-title">@lang('a.connected')</h3>
	</div>
	<div class="block-content">
		<div class="row">
			<div class="col-12">
				<div id="silent_searchselected">
					@if(isset($product))
			        	@if($product['similar'] !== null)
							@foreach($product['similar'] as $pid)
								@php $pr = App\Product::getById($pid); @endphp
								<span class="badge badge-primary pl-2 pr-2 mr-0">
									<span class="pr-2" style="cursor: pointer;font-weight: 600" onclick="$(this).parent().remove()">×</span>
									{{ $pr['ru']['title'] }} - <strong>{{ $pr['price'] }} EUR</strong>
									<input type="hidden" name="similar[]" value="{{ $pid }}">
								</span>
							@endforeach
						@endif
					@endif
				</div>
				<input type="text" class="form-control mt-2 mb-2" placeholder="Поиск товаров" id="silent_search">
				<div id="silent_searchresults" data-nothing="Ничего не найдено" style="box-shadow: 0 0 1px #00000059;" class="mt-2 mb-3"></div>
			</div>
		</div>
	</div>
</div>

<div class="block block-mode-hidden">
	<div class="block-header block-header-default">
		<button type="button" class="btn-block-option pl-0 pr-2" data-toggle="block-option" data-action="content_toggle"><i class="si si-arrow-up"></i></button>
		<h3 class="block-title">Вариации товара</h3>
	</div>
	<div class="block-content">
		<div class="row">
			<div class="col-12">
				<div id="silent_searchselected2">
					@if(isset($product))
			        	@if($product['variations'] !== null)
							@foreach($product['variations'] as $pid)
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
</div>