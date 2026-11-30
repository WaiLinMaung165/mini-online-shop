<?php

namespace App\Http\Requests\Admin\Messages;

class CategoryValidationMessages
{
    public static function get(): array
    {
        return [
            'name.required'      => __('messages.validation.category.name_required'),
            'name.string'        => __('messages.validation.category.name_string'),
            'name.max'           => __('messages.validation.category.name_max'),
            'name.unique'        => __('messages.validation.category.name_unique'),
            'description.string' => __('messages.validation.category.description_string'),
        ];
    }
}
