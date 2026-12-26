<nav id="sidebar" aria-label="Main Navigation">
    <div class="content-header bg-white-5">
        <a class="font-w600 text-dual" href="/">
            <i class="fa fa-project-diagram text-primary"></i>
            <span class="smini-hide">
                <span class="font-size-h5">@lang('a.console')</span>
            </span>
        </a>
        <div>
            <div class="dropdown d-inline-block ml-3">
                <a class="text-dual font-size-sm" id="sidebar-themes-dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" href="#">
                    <i class="si si-drop"></i>
                </a>
            </div>
            <a class="d-lg-none text-dual ml-3" data-toggle="layout" data-action="sidebar_close" href="javascript:void(0)">
                <i class="fa fa-times"></i>
            </a>
        </div>
    </div>

    <div class="content-side content-side-full">
        
        <ul class="nav-main">
            @if(Auth::user()->role !== 'cm')
            <li class="nav-main-item">
                <a class="nav-main-link {{ request()->is('dashboard') ? 'active' : '' }}" href="/dashboard">
                    <i class="nav-main-link-icon si si-cursor"></i>
                    <span class="nav-main-link-name">@lang('a.dashboard')</span>
                </a>
            </li>
            @endif
            
            @if(Auth::user()->role !== 'cm')
            <li class="nav-main-item">
                <a class="nav-main-link {{ request()->is('orders') ? ' active' : '' }}" href="/orders">
                    <i class="nav-main-link-icon si si-basket"></i>
                    <span class="nav-main-link-name">@lang('a.orders')</span>
                </a>
            </li>
            @endif

            @if(Auth::user()->role !== 'cm')
            <li class="nav-main-heading">@lang('a.users')</li>
            @endif

            @if(Auth::user()->role !== 'cm')
            <li class="nav-main-item">
                <a class="nav-main-link {{ request()->is('clients') ? ' active' : '' }}" href="/clients">
                    <i class="nav-main-link-icon si si-share"></i>
                    <span class="nav-main-link-name">@lang('a.clients')</span>
                </a>
            </li>
            @endif

            @if(Auth::user()->role !== 'cm')
            <li class="nav-main-item">
                <a class="nav-main-link {{ request()->is('users') ? ' active' : '' }}" href="/users">
                    <i class="nav-main-link-icon si si-users"></i>
                    <span class="nav-main-link-name">@lang('a.users')</span>
                </a>
            </li>
            @endif
            
            @if(Auth::user()->role !== '')
            <li class="nav-main-heading">@lang('a.products')</li>
            @endif

            @if(Auth::user()->role !== '')
            <li class="nav-main-item">
                <a class="nav-main-link {{ request()->is('products/list') ? ' active' : '' }}" href="/products/list">
                    <i class="nav-main-link-icon si si-grid"></i>
                    <span class="nav-main-link-name">@lang('a.products')</span>
                </a>
            </li>
            @endif

            @if(Auth::user()->role !== '')
            <li class="nav-main-item">
                <a class="nav-main-link {{ request()->is('products/reviews*') ? ' active' : '' }}" href="/products/reviews">
                    <i class="nav-main-link-icon si si-bubbles"></i>
                    <span class="nav-main-link-name">@lang('a.reviews')</span>
                </a>
            </li>
            @endif

            @if(Auth::user()->role !== '')
            <li class="nav-main-item">
                <a class="nav-main-link {{ request()->is('categories') ? ' active' : '' }}" href="/categories">
                    <i class="nav-main-link-icon si si-list"></i>
                    <span class="nav-main-link-name">@lang('a.prod_categories')</span>
                </a>
            </li>
            @endif

            @if(Auth::user()->role !== '')
            <li class="nav-main-item">
                <a class="nav-main-link {{ request()->is('lines') ? ' active' : '' }}" href="/lines">
                    <i class="nav-main-link-icon si si-notebook"></i>
                    <span class="nav-main-link-name">@lang('a.prod_lines')</span>
                </a>
            </li>
            @endif

            @if(Auth::user()->role !== '')
            <li class="nav-main-item">
                <a class="nav-main-link {{ request()->is('designers') ? ' active' : '' }}" href="/designers">
                    <i class="nav-main-link-icon si si-star"></i>
                    <span class="nav-main-link-name">@lang('a.designers')</span>
                </a>
            </li>
            @endif

            @if(Auth::user()->role !== '')
            <li class="nav-main-item">
                <a class="nav-main-link {{ request()->is('brands') ? ' active' : '' }}" href="/brands">
                    <i class="nav-main-link-icon si si-folder-alt"></i>
                    <span class="nav-main-link-name">@lang('a.brands')</span>
                </a>
            </li>
            @endif

            @if(Auth::user()->role !== '')
            <li class="nav-main-heading">@lang('a.mediafiles')</li>
            @endif

            @if(Auth::user()->role !== 'cm')
            <li class="nav-main-item">
                <a class="nav-main-link {{ request()->is('mediafiles') ? ' active' : '' }}" href="/mediafiles">
                    <i class="nav-main-link-icon si si-picture"></i>
                    <span class="nav-main-link-name">@lang('a.mediafiles')</span>
                </a>
            </li>
            @endif

            @if(Auth::user()->role !== 'cm')
            <li class="nav-main-item">
                <a class="nav-main-link {{ request()->is('galleries') ? ' active' : '' }}" href="/galleries">
                    <i class="nav-main-link-icon si si-film"></i>
                    <span class="nav-main-link-name">@lang('a.galleries')</span>
                </a>
            </li>
            @endif

            @if(Auth::user()->role !== 'cm')
            <li class="nav-main-heading">@lang('a.ads')</li>
            @endif

            @if(Auth::user()->role !== 'cm')
            <li class="nav-main-item">
                <a class="nav-main-link {{ request()->is('ads/list') ? ' active' : '' }}" href="/ads/list">
                    <i class="nav-main-link-icon si si-folder"></i>
                    <span class="nav-main-link-name">@lang('a.ads')</span>
                </a>
            </li>
            @endif

            @if(Auth::user()->role !== 'cm')
            <li class="nav-main-item">
                <a class="nav-main-link {{ request()->is('promo/list') ? ' active' : '' }}" href="/promo/list">
                    <i class="nav-main-link-icon si si-tag"></i>
                    <span class="nav-main-link-name">@lang('a.promo')</span>
                </a>
            </li>
            @endif

            @if(Auth::user()->role !== 'cm')
            <li class="nav-main-heading">@lang('a.pages')</li>
            @endif

            @if(Auth::user()->role !== 'cm')
            <li class="nav-main-item">
                <a class="nav-main-link {{ request()->is('pages') ? ' active' : '' }}" href="/pages">
                    <i class="nav-main-link-icon si si-layers"></i>
                    <span class="nav-main-link-name">@lang('a.pages')</span>
                </a>
            </li>
            @endif

            @if(Auth::user()->role !== 'cm')
            <li class="nav-main-item">
                <a class="nav-main-link {{ request()->is('news') ? ' active' : '' }}" href="/news">
                    <i class="nav-main-link-icon si si-note"></i>
                    <span class="nav-main-link-name">@lang('a.news')</span>
                </a>
            </li>
            @endif

            @if(Auth::user()->role !== 'cm')
            <li class="nav-main-heading">@lang('a.general')</li>
            @endif

            @if(Auth::user()->role !== 'cm')
            <li class="nav-main-item">
                <a class="nav-main-link {{ request()->is('settings') ? ' active' : '' }}" href="/settings">
                    <i class="nav-main-link-icon si si-settings"></i>
                    <span class="nav-main-link-name">@lang('a.settings')</span>
                </a>
            </li>
            <li class="nav-main-item">
                <a class="nav-main-link {{ request()->is('settings/currencies*') ? ' active' : '' }}" href="/settings/currencies">
                    <i class="nav-main-link-icon si si-wallet"></i>
                    <span class="nav-main-link-name">@lang('a.currencies')</span>
                </a>
            </li>
            @endif
        </ul>
    </div>
</nav>
