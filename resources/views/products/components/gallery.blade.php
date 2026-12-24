<div class="block block-mode-hidden">
	<div class="block-header block-header-default">
		<button type="button" class="btn-block-option pl-0 pr-2" data-toggle="block-option" data-action="content_toggle"><i class="si si-arrow-up"></i></button>
		<h3 class="block-title">Доп. фото</h3>
	</div>
	<div class="block-content">	
		<div class="form-group row">
			<label for="photo-appender" class="pl-3">@lang('a.create_gallery')</label>
			<div class="col-12 mb-2 d-none">
				<div class="btn-group btn-group-sm" role="group">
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
				@if(isset($product) && $product['slides'] !== '' && $product['slides'] !== null && $product['slides'] !== 'null')
					@foreach(json_decode($product['slides']) as $slide) 
						<div draggable="true" data-slimage="{{ $slide->image }}" style="--background: url({{ $slide->image }})" class="medium-gpreview medium-gpreview-linker">
							<input type="hidden" name="gimage[]" value="{{ $slide->image }}">
							<div class="medium-gpreview-linkerinput">
								<a href="javascript:;" onclick="picRemoverHandler(`{{ $slide->image }}`)">🗙 Удалить фото</a>
								<input type="text" name="link[]" class="form-control form-control-sm" style="width: 120px;" placeholder="@lang('a.link')" value="{{ $slide->link ?? '' }}">
							</div>
						</div>
					@endforeach
				@endif
				<a href="javascript:;" 
					class="modal-append-gallery-launcher btn btn-default btn-sm" 
					data-folder-target="1.7777777777777777"
					id="selector-text-info" 
					data-cropped-pic-target="#photo-appender" 
					data-cropped-input-target="#photo-appender"
					style="padding: 20px 23px;margin: 2px; background-color: #f1f1f1;display: none;">
					<i class="fa fa-image text-info"></i>
				</a>
				<a href="javascript:;" 
					class="modal-append-gallery-launcher btn btn-default btn-sm" 
					data-folder-target="1.3333333333333333" 
					id="selector-text-primary" 
					data-cropped-pic-target="#photo-appender" 
					data-cropped-input-target="#photo-appender"
					style="padding: 20px 23px;margin: 2px; background-color: #f1f1f1;display: none;">
					<i class="fa fa-image text-primary"></i>
				</a>
				<a href="javascript:;" 
					class="modal-append-gallery-launcher btn btn-default btn-sm" 
					data-folder-target="1" 
					id="selector-text-warning" 
					data-cropped-pic-target="#photo-appender" 
					data-cropped-input-target="#photo-appender"
					style="padding: 20px 23px;margin: 2px; background-color: #f1f1f1;display: inline-block;">
					<i class="fa fa-image text-warning"></i>
				</a>
			</div>
			<div class="col-12">
				<small class="describe">*@lang('a.chosepicsforgallery') (@lang('a.notrequired'))</small>
			</div>
		</div>
	</div>
</div>
