@extends('layouts.backend')

@section('css_before')
    <link rel="stylesheet" href="{{ asset('js/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/ion-rangeslider/css/ion.rangeSlider.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/ion-rangeslider/css/ion.rangeSlider.skinHTML5.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/dropzone/dist/min/dropzone.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/trumbowyg/dist/ui/trumbowyg.css') }}">
@endsection

@section('js_after')
    <script src="{{ asset('js/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('js/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js') }}"></script>
    <script src="{{ asset('js/plugins/bootstrap-maxlength/bootstrap-maxlength.min.js') }}"></script>
    <script src="{{ asset('js/plugins/select2/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('js/plugins/jquery.maskedinput/jquery.maskedinput.min.js') }}"></script>
    <script src="{{ asset('js/plugins/ion-rangeslider/js/ion.rangeSlider.min.js') }}"></script>
    <script src="{{ asset('js/plugins/trumbowyg/dist/trumbowyg.js') }}"></script>
    <script src="{{ asset('js/faq.js') }}"></script>
    <script src="{{ asset('js/plugins/dragula.js') }}"></script>
    <script>
        jQuery(function(){ One.helpers(['datepicker', 'colorpicker', 'maxlength', 'select2', 'masked-inputs', 'rangeslider']); });
		dragula([document.getElementById('drag-elements')]);
        jQuery('.js-simplemde').trumbowyg({
            btns: [
                ['viewHTML'],
                ['undo', 'redo'], // Only supported in Blink browsers
                ['formatting'],
                ['strong', 'em', 'del'],
                ['superscript', 'subscript'],
                ['link'],
                ['insertImage'],
                ['justifyLeft', 'justifyCenter', 'justifyRight', 'justifyFull'],
                ['unorderedList', 'orderedList'],
                ['horizontalRule'],
                ['removeformat'],
                ['fullscreen']
            ]
        });
    </script>
@endsection

@section('js_afterall')
    @if(isset($product))
        @php $bArr = []; @endphp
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
                	$bArr[$key]['bg_color'] = $section->bg_color ?? '#ffffff'; 
                	$block = $section->block_id;
                	@include('products.components.landingblocks')
                @endphp
            @endforeach
            <script type="text/javascript">
				let blocks = [];
				let values = @php echo json_encode($bArr); @endphp;

				$("#drag-elements > div").each(function(){
					blocks.push($(this).data('block'))
				})

                $.each(values, function(i, value){
					let val = blocks[i];
					$(`#${val}-input`).val(value.input); 
					$(`#${val}-head-ru`).val(value.head_ru); 
					$(`#${val}-head-ua`).val(value.head_ua);
					$(`#${val}-subhead-ru`).val(value.subhead_ru);
					$(`#${val}-subhead-ua`).val(value.subhead_ua);
					$(`#${val}-id`).val(value.block_id);
					$(`#${val}-fixed-height`).val(value.fixed_height);
					$(`#${val}-text-color`).val(value.text_color);
					$(`#${val}-bg-color`).val(value.bg_color);
					$(`#${val}-bg`).css('background', 'url(' + value.input + ') no-repeat center').css('background-size', 'cover');
				});
            </script>
        @endif
    @endif
@endsection

@section('content')
    @include('layouts.components.breadcrumbs')
    @include('layouts.components.alert')
    <form class="content" method="post" action="/products/update/{{$product['id']}}">
        @csrf
        <div class="row">
            <div class="col-md-6 col-xl-8">
                @include('products.components.edit_translations')
                @include('products.components.landing')
                @include('products.components.chars')
                @include('components.faq')
            </div>
            <div class="col-md-6 col-xl-4">
                @include('products.components.dependencies')
                @include('products.components.price')
                @include('products.components.gallery')
                @include('products.components.connected')
            </div>
        </div>
    </form>
@endsection
