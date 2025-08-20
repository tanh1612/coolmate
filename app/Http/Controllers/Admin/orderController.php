<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class orderController extends Controller
{
    public function list_order()
    {
        $orders = DB::table('orders')->get();
        return view('admin.order.list', [
            'title' => 'Danh sách đơn hàng',
            'orders' => $orders
        ]);
    }

    public function detail_order(Request $request)
    {
        $order_detail = json_decode($request->order_detail, true);
        $product_id = array_keys($order_detail);
        $products = DB::table('products')->whereIn('id', $product_id)->get();
        return view('admin.order.detail', [
            'title' => 'Chi tiết đơn hàng',
            'products' => $products,
            'order_detail' => $order_detail
        ]);
    }
}
