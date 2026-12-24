<div class="block block-mode-hidden">
	<div class="block-header block-header-default">
		<button type="button" class="btn-block-option pl-0 pr-2" data-toggle="block-option" data-action="content_toggle"><i class="si si-arrow-up"></i></button>
		<h3 class="block-title">@lang('a.chars') <small>@lang('a.of_a_prod')</small></h3>
	</div>
	<div class="block-content">
		<div class="row">
			<div class="col-12">
				<ol style="padding-left: 15px;" id="chars-listing">
					@if(isset($product))
					@if($product['chars_json'] !== null)
						@foreach($product['chars_json'] as $characteristic)
							<li class="char-list-item mb-2"><a class="remove-charact" onclick="$(this).parent().remove()">&times;</a>
								<div class="pl-3 pr-3 pb-3 pt-2" style="border-radius: 4px; background: #f1f1f1">
									<label class="form-control-label"><small>Русский</small></label>
									<div class="row">
										<div class="col-12 col-md-5">
											<input type="text" name="charsname_ru[]" class="form-control form-control-sm" placeholder="@lang('a.charsname')" value="{{$characteristic->charsname_ru}}">
										</div>
										<div class="col-12 col-md-7">
											<input type="text" name="charsval_ru[]" class="form-control form-control-sm" placeholder="@lang('a.charsval')" value="{{$characteristic->charsval_ru}}">
										</div>
									</div>
									<label class="form-control-label"><small>Українська</small></label>
									<div class="row">
										<div class="col-12 col-md-5">
											<input type="text" name="charsname_ua[]" class="form-control form-control-sm" placeholder="@lang('a.charsname')" value="{{$characteristic->charsname_ua}}">
										</div>
										<div class="col-12 col-md-7">
											<input type="text" name="charsval_ua[]" class="form-control form-control-sm" placeholder="@lang('a.charsval')" value="{{$characteristic->charsval_ua}}">
										</div>
									</div>
								</div>
							</li>
						@endforeach
					@endif
					@endif
				</ol>

				@foreach($languages as $language)
					@php $charsArr[] = $language->short; @endphp
					@php $charsNamesArr[] = $language->name; @endphp
				@endforeach
				<a href="javascript:;" class="text-right btn btn-sm btn-primary mb-3" style="float: right;" onclick='addNewCharacteristic(@php echo json_encode($charsArr); @endphp, @php echo json_encode($charsNamesArr); @endphp, `@lang("a.charsname")`, `@lang("a.charsval")`)'>+ @lang('a.chars')</a>
			</div>
		</div>
	</div>
</div>