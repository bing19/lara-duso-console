<div class="block">
    <div class="block-content">
        <table class="table table-hover table-vcenter">
            <thead class="thead-dark">
                <tr>
                    <th>@lang('a.brands')</th>
                    <th class="text-center" style="width: 100px;">@lang('a.actions')</th>
                </tr>
            </thead>
            <tbody class="show-firts-fifteen">
                @if($brands->isEmpty())
                <tr>
                    <td colspan="2" class="text-center">@lang('a.no_results')</td>
                </tr>
                @else
                @foreach($brands as $key => $brand)
                <tr>
                    <td class="font-w600 font-size-sm">
                        <a href="/brands/edit/{{ $brand->id }}" style="text-transform: capitalize;">{{ $brand->name }}</a>
                        <p>
                            @foreach(json_decode($brand->source) as $source)
                            <span class="badge {{ $sourceColor[$source] }}"><a href="/brands/{{ $source }}" class="text-white">{{ $source }}</a></span>
                            @endforeach
                        </p>
                    </td>
                    <td class="text-center">
                        <div class="btn-group">
                            <a class="btn btn-sm btn-light js-tooltip-enabled" href='/brands/edit/{{ $brand->id }}'>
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
                                data-content="<small>@lang('a.youcantrestore')</small><br><a class='btn btn-sm btn-warning mt-2' href='/brands/delete/{{ $brand->id }}'>@lang('a.delete')</a>">
                                <i class="fa fa-fw fa-times"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
                @endif
            </tbody>
        </table>
        @if(count($brands) > 15)
            <button class="btn btn-sm btn-default mb-4 ml-2" onclick="$('tbody').toggleClass('show-firts-fifteen')">@lang('a.showhide')</button>
        @endif
    </div>
</div>
