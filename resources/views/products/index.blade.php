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
    <script>
        jQuery(function(){ One.helpers(['datepicker', 'colorpicker', 'maxlength', 'select2', 'masked-inputs', 'rangeslider', 'table-tools-checkable']); });
        $(".on-key-down").keyup(function(event) {
            if (event.keyCode === 13) {
                searchProducts();
            }
        });
    </script>
    <style type="text/css">
        .select2-container{
            margin-top: -3px;
        }

        #main-container > form > div > div > div > div > div > div:nth-child(1) > select{
            display: none;
        }
    </style>
@endsection

@section('content')
    @include('layouts.components.breadcrumbs')
    @include('layouts.components.alert')
    <form class="content" method="post" action="/products/mass">
        @csrf
        <div class="row">
            <div class="col-12">
                <div class="block">
                    <div class="block-content">
                        <div class="row">
                            <div class="col-12 mb-2">
                                <a href="/products/list" class="btn btn-primary d-inline-block mr-3" style="margin-top: -3px">Все товары</a>
                                <input type="text" name="q" class="form-control d-inline-block on-key-down" id="q" placeholder="Поиск" style="max-width: 200px;">
                                <a href="javascript:;" class="btn btn-primary d-inline-block mr-3" style="margin-top: -3px" onclick="searchProducts()">Поиск</a>
                                <select class="js-select2 form-control form-control-sm" style="max-width: 200px;" data-placeholder="По бренду" onchange="window.location.href='/products/brand/' + $(this).val()">
                                    <option></option>
                                    @foreach($brands as $brand) 
                                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                    @endforeach
                                </select>
                                <hr>
                            </div>
                            <div class="col-12 col-md-7">
                                {{ $products->links() }}
                            </div>
                            <div class="col-12 col-md-5 text-md-right mb-2">
                                <div class="d-inline-block">
                                    <a class="btn btn-primary btn-sm" href="/products/new">@lang('a.addproduct')</a>
                                </div>
                                <div class="dropdown d-inline-block">
                                    <button type="button" class="btn btn-outline-default btn-sm dropdown-toggle" id="dropdown-align-outline-primary" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                        @lang('a.actions')
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right font-size-sm" aria-labelledby="dropdown-align-outline-primary" x-placement="bottom-end">
                                        <input type="submit" class="dropdown-item" style="cursor: pointer;" onclick="$('#mass-action').val('publish')" value="@lang('a.publish')">
                                        <input type="submit" class="dropdown-item" style="cursor: pointer;" onclick="$('#mass-action').val('dispublish')" value="@lang('a.dispublish')">
                                        <input type="submit" class="dropdown-item" style="cursor: pointer;" onclick="$('#mass-action').val('delete')" value="@lang('a.delete')">
                                        <input type="hidden" name="action" id="mass-action">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <table class="js-table-checkable table table-vcenter">
                            <thead class="thead-dark">
                                <tr>
                                    <th class="text-center" style="width: 70px;">
                                        <div class="custom-control custom-checkbox custom-control-primary d-inline-block">
                                            <input type="checkbox" class="custom-control-input" id="check-all" name="check-all">
                                            <label class="custom-control-label" for="check-all"></label>
                                        </div>
                                    </th>
                                    <th class="d-none d-sm-table-cell" style="width: 5%;">@lang('a.photos')</th>
                                    <th>@lang('a.products')</th>
                                    <th class="d-none d-md-table-cell" style="width: 20%;">Статистика</th>
                                    <th class="d-none d-md-table-cell" style="width: 15%;">@lang('a.date')</th>
                                    <th style="width: 100px;" class="text-right"><span class="mr-2">@lang('a.actions')</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($products->isEmpty())
                                    <tr>
                                        <td colspan="5" class="text-center">@lang('a.neproductsyet')</td>
                                    </tr>
                                @endif
                                @foreach($products as $product)
                                <tr>
                                    <td class="text-center">
                                        <div class="custom-control custom-checkbox custom-control-primary d-inline-block">
                                            <input type="checkbox" class="custom-control-input" id="row_{{$product->id}}" name="{{$product->id}}[row]">
                                            <label class="custom-control-label" for="row_{{$product->id}}"></label>
                                        </div>
                                    </td>
                                    <td class="d-none d-sm-table-cell">
                                        <img src="{{ $product->avatar_cube }}" width="60">
                                    </td>
                                    <td class="font-size-sm">
                                        <p class="font-w600 mb-1">
                                            <a href="/products/edit/{{ $product->id }}">{{ $product->title }}</a>
                                        </p>
                                        <p class="text-muted mb-0">
                                            @foreach(json_decode($product->source) as $source)
                                                <span class="badge {{ $sourceColor[$source] }}"><a href="/products/list/{{ $source }}" class="text-white">{{ $source }}</a></span>
                                            @endforeach
                                        </p>
                                    </td>
                                    <td class="d-none d-md-table-cell">
                                        <span data-toggle="tooltip" title="Просмотров товара" data-placement="left" class="badge badge-info pl-2 pr-2">Просм: {{ $product->views_count }}</span>
                                        <span data-toggle="tooltip" title="Отзывов" data-placement="left" class="badge badge-info pl-2 pr-2">Отз: {{ $product->reviewCount }}</span>
                                        <span data-toggle="tooltip" title="Рейтинг" data-placement="left" class="badge badge-info pl-2 pr-2">Рейт: {{ $product->rating }}</span>

                                        @if($product->is_active)
                                            <span class="badge badge-info"><a class="text-white">#@lang('a.published')</a></span>
                                        @else
                                            <span class="badge badge-warning"><a class="text-white">#@lang('a.unpublished')</a></span>
                                        @endif
                                    </td>
                                    <td class="d-none d-md-table-cell">
                                        <small>{{ $product->updated_at }}</small>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a class="btn btn-sm btn-light" href="/products/edit/{{ $product->id }}">
                                                <i class="fa fa-fw fa-pencil-alt"></i>
                                            </a>
                                            <a class="btn btn-sm btn-light" href="/products/delete/{{ $product->id }}">
                                                <i class="fa fa-fw fa-times"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
