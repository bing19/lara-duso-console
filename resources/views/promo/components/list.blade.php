<div class="block">
    <div class="block-content">
        <table class="table table-hover table-vcenter">
            <thead class="thead-dark">
                <tr>
                    <th>@lang('a.campaign')</th>
                    <th>@lang('a.name')</th>
                    <th class="text-center" style="width: 100px;">@lang('a.actions')</th>
                </tr>
            </thead>
            <tbody class="show-firts-fifteen">
                @if($lines->isEmpty())
                <tr>
                    <td colspan="3" class="text-center">@lang('a.no_results')</td>
                </tr>
                @else
                @foreach($lines as $line)
                <tr>
                    <td class="font-w600 font-size-sm">
                        <a href="/promo/edit/{{ $line->id }}">#{{ $line->id }}</a>
                        <p>
                            @foreach(json_decode($line->source) as $source)
                            <span class="badge {{ $sourceColor[$source] }}"><a href="/promo/list/{{ $source }}" class="text-white">{{ $source }}</a></span>
                            @endforeach
                        </p>
                    </td>
                    <td class="font-w600 font-size-sm">
                        @foreach(json_decode($line->names) as $name)
                            @if($name->lang == 'ru')
                                {{$name->title}}
                            @endif
                        @endforeach
                    </td>
                    <td class="text-center">
                        <div class="btn-group">
                            <a href="/promo/edit/{{ $line->id }}" class="btn btn-sm btn-light js-tooltip-enabled" data-toggle="tooltip" data-original-title="@lang('a.edit')">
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
                                data-content="<small>@lang('a.youcantrestore')</small><br><form method='post' action='/promo/delete'><input type='hidden' value='{{ csrf_token() }}' name='_token'><input type='hidden' name='id' value='{{ $line->id }}'><input type='submit' class='btn btn-sm btn-warning mt-2' value='@lang('a.delete')'></form>">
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
