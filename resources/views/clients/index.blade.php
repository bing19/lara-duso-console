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
            <div class="col-12 col-md-9">
                <div class="block">
                    <div class="block-content">
                        <table class="table table-vcenter table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th>@lang('a.clients')</th>
                                    <th class="d-none d-sm-table-cell" style="width: 15%;">Заказы</th>
                                    <th class="d-none d-sm-table-cell" style="width: 15%;">Зарегистрирован</th>
                                    <th style="width: 100px;" class="text-right"><span class="mr-2">@lang('a.actions')</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($users->isEmpty())
                                    <tr>
                                        <td colspan="5" class="text-center">@lang('a.neusersyet')</td>
                                    </tr>
                                @endif
                                @foreach($users as $user)
                                <tr>
                                    <td class="font-size-sm">
                                        <p class="font-w600 mb-1">
                                            <a href="/users/edit/{{ $user->id }}">{{ $user->name }}</a>
                                            <span class="badge badge-info">{{ $user->role }}</span>
                                        </p>
                                        <div>
                                            <small>{{ $user->email }}</small>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td class="d-none d-sm-table-cell">
                                        <small>{{ $user->updated_at }}</small>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a class="btn btn-sm btn-light" href="/clients/edit/{{ $user->id }}">
                                                <i class="fa fa-fw fa-pencil-alt"></i>
                                            </a>
                                            <a class="btn btn-sm btn-light" href="/clients/delete/{{ $user->id }}">
                                                <i class="fa fa-fw fa-times"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="block">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">@lang('a.add')</h3>
                    </div>
                    <div class="block-content">
                        <form method="post" action="/clients/add">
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
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="eml">@lang('a.email')</label>
                                <input 
                                    type="email" 
                                    class="js-maxlength form-control js-maxlength-enabled" 
                                    id="eml" 
                                    name="email" 
                                    maxlength="35" 
                                    placeholder="@lang('a.email')" 
                                    data-always-show="true" 
                                    autocomplete="off"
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
                                    autocomplete="off"
                                    required>
                            </div>
                            <div class="form-group text-right">
                                <input type="submit" class="btn btn-sm btn-primary" value="@lang('a.add')" required>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- END Page Content -->
@endsection
