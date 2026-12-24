<div class="block">
	<div class="block-header block-header-default">
		<h3 class="block-title">@lang('a.dependencies') <small>@lang('a.of_a_prod')</small></h3>
	</div>
	<div class="block-content">

		<div class="form-group row">
			<div class="col-9">
				<label>@lang('a.prodpic')</label>
				<div>
					<a href="#" class="modal-media-gallery-launcher btn btn-primary btn-sm" data-folder-target="1" data-cropped-pic-target="#cat-pic-sm" data-cropped-input-target="#cat-pic-input-sm"><i class="fa fa-image"></i> @lang('a.chose')</a>
					<a href="/mediafiles" class="btn btn-sm btn-default pl-0 pr-0" target="_blank"><small>@lang('a.or') @lang('a.uploadnew')</small></a>
				</div>
			</div>
			@if(isset($product))
				<input type="hidden" id="cat-pic-input-sm" name="pic_sm" value="{{ $product['avatar_cube'] }}">
				<div class="col-3" id="cat-pic-sm" onclick="deletePreview(this)">
	                @if($product['avatar_cube'] !== '' && $product['avatar_cube'] !== null)
	                    <div class="image-preview-selected" style="background: #f1f1f1; border-radius: 2px; height: 70px; background: url({{ $product['avatar_cube'] }}); background-size: cover; background-position: center;"></div>
	                @else
	                    <div class="image-preview-default"></div>
	                @endif
				</div>
			@else
				<input type="hidden" id="cat-pic-input-sm" name="pic_sm">
				<div class="col-3" id="cat-pic-sm" onclick="deletePreview(this)">
					<div class="image-preview-default"></div>
				</div>
			@endif
		</div>

		<div class="form-group row">
			<div class="col-9">
				<label>@lang('a.fullpic')</label>
				<div>
					<a href="#" class="modal-media-gallery-launcher btn btn-primary btn-sm" data-folder-target="1.7777777777777777" data-cropped-pic-target="#cat-pic-xl" data-cropped-input-target="#cat-pic-input-xl"><i class="fa fa-image"></i> @lang('a.chose')</a>
					<a href="/mediafiles" class="btn btn-sm btn-default pl-0 pr-0" target="_blank"><small>@lang('a.or') @lang('a.uploadnew')</small></a>
				</div>
			</div>
			@if(isset($product))
				<input type="hidden" id="cat-pic-input-xl" name="pic_xl" value="{{ $product['avatar_big'] }}">
				<div class="col-3" id="cat-pic-xl" onclick="deletePreview(this)">
	                @if($product['avatar_big'] !== '' && $product['avatar_big'] !== null)
	                    <div class="image-preview-selected" style="background: #f1f1f1; border-radius: 2px; height: 70px; background: url({{ $product['avatar_big'] }}); background-size: cover; background-position: center;"></div>
	                @else
	                    <div class="image-preview-default"></div>
	                @endif
				</div>
			@else
			<input type="hidden" id="cat-pic-input-xl" name="pic_xl">
			<div class="col-3" id="cat-pic-xl" onclick="deletePreview(this)">
				<div class="image-preview-default"></div>
			</div>
			@endif
		</div>

		<div class="form-group">
			<label for="brand_id">@lang('a.chose_brand')</label>
			<select class="js-select2 form-control" id="brand_id" name="brand_id" style="width: 100%;" data-placeholder="@lang('a.chose_brand')" required>
				<option></option>
				@if(isset($product))
					@foreach($brands as $brand)
	                	<option value="{{ $brand->id }}" {{ $brand->id == $product['brand_id'] ? 'selected' : '' }}>{{ $brand->name }}</option>
					@endforeach
				@else
					@foreach($brands as $brand)
						<option value="{{ $brand->id }}">{{ $brand->name }}</option>
					@endforeach
				@endif
			</select>
		</div>

		<div class="form-group">
			<label for="categories">@lang('a.chose_categs')</label>
			<select class="js-select2 form-control" id="categories" name="categories[]" style="width: 100%;" data-placeholder="@lang('a.chose_categs')" multiple required>
				<option></option>
				@if(isset($product))
					@foreach($categories as $cat)
		                <option value="{{ $cat->id }}" {{ array_search((string)$cat->id, $product['categories'], true) !== false ? 'selected' : '' }}>
		                	{{ $cat->source }} {{( $cat->parent_id !== 0 ? App\Category::getNameById($cat->parent_id) . ' > ' : '')}}{{ $cat->name }}
		                </option>
					@endforeach
				@else
					@foreach($categories as $cat)
						<option value="{{ $cat->id }}">{{ $cat->source }} {{( $cat->parent_id !== 0 ? App\Category::getNameById($cat->parent_id) . ' > ' : '')}}{{ $cat->name }}</option>
					@endforeach
				@endif
			</select>
		</div>

		<div class="form-group">
			<label for="plines">@lang('a.chose_lines')</label>
			<select class="js-select2 form-control" id="plines" name="plines[]" style="width: 100%;" data-placeholder="@lang('a.chose_lines')" multiple>
				<option></option>
				@if(isset($product))
					@if($product['plines'] !== null)
						@foreach($lines as $line)
							<option value="{{ $line->id }}" {{ array_search((string)$line->id, $product['plines'], true) !== false ? 'selected' : '' }}>
								{{ $line->source }} {{ $line->name }}
							</option>
						@endforeach
					@else
						@foreach($lines as $line)
							<option value="{{ $line->id }}">{{ $line->source }} {{ $line->name }}</option>
						@endforeach
					@endif
				@else
					@foreach($lines as $line)
						<option value="{{ $line->id }}">{{ $line->source }} {{ $line->name }}</option>
					@endforeach
				@endif
			</select>
		</div>

		<div class="form-group">
			<label for="domains">@lang('a.chose_desten')</label>
			<select class="js-select2 form-control" id="domains" name="domains[]" style="width: 100%;" data-placeholder="@lang('a.chose_desten')" multiple required>
				<option></option>
				@if(isset($product))
					@foreach($domains as $domain)
					<option value="{{ $domain->slug }}" {{ array_search($domain->slug, $product['source'], true) !== false ? 'selected' : '' }}>{{ $domain->name }}</option>
					@endforeach
				@else
					@foreach($domains as $domain)
						<option value="{{ $domain->slug }}">{{ $domain->name }}</option>
					@endforeach
				@endif
			</select>
		</div>

		<div class="form-group row">
			<div class="col-7">
				<div class="custom-control custom-switch mb-1">
					@if(isset($product))
						<input type="checkbox" class="custom-control-input" id="is_active" name="is_active" {{ $product['is_active'] == 1 ? 'checked' : '' }}>
					@else
						<input type="checkbox" class="custom-control-input" id="is_active" name="is_active">
					@endif
					<label class="custom-control-label" for="is_active">@lang('a.publish')</label>
				</div>
			</div>
			<div class="col-5 text-right">
				<input type="submit" value="@lang('a.save')" class="btn btn-primary btn-sm">
			</div>
		</div>
	</div>
</div>
