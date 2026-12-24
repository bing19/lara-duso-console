<div class="block">
    <div class="block-content">
        <table class="table table-hover table-vcenter">
            <thead class="thead-dark">
                <tr>
                    <th>@lang('a.cattitle')</th>
                    <th class="text-center" style="width: 100px;">@lang('a.actions')</th>
                </tr>
            </thead>
            <tbody class="show-firts-fifteen">
                @if($categories->isEmpty())
                <tr>
                    <td colspan="2" class="text-center">@lang('a.no_results')</td>
                </tr>
                @else
                @foreach($categories as $category)
                <tr>
                    <td class="font-w600 font-size-sm">
                        <a href="/categories/edit/{{ $category->id }}">
                            @if($category->parent_id !== 0)
                                {{ App\Category::getNameById($category->parent_id) }} <i class="fa fa-angle-right"></i> 
                            @endif
                            {{ $category->name }}
                        </a>
                        <p>
                            @foreach(json_decode($category->source) as $source)
                            <span class="badge {{ $sourceColor[$source] }}"><a href="/categories/{{ $source }}" class="text-white">{{ $source }}</a></span>
                            @endforeach
                        </p>
                    </td>
                    <td class="text-center">
                        <div class="btn-group">
                            <a href="/categories/add-parent/{{ $category->id }}" class="btn btn-sm btn-light js-tooltip-enabled" data-toggle="tooltip" data-original-title="@lang('a.add')">
                                <i class="fa fa-fw fa-plus"></i>
                            </a>
                            <a href="/categories/edit/{{ $category->id }}" class="btn btn-sm btn-light js-tooltip-enabled" data-toggle="tooltip" data-original-title="@lang('a.edit')">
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
                                data-content="<small>@lang('a.youcantrestore')</small><br><a class='btn btn-sm btn-warning mt-2' href='/categories/delete/{{ $category->id }}'>@lang('a.delete')</a>">
                                <i class="fa fa-fw fa-times"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
                @endif
            </tbody>
        </table>
        @if(count($categories) > 15)
            <button class="btn btn-sm btn-default mb-4 ml-2" onclick="$('tbody').toggleClass('show-firts-fifteen')">@lang('a.showhide')</button>
        @endif
    </div>
</div>
