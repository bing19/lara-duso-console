<form method="post" class="row" action="/orders/update/{{ $order->id }}">
    @csrf
    <div class="col-12 col-md-7">
        <div class="block">
            <div class="block-content tab-content row">
                <div class="col-12 col-md-7">
                    <h2>@lang('a.order') #{{ $order->id }}</h2>
                </div>
                <div class="col-12 col-md-5 text-right mb-2">
                    <div><small>Создан: {{ $order->created_at->format('d/m/y h:i:s') }}</small></div>
                    <div><small>Обновлен: {{ $order->updated_at->format('d/m/y h:i:s') }}</small></div>
                </div>
                <div class="col-12 p-0 pl-1 pb-4 pt-3">
                    @foreach(json_decode($order->prods_json) as $prod)
                    <div style="height: 40px;" class="mb-2">
                        <img src="{{$prod->pic}}" height="40" style="float: left;">
                        <div class="pl-2" style="float: left;width: calc(100% - 40px)">
                            {{$prod->title}}
                            <div style="font-size: 75%">{{$prod->quantity}} x <strong class="text-danger">{{number_format($prod->price, 2, ',', ' ')}} {{ strtoupper($order->payment_currency) }}</strong> - {{ $prod->brand }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="col-12 mb-3">
                    <hr>
                    <div><strong>Комментарий клиента:</strong></div>
                    <div>{{ $order->checkout_comment ?? 'Ничего не указано' }}</div>
                </div>
                <div class="col-12">
                    <hr>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox mb-1">
                            <input type="checkbox" class="custom-control-input" id="example-cb-custom3" {{ $order->is_callback == 1 ? 'checked' : '' }} disabled>
                            <label class="custom-control-label" for="example-cb-custom3">Не подтверждать заказ с клиентом</label>
                        </div>
                        <div class="custom-control custom-checkbox mb-1">
                            <input type="checkbox" class="custom-control-input" id="example-cb-custom1" {{ $order->thanx_emailed == 1 ? 'checked' : '' }} disabled>
                            <label class="custom-control-label" for="example-cb-custom1">Благодарственный Email отправлен</label>
                        </div>
                        <div class="custom-control custom-checkbox mb-1">
                            <input type="checkbox" class="custom-control-input" id="example-cb-custom2" {{ $order->thanx_seen == 1 ? 'checked' : '' }} disabled>
                            <label class="custom-control-label" for="example-cb-custom2">Благодарственный Email прочитан</label>
                        </div>
                        <div class="custom-control custom-checkbox mb-1">
                            <input type="checkbox" class="custom-control-input" id="example-cb-custom3" {{ $order->is_purchased == 1 ? 'checked' : '' }} disabled>
                            <label class="custom-control-label" for="example-cb-custom3">Заказ оплачен</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-5">
        <div class="block">
            <div class="block-content tab-content">
                <a href="javascript:;" onclick="$('#show-client').show();$('#edit-client').hide();">О клиенте</a> \
                <a href="javascript:;" onclick="$('#show-client').hide();$('#edit-client').show();">Редактировать</a>
                <hr>
                <div id="show-client">
                    <span class="badge badge-danger" style="float: right;">{{ $order->client_lang }}</span>
                    <h5>Имя: {{ $order->checkout_firstn }} {{ $order->checkout_lastn }}<br>
                        <small>{{ $order->checkout_email }}</small><br>
                        <small>{{ $order->checkout_phone }}</small>
                    </h5>
                    <div><small>Город:</small> <strong>{{ $order->checkout_city }}</strong></div>
                    <div><small>Адрес:</small> <strong>{{ $order->checkout_street_address }}</strong></div>
                    <div class="mb-3"><small>Почтовое отделение:</small><br> <strong>{{ $order->checkout_company }}</strong></div>
                </div>
                <div id="edit-client" style="display: none;">
                    <div class="form-group">
                        <label class="form-control-label">Имя клиента</label>
                        <input type="text" class="form-control" value="{{ $order->checkout_firstn }}" onchange="ajaxedUpdateFieldOrd(`{{ $order->id }}`, `checkout_firstn`, this, this)" placeholder="Имя">
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Фамилия клиента</label>
                        <input type="text" class="form-control" value="{{ $order->checkout_lastn }}" onchange="ajaxedUpdateFieldOrd(`{{ $order->id }}`, `checkout_lastn`, this, this)" placeholder="Фамилия">
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Email адрес</label>
                        <input type="text" class="form-control" value="{{ $order->checkout_email }}" onchange="ajaxedUpdateFieldOrd(`{{ $order->id }}`, `checkout_email`, this, this)" placeholder="Email">
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Контактный телефон</label>
                        <input type="text" class="form-control" value="{{ $order->checkout_phone }}" onchange="ajaxedUpdateFieldOrd(`{{ $order->id }}`, `checkout_phone`, this, this)" placeholder="Контактный телефон">
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Домашний адрес</label>
                        <input type="text" class="form-control" value="{{ $order->checkout_street_address }}" onchange="ajaxedUpdateFieldOrd(`{{ $order->id }}`, `checkout_street_address`, this, this)" placeholder="Домашний адрес">
                    </div>
                    <div class="form-group">
                        <label for="checkout-country">Населенный пункт</label>
                        <select style="width:100%" id="checkout-country" onchange="getCityWarehouses(this, '#checkout_warehouse'); ajaxedUpdateFieldOrd(`{{ $order->id }}`, `checkout_city`, this, this)" class="form-control js-select2" required>
                            <option value="{{ $order->checkout_city }}">Выбран клиентом: {{ $order->checkout_city }}</option>
                            @include('components.city-' . $order->client_lang)
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="checkout-country">Почтовое отделение</label>
                        <select style="width:100%" id="checkout_warehouse" class="form-control js-select2" onchange="ajaxedUpdateFieldOrd(`{{ $order->id }}`, `checkout_company`, '#checkout_warehouse', '#checkout_warehouse')">
                            <option value="{{ $order->checkout_company }}">Выбрано: {{ $order->checkout_company }}</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="block">
            <div class="block-content tab-content">
                <div class="form-group">
                    @if($order->have_promocode !== '')
                    <div>
                        Клиент использовал промокод: <strong class="text-danger">{{ $order->have_promocode }}</strong>
                    </div>
                    @endif
                </div>
                <div class="form-group">
                    <div class="form-group" style="position: relative;">
                        <label for="checkout-country">Сменить цену вручную</label>
                        <input type="text" class="form-control" value="{{$order->full_price - $order->discount}}" @if($order->is_purchased !== 1) onchange="ajaxedUpdateFieldOrd(`{{ $order->id }}`, `full_price`, this, this)" @endif placeholder="Цена заказа">
                        <small>Цена заказа (*Цена показана клиенту и передаеться в сервис оплаты). Цена не будет изменена, если заказ уже оплачен</small>
                        <span style="position: absolute;right: 0; top: 0;margin-top: 37px;margin-right: 12px;">{{ strtoupper($order->payment_currency) }}</span>
                    </div>
                    <div>
                        <span class="pr-3" data-toggle="tooltip" data-original-title="Выбранный метод оплаты" data-placement="right">
                            <small class="badge badge-info">{{ $order->payment }}</small>
                        </span>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-8">
                        <select class="form-control form-control-sm" onchange="ajaxedUpdateFieldOrd(`{{ $order->id }}`, `status`, this, this)">
                            <option value="1" {{ ($order->status == 1 ? 'selected' : '') }}>Новый</option>
                            <option value="2" {{ ($order->status == 2 ? 'selected' : '') }}>Отменен</option>
                            <option value="5" {{ ($order->status == 5 ? 'selected' : '') }}>Приостановлен</option>
                            <option value="3" {{ ($order->status == 3 ? 'selected' : '') }}>Оплачен</option>
                            <option value="4" {{ ($order->status == 4 ? 'selected' : '') }}>Выполнен</option>
                            <option value="6" {{ ($order->status == 6 ? 'selected' : '') }}>В ожидании оплаты</option>
                            <option value="7" {{ ($order->status == 7 ? 'selected' : '') }}>В обработке</option>
                        </select>
                    </div>
                    <div class="col-4 text-right">
                        <input type="submit" value="@lang('a.save')" class="btn btn-primary btn-sm" onclick="ajaxedUpdateFieldOrd(`{{ $order->id }}`, `checkout_company`, '#checkout_warehouse', '#checkout_warehouse')">
                    </div>
                    <div class="col-12">
                        <a href="/payment-status-renew/{{ $order->id }}" style="font-size: 13px; margin-top: 20px;"><i class="fas fa-sync-alt"></i> Обновить статус оплаты</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
