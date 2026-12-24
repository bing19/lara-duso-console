@extends('layouts.backend')

@section('css_before')
    <link rel="stylesheet" href="{{ asset('js/plugins/select2/css/select2.min.css') }}">
@endsection

@section('content')
    @include('layouts.components.breadcrumbs')
    @include('layouts.components.alert')

    <div class="content">
        <div class="block">
            <div class="block-header block-header-default">
                <h3 class="block-title">Редактирование отзыва #{{ $review->id }}</h3>
            </div>
            <div class="block-content">
                <form method="post" action="/products/reviews/update/{{ $review->id }}">
                    @csrf
                    @include('reviews._form')
                    <div class="form-group text-right mt-4">
                        <a href="/products/reviews" class="btn btn-light btn-sm">Отмена</a>
                        <button type="submit" class="btn btn-primary btn-sm">Сохранить</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js_after')
    <script src="{{ asset('js/plugins/select2/js/select2.full.min.js') }}"></script>
    <script>
        jQuery(function () { One.helpers(['select2']); });
    </script>
@endsection
