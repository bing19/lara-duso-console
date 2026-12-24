<div class="block">
    <div class="block-content">
        <table class="table table-hover table-vcenter">
            <thead class="thead-dark">
                <tr>
                    <th>@lang('a.pagename')</th>
                    <th class="text-center" style="width: 100px;">@lang('a.actions')</th>
                </tr>
            </thead>
            <tbody>
                @if($pages->isEmpty())
                <tr>
                    <td colspan="2" class="text-center">@lang('a.no_results')</td>
                </tr>
                @else
                @foreach($pages as $page)
                <tr>
                    <td class="font-w600 font-size-sm">
                        <a href="/pages/edit/{{ $page->id }}">{{ $page->title }}</a>
                        <p>
                            @foreach(json_decode($page->source) as $source)
                            <span class="badge {{ $sourceColor[$source] }}"><a href="/pages/{{ $source }}" class="text-white">{{ $source }}</a></span>
                            @endforeach
                        </p>
                    </td>
                    <td class="text-center">
                        <div class="btn-group">
                            <a href="/pages/edit/{{ $page->id }}" class="btn btn-sm btn-light js-tooltip-enabled" data-toggle="tooltip" data-original-title="@lang('a.edit')">
                                <i class="fa fa-fw fa-pencil-alt"></i>
                            </a>
                            <a href="/pages/delete/{{ $page->id }}" class="btn btn-sm btn-light js-tooltip-enabled" data-toggle="tooltip" data-original-title="@lang('a.delete')">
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
