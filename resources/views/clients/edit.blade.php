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

    <form method="post" action="/clients/update/{{ $user->id }}">
        <div class="content">
            @csrf
            <div class="row">
                <div class="col-12 col-md-4">
                    <div class="block">
                        <div class="block-header block-header-default">
                            <h3 class="block-title">@lang('a.edit') <small>@lang('a.users')</small></h3>
                        </div>
                        <div class="block-content">
                            @csrf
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
                                value="{{ $user->email }}">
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
                                <label for="name">@lang('a.name')</label>
                                <input 
                                type="text" 
                                class="js-maxlength form-control js-maxlength-enabled" 
                                id="name" 
                                name="name" 
                                maxlength="25" 
                                placeholder="@lang('a.name')" 
                                data-always-show="true"
                                value="{{ $user->name }}">
                            </div>
                            <div class="form-group">
                                <label for="surname">Фамилия</label>
                                <input 
                                type="text" 
                                class="js-maxlength form-control js-maxlength-enabled" 
                                id="surname" 
                                name="surname" 
                                maxlength="25" 
                                placeholder="Фамилия" 
                                data-always-show="true"
                                value="{{ $user->surname }}">
                            </div>
                            <div class="form-group">
                                <label for="email">Телефон</label>
                                <input 
                                type="text" 
                                class="js-maxlength form-control js-maxlength-enabled" 
                                id="phone" 
                                name="phone" 
                                maxlength="35" 
                                placeholder="Телефон" 
                                data-always-show="true" 
                                autocomplete="off"
                                value="{{ $user->phone }}">
                            </div>
                            <div class="form-group text-right">
                                <input type="submit" class="btn btn-sm btn-primary" value="@lang('a.update')" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-8">
                    <div class="block">
                        <div class="block-header block-header-default">
                            <h3 class="block-title">Последние заказы клиента</h3>
                        </div>
                        <div class="block-content">
                            <table class="table table-hover table-vcenter">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>#Заказ</th>
                                        <th>@lang('a.contacts')</th>
                                        <th>@lang('a.products')</th>
                                        <!-- <th>Скидка</th> -->
                                        <th>@lang('a.total')</th>
                                        <th>Статус</th>
                                        <th class="text-center" style="width: 100px;">@lang('a.actions')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(DB::table('deals')->where('user_id', $user->id)->get()->isEmpty())
                                    <tr>
                                        <td colspan="8" class="text-center">@lang('a.no_results')</td>
                                    </tr>
                                    @else
                                    @foreach(DB::table('deals')->where('user_id', $user->id)->get() as $order)
                                    <tr>
                                        <td class="font-w600 font-size-sm">
                                            <div><small>{{ \Carbon\Carbon::parse($order->created_at)->diffForHumans() }}</small></div>
                                            <a href="/orders/edit/{{ $order->id }}">#{{ $order->id }}</a>
                                        </td>
                                        <td class="font-w600 font-size-sm">
                                            <div>{{ $order->checkout_city }}, {{ $order->checkout_street_address }}</div>
                                            <small><a href="tel:{{ $order->checkout_phone }}">{{ $order->checkout_phone }}</a></small>
                                        </td>
                                        <td class="font-w600 font-size-sm" style="min-width: 300px;">
                                            @foreach(json_decode($order->prods_json) as $prod)
                                                <div style="height: 40px;" class="mb-2">
                                                    <img src="{{$prod->pic}}" height="40" style="float: left;">
                                                    <div class="pl-2" style="float: left;width: calc(100% - 40px)">
                                                        {{$prod->title}}
                                                        <div style="font-size: 75%">{{$prod->quantity}} x <strong class="text-danger">{{number_format($prod->price, 2, ',', ' ')}} {{ strtoupper($order->payment_currency) }}</strong> - {{ $prod->brand }}</div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </td>
                                       <!--  <td class="font-w600 font-size-sm">
                                            {{$order->discount}} {{ strtoupper($order->payment_currency) }}
                                        </td> -->
                                        <td class="font-w600 font-size-sm">
                                            {{number_format($order->full_price - $order->discount, 2, ',', ' ')}} {{ strtoupper($order->payment_currency) }}
                                            <div>
                                                <span class="pr-3" data-toggle="tooltip" data-original-title="Выбранный метод оплаты" data-placement="right">
                                                    <small class="badge badge-info">{{ $order->payment }}</small>
                                                </span>
                                            </div>
                                        </td>
                                        <td class="font-w600 font-size-sm" style="max-width: 100px;">
                                            <select class="form-control form-control-sm" onchange="ajaxedUpdateFieldOrd(`{{ $order->id }}`, `status`, this, this)">
                                                <option value="1" {{ ($order->status == 1 ? 'selected' : '') }}>Новый</option>
                                                <option value="2" {{ ($order->status == 2 ? 'selected' : '') }}>Отменен</option>
                                                <option value="5" {{ ($order->status == 5 ? 'selected' : '') }}>Приостановлен</option>
                                                <option value="3" {{ ($order->status == 3 ? 'selected' : '') }}>Оплачен</option>
                                                <option value="4" {{ ($order->status == 4 ? 'selected' : '') }}>Выполнен</option>
                                            </select>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a href="/orders/edit/{{ $order->id }}" class="btn btn-sm btn-light js-tooltip-enabled" data-toggle="tooltip" data-original-title="@lang('a.edit')">
                                                    <i class="fa fa-fw fa-pencil-alt"></i>
                                                </a>
                                                <a tabindex="0" 
                                                    class="btn btn-sm btn-light" 
                                                    data-placement="left" 
                                                    data-html="true" 
                                                    role="button" 
                                                    data-toggle="popover" 
                                                    data-trigger="click" 
                                                    title="@lang('a.deletesure') ?" 
                                                    data-content="<small>@lang('a.youcantrestore')</small><br><a class='btn btn-sm btn-warning mt-2' href='/orders/delete/{{ $order->id }}'>@lang('a.delete')</a>">
                                                    <i class="fa fa-fw fa-times"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- END Page Content -->
@endsection
