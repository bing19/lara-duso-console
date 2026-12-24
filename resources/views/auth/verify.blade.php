@extends('layouts.simple')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 mt-5">
            <div class="block">
                <div class="block-header block-header-default">
                    <h3 class="block-title">@lang('a.verify')</h3>
                </div>

                <div class="block-content pb-4">
                    @if (session('resent'))
                        <div class="alert alert-success" role="alert">
                            {{ __('a.linksent') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
