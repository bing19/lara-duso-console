<div class="block">
    <ul class="nav nav-tabs nav-tabs-block justify-content-end" data-toggle="tabs" role="tablist">
        <li class="nav-item mr-auto block-header">
            <h3 class="block-title">@lang('a.mediafiles')</h3>
        </li>
        @foreach($folders as $key => $folder)
        <li class="nav-item">
            <a class="nav-link {{ ($key == 0 ? 'active' : '') }}" href="#folder-{{$key}}" onclick="loadImagesFolder('{{$folder}}', '#folder-{{$key}}-row')">
                <span class="d-none d-lg-inline-block">@lang('a.'.$folder)</span>
                <span class="d-inline-block d-lg-none">{{ mb_substr(__('a.'.$folder),0,1,'UTF-8') }}</span>
            </a>
        </li>
        @endforeach
    </ul>
    <div class="block-content tab-content">
        @foreach($folders as $key => $folder)
        <div class="tab-pane mh-400 {{ ($key == 0 ? 'active' : '') }}" id="folder-{{$key}}" role="tabpanel">
            <div id="folder-{{$key}}-row" class="row">
                <div class="lds-roller"><div></div><div></div><div></div><div></div></div>
            </div>
        </div>
        @endforeach
    </div>
</div>