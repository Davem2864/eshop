<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User; // <-- import correct
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductReview extends Model
{
    protected $fillable = ['user_id', 'product_id', 'rate', 'review', 'status'];

    /**
     * L'utilisateur qui a posté l'avis
     */
    public function user_info(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public static function getAllReview()
    {
        return ProductReview::with('user_info')->paginate(10);
    }

    public static function getAllUserReview()
    {
        return ProductReview::where('user_id', auth()->id())->with('user_info')->paginate(10);
    }

    /**
     * Le produit lié à l'avis
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
