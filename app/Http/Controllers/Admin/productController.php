<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class productController extends Controller
{
    public function add_product(Request $request)
    {
        return view('admin.product.add', [
            'title' => 'Thêm sản phẩm',
        ]);
    }

    public function list_product()
    {
        $products = DB::table('products')->get();
        return view('admin.product.list', [
            'title' => 'Danh sách sản phẩm',
            'products' => $products
        ]);
    }

    public function insert_product(Request $request)
    {
        $product = new product();
        $product->name = $request->input('name');
        $product->material = $request->input('material');
        $product->price_normal = $request->input('price_normal');
        $product->price_sale = $request->input('price_sale');
        $product->description = $request->input('description');
        $product->content = $request->input('content');
        $product->image = $request->input('image');
        $product->images = implode('*', $request->input('images'));
        $product->save();

        return redirect()->back();
    }

    public function delete_product(Request $request)
    {
        product::find($request->product_id)->delete();
    }

    public function edit_product($id)
    {
        $product = product::find($id);
        return view('admin.product.edit', [
            'title' => 'Sửa sản phẩm',
            'product' => $product
        ]);
    }

    public function update_product(Request $request)
    {
        $product = product::find($request->id);
        $product->name = $request->input('name');
        $product->material = $request->input('material');
        $product->price_normal = $request->input('price_normal');
        $product->price_sale = $request->input('price_sale');
        $product->description = $request->input('description');
        $product->content = $request->input('content');
        $product->image = $request->input('image');
        $product->images = implode('*', $request->input('images'));
        $product->save();

        return redirect('/admin/product/list');
    }
}
