<div class="bg-body-light">
    <div class="content content-full">
        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
            <h1 class="flex-sm-fill h3 my-2">{{ $title }}</h1>
            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-alt">
                    <li class="breadcrumb-item">@lang('a.console')</li>
                    @foreach($breadcrumbs as $crumb)
                    @if($crumb == 'search')
                        <li class="breadcrumb-item" aria-current="page">
                            <a class="link-fx">Поиск</a>
                        </li>
                        @php break; @endphp
                    @endif
                    @if($crumb == 'brand')
                        <li class="breadcrumb-item" aria-current="page">
                            <a class="link-fx">@lang('a.' . $crumb)</a>
                        </li>
                        @php break; @endphp
                    @endif
                    <li class="breadcrumb-item" aria-current="page">
                        <a class="link-fx">@lang('a.' . $crumb)</a>
                    </li>
                    @endforeach
                </ol>
            </nav>
        </div>
    </div>
</div>
