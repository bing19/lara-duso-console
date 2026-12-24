@extends('layouts.backend')

@section('css_before')
    <link rel="stylesheet" href="{{ asset('js/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/ion-rangeslider/css/ion.rangeSlider.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/ion-rangeslider/css/ion.rangeSlider.skinHTML5.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/dropzone/dist/min/dropzone.min.css') }}">
@endsection

@section('js_after')
    <script src="{{ asset('js/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('js/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js') }}"></script>
    <script src="{{ asset('js/plugins/bootstrap-maxlength/bootstrap-maxlength.min.js') }}"></script>
    <script src="{{ asset('js/plugins/select2/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('js/plugins/jquery.maskedinput/jquery.maskedinput.min.js') }}"></script>
    <script src="{{ asset('js/plugins/ion-rangeslider/js/ion.rangeSlider.min.js') }}"></script>
    <script src="{{ asset('js/plugins/easy-pie-chart/jquery.easypiechart.min.js') }}"></script>
    <script src="{{ asset('js/plugins/jquery-sparkline/jquery.sparkline.min.js') }}"></script>
    <script src="{{ asset('js/plugins/chart.js/Chart.bundle.min.js') }}"></script>
    <script>
        !function(e){var r={};function t(a){if(r[a])return r[a].exports;var o=r[a]={i:a,l:!1,exports:{}};return e[a].call(o.exports,o,o.exports,t),o.l=!0,o.exports}t.m=e,t.c=r,t.d=function(e,r,a){t.o(e,r)||Object.defineProperty(e,r,{enumerable:!0,get:a})},t.r=function(e){"undefined"!=typeof Symbol&&Symbol.toStringTag&&Object.defineProperty(e,Symbol.toStringTag,{value:"Module"}),Object.defineProperty(e,"__esModule",{value:!0})},t.t=function(e,r){if(1&r&&(e=t(e)),8&r)return e;if(4&r&&"object"==typeof e&&e&&e.__esModule)return e;var a=Object.create(null);if(t.r(a),Object.defineProperty(a,"default",{enumerable:!0,value:e}),2&r&&"string"!=typeof e)for(var o in e)t.d(a,o,function(r){return e[r]}.bind(null,o));return a},t.n=function(e){var r=e&&e.__esModule?function(){return e.default}:function(){return e};return t.d(r,"a",r),r},t.o=function(e,r){return Object.prototype.hasOwnProperty.call(e,r)},t.p="",t(t.s=2)}([,,function(e,r,t){e.exports=t(3)},function(e,r){function t(e,r){for(var t=0;t<r.length;t++){var a=r[t];a.enumerable=a.enumerable||!1,a.configurable=!0,"value"in a&&(a.writable=!0),Object.defineProperty(e,a.key,a)}}var a=function(){function e(){!function(e,r){if(!(e instanceof r))throw new TypeError("Cannot call a class as a function")}(this,e)}return function(e,r,a){r&&t(e.prototype,r),a&&t(e,a)}(e,null,[{key:"initChartsChartJS",value:function(){Chart.defaults.global.defaultFontColor="#999",Chart.defaults.global.defaultFontStyle="600",Chart.defaults.scale.gridLines.color="rgba(0,0,0,.05)",Chart.defaults.scale.gridLines.zeroLineColor="rgba(0,0,0,.1)",Chart.defaults.scale.ticks.beginAtZero=!0,Chart.defaults.global.elements.line.borderWidth=2,Chart.defaults.global.elements.point.radius=4,Chart.defaults.global.elements.point.hoverRadius=6,Chart.defaults.global.tooltips.cornerRadius=3,Chart.defaults.global.legend.labels.boxWidth=15;var e,r,t=jQuery(".js-chartjs-lines"),a=jQuery(".js-chartjs-bars"),o=jQuery(".js-chartjs-radar"),n=jQuery(".js-chartjs-polar"),l=jQuery(".js-chartjs-pie"),i=jQuery(".js-chartjs-donut");e={labels:{{App\Visits::labelsThisWeek()}},datasets:[{label:"@lang('a.visits')",fill:!0,backgroundColor:"rgba(220,220,220,.3)",borderColor:"rgba(220,220,220,1)",pointBackgroundColor:"rgba(220,220,220,1)",pointBorderColor:"#fff",pointHoverBackgroundColor:"#fff",pointHoverBorderColor:"rgba(220,220,220,1)",data:{{App\Visits::visitsThisWeek()}}},{label:"@lang('a.orders')",fill:!0,backgroundColor:"rgba(171, 227, 125, .3)",borderColor:"rgba(171, 227, 125, 1)",pointBackgroundColor:"rgba(171, 227, 125, 1)",pointBorderColor:"#fff",pointHoverBackgroundColor:"#fff",pointHoverBorderColor:"rgba(171, 227, 125, 1)",data:{{App\Visits::ordersThisWeek()}}}]},r={labels:[{!! $domains !!}],datasets:[{data:[48,26,26],backgroundColor:["rgba(171, 227, 125, 1)","rgba(250, 219, 125, 1)","rgba(117, 176, 235, 1)"],hoverBackgroundColor:["rgba(171, 227, 125, .75)","rgba(250, 219, 125, .75)","rgba(117, 176, 235, .75)"]}]},t.length&&new Chart(t,{type:"line",data:e}),a.length&&new Chart(a,{type:"bar",data:e}),o.length&&new Chart(o,{type:"radar",data:e}),n.length&&new Chart(n,{type:"polarArea",data:r}),l.length&&new Chart(l,{type:"pie",data:r}),i.length&&new Chart(i,{type:"doughnut",data:r})}},{key:"initRandomEasyPieChart",value:function(){jQuery(".js-pie-randomize").on("click",function(e){jQuery(e.currentTarget).parents(".block").find(".pie-chart").each(function(e,r){return jQuery(r).data("easyPieChart").update(Math.floor(100*Math.random()+1))})})}},{key:"init",value:function(){this.initChartsChartJS(),this.initRandomEasyPieChart()}}]),e}();jQuery(function(){a.init()})}]);
        jQuery(function(){ One.helpers(['datepicker', 'colorpicker', 'maxlength', 'select2', 'masked-inputs', 'rangeslider', 'easy-pie-chart', 'sparkline']); });
    </script>
@endsection

@section('content')
    @include('layouts.components.alert')
    <div class="bg-image overflow-hidden" style="background-image: url('/media/global/bg.jpg');">
        <div class="bg-primary-dark-op">
            <div class="content content-narrow content-full">
                <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center mt-5 mb-2 text-left">
                    <div class="flex-sm-fill">
                        <h1 class="font-w600 text-white mb-0">{{ $title }}</h1>
                        <h2 class="h4 font-w400 text-white-75 mb-0 js-appear-enabled animated fadeIn" data-toggle="appear" data-timeout="1250">
                            {{ __('a.greetings' . rand(1,15), ['name' => Auth::user()->name]) }}
                        </h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content">
        @include('dashboard.components.stats')
        <div class="row">
            <div class="col-12 col-md-8">
                <div class="block">
                    <div class="block-header">
                        <h3 class="block-title">@lang('a.visits')\@lang('a.orders')</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" data-toggle="block-option" data-action="state_toggle" data-action-mode="demo">
                                <i class="si si-refresh"></i>
                            </button>
                        </div>
                    </div>
                    <div class="block-content block-content-full text-center">
                        <div class="py-3">
                            <canvas class="js-chartjs-lines"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="block">
                    <div class="block-header">
                        <h3 class="block-title">Последние @lang('a.visits')</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" data-toggle="block-option" data-action="state_toggle" data-action-mode="demo">
                                <i class="si si-refresh"></i>
                            </button>
                        </div>
                    </div>
                    <div class="block-content block-content-full text-center p-0 m-0">
                        <div class="p-3">
                            <table class="table table-vcenter table-hover">
                                <tbody>
                                    @foreach(App\Visits::orderBy('created_at', 'desc')->limit(10)->get() as $vi)
                                    <tr>
                                        <td class="text-left">
                                            <a href="https://www.google.com/maps/place/{{($vi->state_prov !== null ? $vi->state_prov . ',' : '')}} {{$vi->country}}" target="_blank">
                                                {{($vi->state_prov !== null ? $vi->state_prov . ',' : '')}} {{$vi->country}}
                                            </a>
                                        </td>
                                        <td class="text-right">
                                            <small style="white-space: nowrap;">{{\Carbon\Carbon::parse($vi->created_at)->format('d/m/Y h:i')}}</small>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
