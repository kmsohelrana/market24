<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Intervention\Image\Facades\Image;

class ProductImage extends Model
{

    protected $fillable = [
        'product_id',
        'image',

    ];



    public static function image($productId,$images){



        foreach($images as $image)

        {
                    $productImage=new ProductImage();
                    $uniqueFileName = uniqid() . time() . '.' . $image->getClientOriginalExtension();
                    $directory= 'uploads/images/';
                    $imgUrl=$directory.$uniqueFileName;

                    //        $request->move('uploads/images/' , $uniqueFileName);
                    Image::make($image)->resize(200, 200)->save($imgUrl);
                    $productImage->product_id=$productId;
                    $productImage->image = $imgUrl;
                    $productImage->save();
                }


    }
}
