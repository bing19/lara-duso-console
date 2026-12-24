<div class="block block-mode-hidden">
	<div class="block-header block-header-default">
		<button type="button" class="btn-block-option pl-0 pr-2" data-toggle="block-option" data-action="content_toggle"><i class="si si-arrow-up"></i></button>
		<h3 class="block-title">@lang('a.press') <small>@lang('a.of_a_prod')</small></h3>
		<a href="javascript:;" class="btn btn-info btn-sm text-right prepareLandingJson" style="padding: 0.10rem 0.4rem;" onclick="prepareLandingJson(this)"><i class="fa fa-check"></i></a>
		<input type="hidden" name="landing_json">
	</div>
	<div class="block-content">
		<div class="row" style="min-height: 400px;">
			<div id="draggers-elements" style="position: absolute;padding-left: 15px;z-index: 99">
				@for($i = 0; $i < 8; $i++)
					<a class="select-block" data-component="{{$i+1}}" style="cursor: pointer;width: 50px;display: block;">
						<img src="/blocks/{{$i+1}}.png" class="mb-2" style="width: 50px;">
					</a>
				@endfor
			</div>
			<div id="drag-elements" style="padding-left: 75px;width: 100%;padding-right: 15px;">
				@if(isset($product))
			        @if(json_decode($product['landing_json']) !== null)
			            @foreach(json_decode($product['landing_json']) as $key => $section)
			                @php 
			                	$bArr[$key]['input'] = $section->input; 
			                	$bArr[$key]['head_ru'] = $section->head_ru; 
			                	$bArr[$key]['head_ua'] = $section->head_ua; 
			                	$bArr[$key]['subhead_ru'] = $section->subhead_ru; 
			                	$bArr[$key]['subhead_ua'] = $section->subhead_ua; 
			                	$bArr[$key]['block_id'] = $section->block_id; 
			                	$bArr[$key]['fixed_height'] = $section->fixed_height; 
			                	$bArr[$key]['text_color'] = $section->text_color; 
			                	$block = $section->block_id;
			                @endphp
			                
			                @include('products.components.landingblocks')
			            @endforeach
			        @endif
			    @endif
			</div>
		</div>
	</div>
</div>