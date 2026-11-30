<?php

namespace App\Http\Requests\Admin\Messages;

class ProductValidationMessages
{
    public static function get(): array
    {
        return [
            'category_id.required'    => __('messages.validation.product.category_id_required'),
            'category_id.integer'     => __('messages.validation.product.category_id_integer'),
            'category_id.exists'      => __('messages.validation.product.category_id_exists'),

            'name.required'           => __('messages.validation.product.name_required'),
            'name.string'             => __('messages.validation.product.name_string'),
            'name.max'                => __('messages.validation.product.name_max'),
            'name.unique'             => __('messages.validation.product.name_unique'),

            'gender.required'         => __('messages.validation.product.gender_required'),
            'gender.in'               => __('messages.validation.product.gender_in'),

            'price.required'          => __('messages.validation.product.price_required'),
            'price.numeric'           => __('messages.validation.product.price_numeric'),
            'price.min'               => __('messages.validation.product.price_min'),

            'stock_quantity.required' => __('messages.validation.product.stock_quantity_required'),
            'stock_quantity.integer'  => __('messages.validation.product.stock_quantity_integer'),
            'stock_quantity.min'      => __('messages.validation.product.stock_quantity_min'),

            'image.required'          => __('messages.validation.product.image_required'),
            'image.image'             => __('messages.validation.product.image_image'),
            'image.mimes'             => __('messages.validation.product.image_mimes'),
            'image.max'               => __('messages.validation.product.image_max'),

            'description.string'      => __('messages.validation.product.description_string'),
        ];
    }
}
