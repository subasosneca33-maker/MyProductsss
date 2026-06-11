<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class ProductController extends Controller
{
    public function index()
    {
        $products = DB::table("products")->get();
        return view('products', compact('products'));
    }

    public function destroy($id)
    {
        $product = DB::table("products")->where('id', $id)->first();
        DB::table("products")->delete($id);
        return response()->json(['success' => "Product \"" . $product->name . "\" deleted successfully.", 'tr' => 'tr_' . $id]);
    }

    public function deleteAll(Request $request)
    {
        $ids = explode(",", $request->ids);
        $names = DB::table("products")->whereIn('id', $ids)->pluck('name')->toArray();
        DB::table("products")->whereIn('id', $ids)->delete();
        $nameList = implode(", ", $names);
        return response()->json(['success' => "Products \"" . $nameList . "\" deleted successfully."]);
    }
}
