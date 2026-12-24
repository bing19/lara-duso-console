<div class="block">
    <div class="block-content">
        <table class="table table-vcenter table-hover">
            <thead class="thead-dark">
                <tr>
                    <th style="width: 20%;">@lang('a.galleries')</th>
                    <th class="d-none d-sm-table-cell">@lang('a.slides')</th>
                    <th style="width: 100px;" class="text-right"><span class="mr-2">@lang('a.actions')</span></th>
                </tr>
            </thead>
            <tbody>
                @if($galleries->isEmpty())
                <tr>
                    <td colspan="5" class="text-center">@lang('a.nogallsyet')</td>
                </tr>
                @endif
                @foreach($galleries as $gallery)
                <tr>
                    <td class="font-size-sm">
                        <p class="font-w600 mb-1">
                            <a href="/galleries/edit/{{ $gallery->id }}">{{ $gallery->title }}</a>
                        </p>
                        @foreach(json_decode($gallery->source) as $source)
                            <span class="badge badge-info">{{ $source }}</span>
                        @endforeach
                    </td>
                    <td class="d-none d-sm-table-cell overflow-hidden">
                        @foreach(json_decode($gallery->slides) as $key => $slide)
                            <div style="--background: url({{ $slide->image }})" class="small-gpreview"></div>
                            @php
                                if($key == 3){break;}
                            @endphp
                        @endforeach
                    </td>
                    <td class="text-center">
                        <div class="btn-group">
                            <a class="btn btn-sm btn-light" href="/galleries/edit/{{ $gallery->id }}">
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
                                data-content="<small>@lang('a.youcantrestore')</small><br><a class='btn btn-sm btn-warning mt-2' href='/galleries/delete/{{ $gallery->id }}'>@lang('a.delete')</a>">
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