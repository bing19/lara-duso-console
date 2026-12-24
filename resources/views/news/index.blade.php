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

    <form class="content" method="post" action="/news/mass">
        @csrf
        <div class="row">
            <div class="col-12">
                <div class="block">
                    <div class="block-content">
                        <div class="row">
                            <div class="col-12 col-md-7">
                                {{ $news->links() }}
                            </div>
                            <div class="col-12 col-md-5 text-md-right mb-2">
                                <div class="d-inline-block">
                                    <a class="btn btn-primary btn-sm" href="/news/add">@lang('a.addnews')</a>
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
                                    <th>@lang('a.news')</th>
                                    <th class="d-none d-sm-table-cell" style="width: 15%;">@lang('a.publishedon')</th>
                                    <th class="d-none d-sm-table-cell" style="width: 15%;">@lang('a.date')</th>
                                    <th style="width: 100px;" class="text-right"><span class="mr-2">@lang('a.actions')</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($news->isEmpty())
                                    <tr>
                                        <td colspan="5" class="text-center">@lang('a.nenewsyet')</td>
                                    </tr>
                                @endif
                                @foreach($news as $post)
                                <tr>
                                    <td class="text-center">
                                        <div class="custom-control custom-checkbox custom-control-primary d-inline-block">
                                            <input type="checkbox" class="custom-control-input" id="row_{{$post->id}}" name="{{$post->id}}[row]">
                                            <label class="custom-control-label" for="row_{{$post->id}}"></label>
                                        </div>
                                    </td>
                                    <td class="font-size-sm">
                                        <p class="font-w600 mb-1">
                                            <a href="/news/edit/{{ $post->id }}">{{ $post->title }}</a>
                                        </p>
                                        <p class="text-muted mb-0">
                                            @foreach(json_decode($post->source) as $source)
                                                <span class="badge {{ $sourceColor[$source] }}"><a href="/news/{{ $source }}" class="text-white">{{ $source }}</a></span>
                                            @endforeach
                                        </p>
                                    </td>
                                    <td class="d-none d-sm-table-cell">
                                        @foreach(json_decode($post->categories) as $cat)
                                            <span class="badge badge-info"><a class="text-white">#{{ $cat }}</a></span>
                                        @endforeach
                                    </td>
                                    <td class="d-none d-sm-table-cell">
                                        <small>{{ $post->date }}</small>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a class="btn btn-sm btn-light" href="/news/edit/{{ $post->id }}">
                                                <i class="fa fa-fw fa-pencil-alt"></i>
                                            </a>
                                            <a class="btn btn-sm btn-light" href="/news/delete/{{ $post->id }}">
                                                <i class="fa fa-fw fa-times"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $news->links() }}
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- END Page Content -->
@endsection
