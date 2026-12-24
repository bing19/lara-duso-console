<div class="block">
    <div class="block-content">
        <table class="table table-hover table-vcenter">
            <thead class="thead-dark">
                <tr>
                    <th>@lang('a.designers')</th>
                    <th class="text-center" style="width: 100px;">@lang('a.actions')</th>
                </tr>
            </thead>
            <tbody class="show-firts-fifteen">
                @if($designers->isEmpty())
                <tr>
                    <td colspan="2" class="text-center">@lang('a.no_results')</td>
                </tr>
                @else
                @foreach($designers as $designer)
                <tr>
                    <td class="font-w600 font-size-sm">
                        <a href="/designers/edit/{{ $designer->id }}">{{ $designer->name }}</a>
                        <p>
                            @foreach(json_decode($designer->source) as $source)
                            <span class="badge {{ $sourceColor[$source] }}"><a href="/designers/{{ $source }}" class="text-white">{{ $source }}</a></span>
                            @endforeach
                        </p>
                    </td>
                    <td class="text-center">
                        <div class="btn-group">
                            <a href="/designers/edit/{{ $designer->id }}" class="btn btn-sm btn-light js-tooltip-enabled" data-toggle="tooltip" data-original-title="@lang('a.edit')">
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
                                data-content="<small>@lang('a.youcantrestore')</small><br><a class='btn btn-sm btn-warning mt-2' href='/designers/delete/{{ $designer->id }}'>@lang('a.delete')</a>">
                                <i class="fa fa-fw fa-times"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
                @endif
            </tbody>
        </table>
        @if(count($designers) > 15)
            <button class="btn btn-sm btn-default mb-4 ml-2" onclick="$('tbody').toggleClass('show-firts-fifteen')">@lang('a.showhide')</button>
        @endif
    </div>
</div>
