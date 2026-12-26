@extends('layouts.backend')

@section('content')
    @include('layouts.components.breadcrumbs')
    @include('layouts.components.alert')

    <div class="content">
        <div class="block">
            <div class="block-header block-header-default">
                <h3 class="block-title">@lang('a.currencies')</h3>
            </div>
            <div class="block-content">
                <p class="text-muted">
                    Цены товаров в админке задаются в EUR. Валюта по умолчанию определяет валюту магазина и используется для конвертации на фронтенде.
                </p>
                @if($defaultCurrency)
                    <div class="alert alert-info">
                        Валюта магазина: <strong>{{ $defaultCurrency->name }} ({{ $defaultCurrency->short_name }})</strong>.
                        Курс: 1 EUR = {{ $defaultCurrency->exchange_rate_to_eur }} {{ $defaultCurrency->short_name }}.
                    </div>
                @endif

                <form method="post" action="/settings/currencies/add" class="mb-4">
                    @csrf
                    <div class="form-row align-items-end">
                        <div class="form-group col-md-3">
                            <label>Название</label>
                            <input type="text" name="name" class="form-control" required placeholder="Гривна">
                        </div>
                        <div class="form-group col-md-2">
                            <label>Код</label>
                            <input type="text" name="short_name" class="form-control" maxlength="3" required placeholder="UAH">
                        </div>
                        <div class="form-group col-md-2">
                            <label>Символ</label>
                            <input type="text" name="sign" class="form-control" placeholder="₴">
                        </div>
                        <div class="form-group col-md-3">
                            <label>Курс: 1 EUR =</label>
                            <input type="text" name="exchange_rate_to_eur" class="form-control" required placeholder="43.50">
                        </div>
                        <div class="form-group col-md-2">
                            <button type="submit" class="btn btn-primary btn-block">Добавить</button>
                        </div>
                    </div>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="currency-active" name="is_active" checked>
                        <label class="custom-control-label" for="currency-active">Активная валюта</label>
                    </div>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="currency-default" name="is_default">
                        <label class="custom-control-label" for="currency-default">Сразу сделать валютой магазина</label>
                    </div>
                </form>

                <div class="table-responsive">
                    @foreach($currencies as $currency)
                        <form id="currency-update-{{ $currency->id }}" method="post" action="/settings/currencies/update/{{ $currency->id }}">
                            @csrf
                        </form>
                    @endforeach
                    <table class="table table-vcenter">
                        <thead class="thead-dark">
                            <tr>
                                <th>Валюта</th>
                                <th>Код</th>
                                <th>Символ</th>
                                <th>Курс к EUR</th>
                                <th>Статус</th>
                                <th class="text-right">Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($currencies as $currency)
                                <tr>
                                    <td>
                                        <input form="currency-update-{{ $currency->id }}" type="text" name="name" class="form-control form-control-sm" value="{{ $currency->name }}" required>
                                    </td>
                                    <td>
                                        <input form="currency-update-{{ $currency->id }}" type="text" name="short_name" class="form-control form-control-sm" value="{{ $currency->short_name }}" maxlength="3" required>
                                    </td>
                                    <td>
                                        <input form="currency-update-{{ $currency->id }}" type="text" name="sign" class="form-control form-control-sm" value="{{ $currency->sign }}" maxlength="10">
                                    </td>
                                    <td>
                                        <input form="currency-update-{{ $currency->id }}" type="text" name="exchange_rate_to_eur" class="form-control form-control-sm" value="{{ $currency->exchange_rate_to_eur }}" required>
                                    </td>
                                    <td>
                                        <div class="custom-control custom-checkbox">
                                            <input form="currency-update-{{ $currency->id }}" type="checkbox" class="custom-control-input" id="active-{{ $currency->id }}" name="is_active" {{ $currency->is_active ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="active-{{ $currency->id }}">Активна</label>
                                        </div>
                                        @if($currency->is_default)
                                            <span class="badge badge-success mt-1">Валюта магазина</span>
                                        @endif
                                    </td>
                                    <td class="text-right text-nowrap">
                                        <button form="currency-update-{{ $currency->id }}" type="submit" class="btn btn-sm btn-primary">Сохранить</button>
                                        @if(!$currency->is_default)
                                            <form method="post" action="/settings/currencies/default/{{ $currency->id }}" class="d-inline-block">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-light">Сделать основной</button>
                                            </form>
                                            <form method="post" action="/settings/currencies/delete/{{ $currency->id }}" class="d-inline-block" onsubmit="return confirm('Удалить валюту?')">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-light">Удалить</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
