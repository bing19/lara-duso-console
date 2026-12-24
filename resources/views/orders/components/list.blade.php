<div class="block">
    <div class="block-content" style="overflow-x: scroll;">
        <table class="table table-hover table-vcenter">
            <thead class="thead-dark">
                <tr>
                    <th>#{{$title}}</th>
                    <th>@lang('a.user')</th>
                    <th>@lang('a.contacts')</th>
                    <th>@lang('a.products')</th>
                    <!-- <th>Скидка</th> -->
                    <th>@lang('a.total')</th>
                    <th>Статус</th>
                    <th class="text-center" style="width: 100px;">@lang('a.actions')</th>
                </tr>
            </thead>
            <tbody>
                @if($orders->isEmpty())
                <tr>
                    <td colspan="8" class="text-center">@lang('a.no_results')</td>
                </tr>
                @else
                @foreach($orders as $order)
                <tr>
                    <td class="font-w600 font-size-sm">
                        <div><small>{{ \Carbon\Carbon::parse($order->created_at)->diffForHumans() }}</small></div>
                        <a href="/orders/edit/{{ $order->id }}">#{{ $order->id }}</a>
                    </td>
                    <td class="font-w600 font-size-sm">
                        <div><small>Email: {{ $order->checkout_email }}</small></div>
                        <div>
                            <span>{{ $order->checkout_lastn }} {{ $order->checkout_firstn }}</span>
                            <span data-toggle="tooltip" data-original-title="@lang('a.client_lang')" data-placement="right" class="pr-2">
                                <span class="badge badge-danger">
                                    {{ $order->client_lang }}
                                </span>
                            </span>
                        </div>
                    </td>
                    <td class="font-w600 font-size-sm">
                    	<div>{{ $order->checkout_city }}, {{ $order->checkout_street_address }}</div>
                        <small><a href="tel:{{ $order->checkout_phone }}">{{ $order->checkout_phone }}</a></small>
                    </td>
                    <td class="font-w600 font-size-sm" style="min-width: 300px;">
                    	@foreach(json_decode($order->prods_json) as $prod)
                    		<div style="height: 40px;" class="mb-2">
	                    		<img src="{{$prod->pic}}" height="40" style="float: left;">
	                    		<div class="pl-2" style="float: left;width: calc(100% - 40px)">
	                    			{{$prod->title}}
	                    			<div style="font-size: 75%">{{$prod->quantity}} x <strong class="text-danger">{{number_format($prod->price, 2, ',', ' ')}} {{ strtoupper($order->payment_currency) }}</strong> - {{ $prod->brand }}</div>
	                    		</div>
                    		</div>
                    	@endforeach
                    </td>
                   <!--  <td class="font-w600 font-size-sm">
                    	{{$order->discount}} {{ strtoupper($order->payment_currency) }}
                    </td> -->
                    <td class="font-w600 font-size-sm">
                    	{{number_format($order->full_price - $order->discount, 2, ',', ' ')}} {{ strtoupper($order->payment_currency) }}
                        <div>
                            <span class="pr-3" data-toggle="tooltip" data-original-title="Выбранный метод оплаты" data-placement="right">
                                <small class="badge badge-info">{{ $order->payment }}</small>
                            </span>
                        </div>
                    </td>
                    <td class="font-w600 font-size-sm" style="max-width: 100px;">
                    	<select class="form-control form-control-sm" onchange="ajaxedUpdateFieldOrd(`{{ $order->id }}`, `status`, this, this)">
                    		<option value="1" {{ ($order->status == 1 ? 'selected' : '') }}>Новый</option>
                            <option value="2" {{ ($order->status == 2 ? 'selected' : '') }}>Отменен</option>
                            <option value="5" {{ ($order->status == 5 ? 'selected' : '') }}>Приостановлен</option>
                    		<option value="3" {{ ($order->status == 3 ? 'selected' : '') }}>Оплачен</option>
                    		<option value="4" {{ ($order->status == 4 ? 'selected' : '') }}>Выполнен</option>
                    	</select>
                    </td>
                    <td class="text-center">
                        <div class="btn-group">
                            <a href="/orders/edit/{{ $order->id }}" class="btn btn-sm btn-light js-tooltip-enabled" data-toggle="tooltip" data-original-title="@lang('a.edit')">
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
                                data-content="<small>@lang('a.youcantrestore')</small><br><a class='btn btn-sm btn-warning mt-2' href='/orders/delete/{{ $order->id }}'>@lang('a.delete')</a>">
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
