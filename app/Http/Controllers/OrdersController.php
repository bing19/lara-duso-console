<?php

namespace App\Http\Controllers;

use App\Product;
use App\Order;
use App\Visits;
use App\Language;
use App\Domain;

use Illuminate\Http\Request;

class OrdersController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth', 'breadcrumbs', 'settings']);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $title = __('a.orders');
        // $visitors = Visits::countVisits();
        // $visits = Visits::count();
        // $orders = Order::count();
        // $products = Product::count();
        $orders = Order::getAllDeals();
        $sources = '';
        $domains = Domain::getDomains();
        foreach ($domains as $key => $value) {
            $sources = $sources . '"' . $value->name . '",';
        }

        return view('orders.index', [
            'title' => $title,
            // 'visitors' => $visitors,
            // 'visits' => $visits,
            'orders' => $orders,
            // 'products' => $products,
            'domains' => $sources,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        $mainlang = Language::getMainLang();
        $message = __('a.order') . ' «#' . $id . '» ' . mb_convert_case(__('a.hedeleted'), MB_CASE_LOWER,'UTF-8');
        return redirect()->back()->with(['message' => $message, 'type' => 'alert-success']);
    }

    public function ajaxedUpdate($id, $field, $value)
    {
        Order::where('id', $id)->update([$field => $value]);
        return response()->json('success');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id, $source = '')
    {
        $title = __('a.orders');
        $domains = Domain::getDomains();
        $sourceColor = Domain::getDomainColors();
        $languages = Language::getLanguages();
        $order = Order::where('id', $id)->first();

        return view('orders.edit',[
            'order' => $order,
            'domains' => $domains,
            'sourceColor' => $sourceColor,
            'languages' => $languages,
            'title' => $title
        ]);
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $message = __('a.order') . ' «№' . $id . '» ' . mb_convert_case(__('a.heupdated'), MB_CASE_LOWER,'UTF-8');
        return redirect('/orders/list')->with(['message' => $message, 'type' => 'alert-success']);
    }

    public static function getCityWarehouses($city)
    {
        $key = '3bf3d0ae888ac6d3e12a0d41bceb0a86';
        $np = new NovaPoshtaApi2($key);
        $c = $np->getCity($city, '');
        
        if ($c['success'] !== false) {
            $result = $np->getWarehouses($c['data'][0]['Ref']);
        }else{
            $result = [];
        }

        return $result;
    }

    public static function getCityWarehouse($house)
    {
        $key = '3bf3d0ae888ac6d3e12a0d41bceb0a86';
        $np = new NovaPoshtaApi2($key);
        $city = $np->getCity($house, '');
        
        if ($city['success'] !== false) {
            $result = $np->getWarehouses($city['data'][0]['Ref']);
            dd($result);
        }else{
            $result = [];
        }

        return $result;
    }

    public static function paymentStatusRenew(Request $request, $id = 0){
        if ($id !== 0) {
            // $public_key = 'i15733082170';
            // $private_key = 'cQPCCOS34kRkfb7vv7EkmZzwnY64NyolV2OcPHgw';

            // $liqpay = new LiqPay($public_key, $private_key);
            // $status = $liqpay->api("request", array(
            //     'action'        => 'status',
            //     'version'       => '3',
            //     'order_id'      => $id
            // ));

            // if ($status->result == 'success') {
            //     DB::table('deals')->where('id', $id)->update([
            //         'is_purchased' => true,
            //         'status' => 3
            //     ]);
            // }elseif($status->result == 'wait_accept'){
            //     DB::table('deals')->where('id', $id)->update([
            //         'status' => 6
            //     ]);
            // }
        }

        return redirect()->back();
    }
}
