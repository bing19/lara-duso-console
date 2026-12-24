<div class="block">
    <div class="block-content">
        <table class="table table-hover table-vcenter">
            <thead class="thead-dark">
                <tr>
                    <th>Баннер</th>
                    <th>Инфо</th>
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
                        <img src="{{ $line->pic }}" height="80">
                    </td>
                    <td class="font-w600 font-size-sm">
                        <div><span class="badge badge-danger">{{ $line->lang }}</span> {{ $line->title }}</div>
                        <div>{{ $line->link }}</div>
                        <div>{{ $line->size }}</div>
                    </td>
                    <td class="text-center">
                        <div class="btn-group">
                            <a tabindex="0" 
                                class="btn btn-sm btn-light" 
                                data-placement="left" 
                                data-html="true" 
                                role="button" 
                                data-toggle="popover" 
                                data-trigger="click" 
                                title="@lang('a.deletesure') ?" 
                                data-content="<small>@lang('a.youcantrestore')</small><br><form method='post' action='/ad-banner/delete'><input type='hidden' value='{{ csrf_token() }}' name='_token'><input type='hidden' name='id' value='{{ $line->id }}'><input type='submit' class='btn btn-sm btn-warning mt-2' value='@lang('a.delete')'></form>">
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
