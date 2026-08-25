<?php

return [

    'required' => 'The :attribute field is required.',
    'email'    => 'The :attribute must be a valid email address.',
    'unique'   => 'The :attribute has already been taken.',
    'max'      => [
        'string' => 'The :attribute may not be greater than :max characters.',
    ],
    'min'      => [
        'string' => 'The :attribute must be at least :min characters.',
        'numeric' => 'The :attribute must be at least :min.',
    ],
    'string'   => 'The :attribute must be a string.',
    'numeric'  => 'The :attribute must be a number.',
    'enum'     => 'The selected :attribute is invalid.',

    'password' => [
        'min'        => 'The :attribute must be at least :min characters.',
        'mixed'      => 'The :attribute must contain at least one uppercase and one lowercase letter.',
        'letters'    => 'The :attribute must contain at least one letter.',
        'numbers'    => 'The :attribute must contain at least one number.',
        'symbols'    => 'The :attribute must contain at least one symbol.',
        'uncompromised' => 'The given :attribute has appeared in a data leak. Please choose a different one.',
    ],

    'strong' => 'The :attribute must be at least 8 characters long and contain at least one uppercase letter and one number.',

    'custom' => [
        'password' => [
            'strong' => 'The password must be stronger (at least 8 characters, one uppercase letter, and one number).',
        ],

        'service_item_id' => [
            'required' => 'The service field is required.',
            'exists'   => 'The selected service does not exist.',
        ],
        'price' => [
            'numeric' => 'The price must be a number.',
            'min'     => 'The price must be at least 0.',
        ],
        'period' => [
            'enum' => 'The selected period is invalid.',
        ],
    ],

    'attributes' => [
        'name'     => 'Name',
        'email'    => 'Email',
        'phone'    => 'Phone Number',
        'login'    => 'Email or Phone Number',
        'password' => 'Password',
        'message'  => 'Message',

        'service_item_id' => 'Service',
        'price'           => 'Price',
        'period'          => 'Period',
        'status'          => 'Status',
    ],

];
