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
    <script src="{{ asset('js/plugins/dropzone/dropzone.min.js') }}"></script>
    <script src="{{ asset('js/plugins/trumbowyg/dist/trumbowyg.js') }}"></script>
    <script>
        jQuery(function(){ One.helpers(['datepicker', 'colorpicker', 'maxlength', 'select2', 'masked-inputs', 'rangeslider']); });
        jQuery('.js-simplemde').trumbowyg();
        function ajaxedUpdateFieldOrd(id, field, value, elem){
            $.post("/ajaxed-order-update/" + id + "/" + field + "/" + $(value).val(), {_token: $('[name="csrf-token"]').attr('content')}, function(data) {
                if (data == 'success') {
                    $(elem).addClass('is-valid');
                }
            });
        }

        function getCityWarehouses(el, el2){
            val = $(el).val();
            $.post("/get-city-warehouses/" + val, 
                {_token: $('[name="csrf-token"]').attr('content')}, 
                function(data) {
                    $(el2).select2();
                    if (data.length != 0) {
                        $(el2).html('');
                        $.each(data.data, function(i, val){
                            $(el2).append('<option>' + val.Description + '</option>')
                        });
                    }else{
                        $(el2).html('');
                        $(el2).append('<option selected disabled>Ничего не найдено</option>');
                    }
                }
            );
        }
    </script>
@endsection

@section('content')
    @include('layouts.components.breadcrumbs')

    <div class="content">
        @include('orders.components.edit')
    </div>

@endsection