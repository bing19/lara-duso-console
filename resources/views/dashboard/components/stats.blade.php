<div class="row">
    <div class="col-12 col-md-6 col-lg-6 col-xl-3">
        <a class="block block-rounded block-link-pop border-left border-primary border-4x" href="/visitors">
            <div class="block-content block-content-full">
                <div class="font-size-sm font-w600 text-uppercase text-muted">@lang('a.totalvisitors')</div>
                <div class="font-size-h2 font-w400 text-dark">{{ $visitors }}</div>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-6 col-xl-3">
        <a class="block block-rounded block-link-pop border-left border-primary border-4x" href="/visitors">
            <div class="block-content block-content-full">
                <div class="font-size-sm font-w600 text-uppercase text-muted">@lang('a.totalvisits')</div>
                <div class="font-size-h2 font-w400 text-dark">{{ $visits }}</div>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-6 col-xl-3">
        <a class="block block-rounded block-link-pop border-left border-primary border-4x" href="/products/list">
            <div class="block-content block-content-full">
                <div class="font-size-sm font-w600 text-uppercase text-muted">@lang('a.totalproducts')</div>
                <div class="font-size-h2 font-w400 text-dark">{{ $products }}</div>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-6 col-xl-3">
        <a class="block block-rounded block-link-pop border-left border-primary border-4x" href="/orders/list">
            <div class="block-content block-content-full">
                <div class="font-size-sm font-w600 text-uppercase text-muted">@lang('a.totalorders')</div>
                <div class="font-size-h2 font-w400 text-dark">{{ $orders }}</div>
            </div>
        </a>
    </div>
</div>