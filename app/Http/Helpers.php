<?php

use App\Models\Message;
use App\Models\Category;
use App\Models\PostTag;
use App\Models\PostCategory;
use App\Models\Order;
use App\Models\Wishlist;
use App\Models\Shipping;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Helper
{
    public static function messageList()
    {
        return Message::whereNull('read_at')->orderBy('created_at', 'desc')->get();
    }

    public static function getAllCategory()
    {
        $category = new Category();
        return $category->getAllParentWithChild();
    }

    public static function productCategoryList($option = 'all')
    {
        if ($option == 'all') {
            return Category::orderBy('id', 'DESC')->get();
        }

        $model = new Category();
        if (method_exists($model, 'products')) {
            return Category::has('products')->orderBy('id', 'DESC')->get();
        }

        return Category::orderBy('id', 'DESC')->get();
    }

    public static function postTagList($option = 'all')
    {
        if ($option == 'all') {
            return PostTag::orderBy('id', 'desc')->get();
        }

        $model = new PostTag();
        if (method_exists($model, 'posts')) {
            return PostTag::has('posts')->orderBy('id', 'desc')->get();
        }

        return PostTag::orderBy('id', 'desc')->get();
    }

    public static function postCategoryList($option = "all")
    {
        if ($option == 'all') {
            return PostCategory::orderBy('id', 'DESC')->get();
        }

        $model = new PostCategory();
        if (method_exists($model, 'posts')) {
            return PostCategory::has('posts')->orderBy('id', 'DESC')->get();
        }

        return PostCategory::orderBy('id', 'DESC')->get();
    }

    // Cart Count
    public static function cartCount($user_id = '')
    {
        if (Auth::check()) {
            if ($user_id == "") $user_id = auth()->user()->id;
            return Cart::where('user_id', $user_id)->whereNull('order_id')->sum('quantity');
        }
        return 0;
    }

    public static function getAllProductFromCart($user_id = '')
    {
        if (Auth::check()) {
            if ($user_id == "") $user_id = auth()->user()->id;
            return Cart::with('product')->where('user_id', $user_id)->whereNull('order_id')->get();
        }
        return collect();
    }

    public static function totalCartPrice($user_id = '')
    {
        if (Auth::check()) {
            if ($user_id == "") $user_id = auth()->user()->id;
            return Cart::where('user_id', $user_id)->whereNull('order_id')->sum('amount');
        }
        return 0;
    }

    // Wishlist
    public static function wishlistCount($user_id = '')
    {
        if (Auth::check()) {
            if ($user_id == "") $user_id = auth()->user()->id;
            return Wishlist::where('user_id', $user_id)->whereNull('cart_id')->sum('quantity');
        }
        return 0;
    }

    public static function getAllProductFromWishlist($user_id = '')
    {
        if (Auth::check()) {
            if ($user_id == "") $user_id = auth()->user()->id;
            return Wishlist::with('product')->where('user_id', $user_id)->whereNull('cart_id')->get();
        }
        return collect();
    }

    public static function totalWishlistPrice($user_id = '')
    {
        if (Auth::check()) {
            if ($user_id == "") $user_id = auth()->user()->id;
            return Wishlist::where('user_id', $user_id)->whereNull('cart_id')->sum('amount');
        }
        return 0;
    }

    public static function shipping()
    {
        return Shipping::orderBy('id', 'DESC')->get();
    }

    public static function getHeaderCategory()
{
    $category = new Category();
    $menu = $category->getAllParentWithChild();

    if (!$menu || $menu->count() == 0) {
        return '';
    }

    $html = '<li>
                <a href="javascript:void(0);">Category<i class="ti-angle-down"></i></a>
                <ul class="dropdown border-0 shadow">';

    foreach ($menu as $cat_info) {

        if ($cat_info->child_cat->count() > 0) {

            $html .= '<li>
                        <a href="'.route('product-cat',$cat_info->slug).'">'.$cat_info->title.'</a>
                        <ul class="dropdown sub-dropdown border-0 shadow">';

            foreach ($cat_info->child_cat as $sub_menu) {
                $html .= '<li>
                            <a href="'.route('product-sub-cat',[$cat_info->slug,$sub_menu->slug]).'">
                                '.$sub_menu->title.'
                            </a>
                          </li>';
            }

            $html .= '</ul></li>';

        } else {

            $html .= '<li>
                        <a href="'.route('product-cat',$cat_info->slug).'">'.$cat_info->title.'</a>
                      </li>';
        }
    }

    $html .= '</ul></li>';

    return $html;
}

}

if (!function_exists('generateUniqueSlug')) {

    function generateUniqueSlug($title, $modelClass)
    {
        $slug = Str::slug($title);
        $count = $modelClass::where('slug', $slug)->count();

        if ($count > 0) {
            $slug = $slug . '-' . date('ymdis') . '-' . rand(0, 999);
        }

        return $slug;
    }
}
