<?php

namespace App\Http\Controllers;

use App\Mail\testMail;
use App\Models\order;
use App\Models\product;
use App\Notifications\EmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class FrontendController extends Controller
{
    public function index()
    {
        $products = product::all();
        return view('home', [
            'products' => $products
        ]);
    }

    public function show_Product(Request $request)
    {
        $product = product::find($request->id);
        return view('product', [
            'product' => $product
        ]);
    }

    // cart
    public function add_cart(Request $request)
    {
        $product_id = $request->product_id;
        $product_quantity = $request->product_quantity;
        if (is_null(Session::get('cart'))) {
            Session::put('cart', [
                $product_id => $product_quantity
            ]);
        } else {
            $cart = Session::get('cart');
            if (array_key_exists($product_id, $cart)) {
                $cart[$product_id] += $product_quantity;
            } else {
                $cart[$product_id] = $product_quantity;
            }
            Session::put('cart', $cart);
        }
        return redirect('/cart');
    }

    public function show_cart()
    { {
            $cart = Session::get('cart');
            $product_id = array_keys($cart);
            $products = product::whereIn('id', $product_id)->get();
            return view('cart', [
                'products' => $products
            ]);
        }
    }

    public function delete_cart(Request $request)
    {
        $product_id = $request->id;
        $cart = Session::get('cart');
        if (array_key_exists($product_id, $cart)) {
            unset($cart[$product_id]);
            Session::put('cart', $cart);
        }
        return redirect('/cart');
    }

    public function update_cart(Request $request)
    {
        $cart = $request->product_id;
        Session::put('cart', $cart);
        return redirect('/cart');
    }

    public function send_cart(Request $request)
    {
        $order = new order();
        $order->name = $request->input('name');
        $order->phone = $request->input('phone');
        $order->email = $request->input('email');
        $order->city = $request->input('city');
        $order->district = $request->input('district');
        $order->ward = $request->input('ward');
        $order->address = $request->input('address');
        $order->note = $request->input('note');
        $order->order_detail = json_encode($request->input('product_id'));
        $order->token = Str::random(12);
        $order->save();
        Session::flush('cart');

        $mail = Mail::to($request->input('email'))->send(new testMail($request->input('name')));
        Notification::send($order, new EmailNotification($order));
        return redirect('/order/success');
    }

    public function show_login()
    {
        return view('login');
    }

    public function check_login(Request $request)
    {
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            return redirect('/admin');
        } else {
            return redirect('/login');
        }
    }
}
