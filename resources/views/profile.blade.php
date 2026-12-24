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
        jQuery(function(){ 
            One.helpers(['datepicker', 'colorpicker', 'maxlength', 'select2', 'masked-inputs', 'rangeslider', 'table-tools-checkable']); 
        });
        jQuery('textarea').trumbowyg();
    </script>
@endsection

@section('content')
    @include('layouts.components.breadcrumbs')
    @include('layouts.components.alert')

    <div class="content">
        @csrf
        <div class="row">
            <div class="col-12 col-md-4">
                <div class="block">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">{{$title}}</small></h3>
                        <span class="badge badge-danger text-right">{{ $user->role }}</span>
                    </div>
                    <div class="block-content">
                        <form method="post" action="/users/update/{{ $user->id }}">
                            @csrf
                            <div class="form-group">
                                <label for="name">@lang('a.name')</label>
                                <input 
                                    type="text" 
                                    class="js-maxlength form-control js-maxlength-enabled" 
                                    id="name" 
                                    name="name" 
                                    maxlength="25" 
                                    placeholder="@lang('a.name')" 
                                    data-always-show="true"
                                    value="{{ $user->name }}" 
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="email">@lang('a.email')</label>
                                <input 
                                    type="email" 
                                    class="js-maxlength form-control js-maxlength-enabled" 
                                    id="email" 
                                    name="email" 
                                    maxlength="35" 
                                    placeholder="@lang('a.email')" 
                                    data-always-show="true" 
                                    autocomplete="off"
                                    value="{{ $user->email }}" 
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="password">@lang('a.password')</label>
                                <input 
                                    type="password" 
                                    class="js-maxlength form-control js-maxlength-enabled" 
                                    id="password" 
                                    name="password" 
                                    maxlength="25" 
                                    placeholder="@lang('a.password')" 
                                    data-always-show="true"
                                    autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label for="">Тема админ панели</label>
                                <select class="form-control" name="theme">
                                    <option value="default" {{($user->theme == 'default' ? 'selected' : '')}}>По умолчанию</option>
                                    <option value="amethyst" {{($user->theme == 'amethyst' ? 'selected' : '')}}>Фиолетовая</option>
                                    <option value="city" {{($user->theme == 'city' ? 'selected' : '')}}>Красная</option>
                                    <option value="flat" {{($user->theme == 'flat' ? 'selected' : '')}}>Зеленая</option>
                                    <option value="modern" {{($user->theme == 'modern' ? 'selected' : '')}}>Голубая</option>
                                    <option value="smooth" {{($user->theme == 'smooth' ? 'selected' : '')}}>Розовая</option>
                                </select>
                            </div>
                            <div class="form-group text-right">
                                <input type="submit" class="btn btn-sm btn-primary" value="@lang('a.update')" required>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <h2>Справка по сайту</h2>
                <p>Продукт <strong>{{ env('APP_NAME') }}</strong> разработан и предназначен для управления сайтом компании <strong>DUSO.UA</strong>. <br>
                    Текущая версия - <strong>v1.04.1</strong>.<br>
                    Поддержиевымые языки сайта: <strong>Рус, Англ, Укр</strong>. Язык админ панели - <strong>Рус</strong>. <br><br>
                    Для справки и вопросов свяжитесь с нами: <br>
                    info@blancweb.com.ua<br>
                    <a href="/settings">Настройки сайта</a>
                </p>
            </div>
        </div>
    </div>

    <!-- END Page Content -->
@endsection
