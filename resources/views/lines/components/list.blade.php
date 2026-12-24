<div class="block">
    <div class="block-content">
        <table class="table table-hover table-vcenter">
            <thead class="thead-dark">
                <tr>
                    <th>@lang('a.prodline')</th>
                    <th class="text-center" style="width: 100px;">@lang('a.actions')</th>
                </tr>
            </thead>
            <tbody class="show-firts-fifteen">
                @if($lines->isEmpty())
                <tr>
                    <td colspan="2" class="text-center">@lang('a.no_results')</td>
                </tr>
                @else
                @foreach($lines as $line)
                <tr>
                    <td class="font-w600 font-size-sm">
                        <a href="/lines/edit/{{ $line->id }}">{{ $line->name }}</a>
                        <p>
                            @foreach(json_decode($line->source) as $source)
                            <span class="badge {{ $sourceColor[$source] }}"><a href="/lines/{{ $source }}" class="text-white">{{ $source }}</a></span>
                            @endforeach
                        </p>
                    </td>
                    <td class="text-center">
                        <div class="btn-group">
                            <a href="/lines/edit/{{ $line->id }}" class="btn btn-sm btn-light js-tooltip-enabled" data-toggle="tooltip" data-original-title="@lang('a.edit')">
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
                                data-content="<small>@lang('a.youcantrestore')</small><br><a class='btn btn-sm btn-warning mt-2' href='/lines/delete/{{ $line->id }}'>@lang('a.delete')</a>">
                                <i class="fa fa-fw fa-times"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
                @endif
            </tbody>
        </table>
        @if(count($lines) > 15)
            <button class="btn btn-sm btn-default mb-4 ml-2" onclick="$('tbody').toggleClass('show-firts-fifteen')">@lang('a.showhide')</button>
        @endif
    </div>
</div>
