@php $block_id = 'block-' . md5(rand(11111,99999).date('Y-m-d h:i:s')); @endphp

@if($block == 1)
	<div class="card-block selected-type-2" draggable="true" data-block="{{$block_id}}">
		<input type="hidden" id="{{$block_id}}-id" value="1">
		<div style="position:absolute;cursor:pointer;right: 0;margin-right: 15px;color: #d71010ab;" onclick="$(this).parent().remove();$('.prepareLandingJson').removeClass('btn-success').addClass('btn-info');">
			<a><i class="fa fa-times"></i></a>
		</div>
		<div class="row p-4">
			<div class="col-12 text-center">
				<a href="javascript:;" class="btn btn-sm btn-primary mb-2" onclick="modalMediaLanding(`3`, `#{{$block_id}}-bg`, `#{{$block_id}}-input`)">
					<i class="fa fa-image"></i> @lang('a.chose')
				</a>
				<input type="hidden" id="{{$block_id}}-input" value="0">
			</div>
			<div class="col-12" id="{{$block_id}}-bg" style="min-height: 250px; overflow: hidden;"></div>
			<div class="col-12">
				<label><small>Заголовок UA</small></label>
				<input type="text" class="form-control mb-2" placeholder="Заголовок UA" id="{{$block_id}}-head-ua">
				<label><small>Заголовок RU</small></label>
				<input type="text" class="form-control mb-2" placeholder="Заголовок RU" id="{{$block_id}}-head-ru" style="z-index: 2">
				<label><small>Описание UA</small></label>
				<input type="text" class="form-control mb-2" placeholder="Описание UA" id="{{$block_id}}-subhead-ua">
				<label><small>Описание RU</small></label>
				<input type="text" class="form-control mb-2" placeholder="Описание RU" id="{{$block_id}}-subhead-ru">
				<label><small>Высота блока (в пикс)</small></label>
				<input type="text" class="form-control mb-2" placeholder="Высота блока (в пикс)" id="{{$block_id}}-fixed-height">
				<label><small>Цвет текста</small></label>
				<input type="color" class="form-control mb-2" placeholder="Цвет текста" id="{{$block_id}}-text-color">
				<label><small>Цвет заднего фона</small></label>
				<input type="color" class="form-control mb-2" placeholder="Цвет заднего фона" value="#ffffff" id="{{$block_id}}-bg-color">
			</div>
		</div>
	</div>
@elseif($block == 2)
	<div class="card-block selected-type-2" draggable="true" data-block="{{$block_id}}" id="{{$block_id}}-bg" style="min-height: 250px; overflow: hidden;">
		<input type="hidden" id="{{$block_id}}-id" value="2">
		<div style="position:absolute;cursor:pointer;right: 0;margin-right: 15px;color: #d71010ab;" onclick="$(this).parent().remove();$('.prepareLandingJson').removeClass('btn-success').addClass('btn-info');"><a><i class="fa fa-times"></i></a></div>
		<div class="row p-4">
			<div class="col-12 text-center">
				<a href="javascript:;" class="btn btn-sm btn-primary mb-2" onclick="modalMediaLanding(`3`, `#{{$block_id}}-bg`, `#{{$block_id}}-input`)">
					<i class="fa fa-image"></i> @lang('a.chose')
				</a>
				<input type="hidden" id="{{$block_id}}-input" value="0">
			</div>
			<div class="col-12">
				<label><small>Заголовок UA</small></label>
				<input type="text" class="form-control mb-2" placeholder="Заголовок UA" id="{{$block_id}}-head-ua">
				<label><small>Заголовок RU</small></label>
				<input type="text" class="form-control mb-2" placeholder="Заголовок RU" id="{{$block_id}}-head-ru" style="z-index: 2">
				<label><small>Описание UA</small></label>
				<input type="text" class="form-control mb-2" placeholder="Описание UA" id="{{$block_id}}-subhead-ua">
				<label><small>Описание RU</small></label>
				<input type="text" class="form-control mb-2" placeholder="Описание RU" id="{{$block_id}}-subhead-ru">
				<label><small>Высота блока (в пикс)</small></label>
				<input type="text" class="form-control mb-2" placeholder="Высота блока (в пикс)" id="{{$block_id}}-fixed-height">
				<label><small>Цвет текста</small></label>
				<input type="color" class="form-control mb-2" placeholder="Цвет текста" id="{{$block_id}}-text-color">
				<label><small>Цвет заднего фона</small></label>
				<input type="color" class="form-control mb-2" placeholder="Цвет заднего фона" value="#ffffff" id="{{$block_id}}-bg-color">
			</div>
		</div>
	</div>
@elseif($block == 3)
	<div class="card-block selected-type-2" draggable="true" data-block="{{$block_id}}" id="{{$block_id}}-bg" style="min-height: 250px; overflow: hidden;">
		<input type="hidden" id="{{$block_id}}-id" value="3">
		<div style="position:absolute;cursor:pointer;right: 0;margin-right: 15px;color: #d71010ab;" onclick="$(this).parent().remove();$('.prepareLandingJson').removeClass('btn-success').addClass('btn-info');"><a><i class="fa fa-times"></i></a></div>
		<div class="row p-4">
			<div class="col-12 text-center">
				<a href="javascript:;" class="btn btn-sm btn-primary mb-2" onclick="modalMediaLanding(`3`, `#{{$block_id}}-bg`, `#{{$block_id}}-input`)">
					<i class="fa fa-image"></i> @lang('a.chose')
				</a>
				<input type="hidden" id="{{$block_id}}-input" value="0">
			</div>
			<div class="col-12 col-md-6">
				<label><small>Заголовок UA</small></label>
				<input type="text" class="form-control mb-2" placeholder="Заголовок UA" id="{{$block_id}}-head-ua">
				<label><small>Заголовок RU</small></label>
				<input type="text" class="form-control mb-2" placeholder="Заголовок RU" id="{{$block_id}}-head-ru" style="z-index: 2">
				<label><small>Описание UA</small></label>
				<input type="text" class="form-control mb-2" placeholder="Описание UA" id="{{$block_id}}-subhead-ua">
				<label><small>Описание RU</small></label>
				<input type="text" class="form-control mb-2" placeholder="Описание RU" id="{{$block_id}}-subhead-ru">
				<label><small>Высота блока (в пикс)</small></label>
				<input type="text" class="form-control mb-2" placeholder="Высота блока (в пикс)" id="{{$block_id}}-fixed-height">
				<label><small>Цвет текста</small></label>
				<input type="color" class="form-control mb-2" placeholder="Цвет текста" id="{{$block_id}}-text-color">
				<label><small>Цвет заднего фона</small></label>
				<input type="color" class="form-control mb-2" placeholder="Цвет заднего фона" value="#ffffff" id="{{$block_id}}-bg-color">
			</div>
		</div>
	</div>
@elseif($block == 4)
	<div class="card-block selected-type-2" draggable="true" data-block="{{$block_id}}" id="{{$block_id}}-bg" style="min-height: 250px; overflow: hidden;">
		<input type="hidden" id="{{$block_id}}-id" value="4">
		<div style="position:absolute;cursor:pointer;right: 0;margin-right: 15px;color: #d71010ab;" onclick="$(this).parent().remove();$('.prepareLandingJson').removeClass('btn-success').addClass('btn-info');"><a><i class="fa fa-times"></i></a></div>
		<div class="row p-4">
			<div class="col-12 text-center">
				<a href="javascript:;" class="btn btn-sm btn-primary mb-2" onclick="modalMediaLanding(`3`, `#{{$block_id}}-bg`, `#{{$block_id}}-input`)">
					<i class="fa fa-image"></i> @lang('a.chose')
				</a>
				<input type="hidden" id="{{$block_id}}-input" value="0">
			</div>
			<div class="col-12 col-md-6"></div>
			<div class="col-12 col-md-6">
				<label><small>Заголовок UA</small></label>
				<input type="text" class="form-control mb-2" placeholder="Заголовок UA" id="{{$block_id}}-head-ua">
				<label><small>Заголовок RU</small></label>
				<input type="text" class="form-control mb-2" placeholder="Заголовок RU" id="{{$block_id}}-head-ru" style="z-index: 2">
				<label><small>Описание UA</small></label>
				<input type="text" class="form-control mb-2" placeholder="Описание UA" id="{{$block_id}}-subhead-ua">
				<label><small>Описание RU</small></label>
				<input type="text" class="form-control mb-2" placeholder="Описание RU" id="{{$block_id}}-subhead-ru">
				<label><small>Высота блока (в пикс)</small></label>
				<input type="text" class="form-control mb-2" placeholder="Высота блока (в пикс)" id="{{$block_id}}-fixed-height">
				<label><small>Цвет текста</small></label>
				<input type="color" class="form-control mb-2" placeholder="Цвет текста" id="{{$block_id}}-text-color">
				<label><small>Цвет заднего фона</small></label>
				<input type="color" class="form-control mb-2" placeholder="Цвет заднего фона" value="#ffffff" id="{{$block_id}}-bg-color">
			</div>
		</div>
	</div>
@elseif($block == 5)
	<div class="card-block selected-type-2" draggable="true" data-block="{{$block_id}}">
		<input type="hidden" id="{{$block_id}}-id" value="5">
		<div style="position:absolute;cursor:pointer;right: 0;margin-right: 15px;color: #d71010ab;" onclick="$(this).parent().remove();$('.prepareLandingJson').removeClass('btn-success').addClass('btn-info');"><a><i class="fa fa-times"></i></a></div>
		<div class="row p-4">
			<div class="col-12 text-center">
				<a href="javascript:;" class="btn btn-sm btn-primary mb-2" onclick="modalMediaLanding(`3`, `#{{$block_id}}-bg`, `#{{$block_id}}-input`)">
					<i class="fa fa-image"></i> @lang('a.chose')
				</a>
				<input type="hidden" id="{{$block_id}}-input" value="0">
			</div>
			<div class="col-12 col-md-6">
				<label><small>Заголовок UA</small></label>
				<input type="text" class="form-control mb-2" placeholder="Заголовок UA" id="{{$block_id}}-head-ua">
				<label><small>Заголовок RU</small></label>
				<input type="text" class="form-control mb-2" placeholder="Заголовок RU" id="{{$block_id}}-head-ru" style="z-index: 2">
				<label><small>Описание UA</small></label>
				<input type="text" class="form-control mb-2" placeholder="Описание UA" id="{{$block_id}}-subhead-ua">
				<label><small>Описание RU</small></label>
				<input type="text" class="form-control mb-2" placeholder="Описание RU" id="{{$block_id}}-subhead-ru">
				<label><small>Высота блока (в пикс)</small></label>
				<input type="text" class="form-control mb-2" placeholder="Высота блока (в пикс)" id="{{$block_id}}-fixed-height">
				<label><small>Цвет текста</small></label>
				<input type="color" class="form-control mb-2" placeholder="Цвет текста" id="{{$block_id}}-text-color">
				<label><small>Цвет заднего фона</small></label>
				<input type="color" class="form-control mb-2" placeholder="Цвет заднего фона" value="#ffffff" id="{{$block_id}}-bg-color">
			</div>
			<div class="col-12 col-md-6">
				<div id="{{$block_id}}-bg" style="min-height: 250px; overflow: hidden;"></div>
			</div>
		</div>
	</div>
@elseif($block == 6)	
	<div class="card-block selected-type-2" draggable="true" data-block="{{$block_id}}">
		<input type="hidden" id="{{$block_id}}-id" value="6">
		<div style="position:absolute;cursor:pointer;right: 0;margin-right: 15px;color: #d71010ab;" onclick="$(this).parent().remove();$('.prepareLandingJson').removeClass('btn-success').addClass('btn-info');"><a><i class="fa fa-times"></i></a></div>
		<label><small>Описание UA</small></label>
		<textarea id="{{$block_id}}-subhead-ua" class="form-control mb-2" rows="7"></textarea>
		<label><small>Описание RU</small></label>
		<textarea id="{{$block_id}}-subhead-ru" class="form-control mb-2" rows="7"></textarea>
		<div class="row p-4 d-none">
			<div class="col-12 text-center">
				<a href="javascript:;" class="btn btn-sm btn-primary mb-2" onclick="modalMediaLanding(`3`, `#{{$block_id}}-bg`, `#{{$block_id}}-input`)">
					<i class="fa fa-image"></i> @lang('a.chose')
				</a>
				<input type="hidden" id="{{$block_id}}-input" value="0">
			</div>
			<div class="col-12">
				<div id="{{$block_id}}-bg" style="min-height: 250px; overflow: hidden;"></div>
			</div>
			<div class="col-12">
				<input type="text" class="form-control mb-2" placeholder="Заголовок UA" id="{{$block_id}}-head-ua">
				<input type="text" class="form-control d-none mb-2" placeholder="Заголовок RU" id="{{$block_id}}-head-ru">
				<input type="text" class="form-control mb-2" placeholder="Высота блока (в пикс)" id="{{$block_id}}-fixed-height">
				<input type="color" class="form-control mb-2" placeholder="Цвет текста" id="{{$block_id}}-text-color">
				<input type="color" class="form-control mb-2" placeholder="Цвет заднего фона" value="#ffffff" id="{{$block_id}}-bg-color">
			</div>
		</div>
	</div>
@elseif($block == 7)
	<div class="card-block selected-type-2" draggable="true" data-block="{{$block_id}}">
		<input type="hidden" id="{{$block_id}}-id" value="7">
		<div style="position:absolute;cursor:pointer;right: 0;margin-right: 15px;color: #d71010ab;" onclick="$(this).parent().remove();$('.prepareLandingJson').removeClass('btn-success').addClass('btn-info');"><a><i class="fa fa-times"></i></a></div>
		<div class="row p-4">
			<div class="col-12 text-center">
				<a href="javascript:;" class="btn btn-sm btn-primary mb-2" onclick="modalMediaLanding(`3`, `#{{$block_id}}-bg`, `#{{$block_id}}-input`)">
					<i class="fa fa-image"></i> @lang('a.chose')
				</a>
				<input type="hidden" id="{{$block_id}}-input" value="0">
			</div>
			<div class="col-12 col-md-6">
				<div id="{{$block_id}}-bg" style="min-height: 250px; overflow: hidden;"></div>
			</div>
			<div class="col-12 col-md-6">
				<label><small>Заголовок UA</small></label>
				<input type="text" class="form-control mb-2" placeholder="Заголовок UA" id="{{$block_id}}-head-ua" style="z-index: 2">
				<label><small>Заголовок RU</small></label>
				<input type="text" class="form-control mb-2" placeholder="Заголовок RU" id="{{$block_id}}-head-ru" style="z-index: 2">
				<label><small>Описание UA</small></label>
				<input type="text" class="form-control mb-2" placeholder="Описание UA" id="{{$block_id}}-subhead-ua">
				<label><small>Описание RU</small></label>
				<input type="text" class="form-control mb-2" placeholder="Описание RU" id="{{$block_id}}-subhead-ru">
				<label><small>Высота блока (в пикс)</small></label>
				<input type="text" class="form-control mb-2" placeholder="Высота блока (в пикс)" id="{{$block_id}}-fixed-height">
				<label><small>Цвет текста</small></label>
				<input type="color" class="form-control mb-2" placeholder="Цвет текста" id="{{$block_id}}-text-color">
				<label><small>Цвет заднего фона</small></label>
				<input type="color" class="form-control mb-2" placeholder="Цвет заднего фона" value="#ffffff" id="{{$block_id}}-bg-color">
			</div>
		</div>
	</div>
@elseif($block == 8)	
	<div class="card-block selected-type-2" draggable="true" data-block="{{$block_id}}">
		<input type="hidden" id="{{$block_id}}-id" value="8">
		<div style="position:absolute;cursor:pointer;right: 0;margin-right: 15px;color: #d71010ab;" onclick="$(this).parent().remove();$('.prepareLandingJson').removeClass('btn-success').addClass('btn-info');"><a><i class="fa fa-times"></i></a></div>
		<div class="row p-4">
			<div class="col-12 text-center">
				<a href="javascript:;" class="btn btn-sm btn-primary mb-2" onclick="modalMediaLanding(`3`, `#{{$block_id}}-bg`, `#{{$block_id}}-input`)">
					<i class="fa fa-image"></i> @lang('a.chose')
				</a>
				<input type="hidden" id="{{$block_id}}-input" value="0">
			</div>
			<div class="col-12">
				<div id="{{$block_id}}-bg" style="min-height: 250px; overflow: hidden;"></div>
			</div>
			<div class="col-12 d-none">
				<label><small>Заголовок UA</small></label>
				<input type="text" class="form-control mb-2" placeholder="Заголовок UA" id="{{$block_id}}-head-ua">
				<label><small>Заголовок RU</small></label>
				<input type="text" class="form-control mb-2" placeholder="Заголовок RU" id="{{$block_id}}-head-ru">
				<label><small>Описание UA</small></label>
				<input type="text" class="form-control mb-2" placeholder="Описание UA" id="{{$block_id}}-subhead-ua">
				<label><small>Описание RU</small></label>
				<input type="text" class="form-control mb-2" placeholder="Описание RU" id="{{$block_id}}-subhead-ru">
				<label><small>Высота блока (в пикс)</small></label>
				<input type="text" class="form-control mb-2" placeholder="Высота блока (в пикс)" id="{{$block_id}}-fixed-height">
				<label><small>Цвет текста</small></label>
				<input type="color" class="form-control mb-2" placeholder="Цвет текста" id="{{$block_id}}-text-color">
				<label><small>Цвет заднего фона</small></label>
				<input type="color" class="form-control mb-2" placeholder="Цвет заднего фона" value="#ffffff" id="{{$block_id}}-bg-color">
			</div>
		</div>
	</div>
@endif
