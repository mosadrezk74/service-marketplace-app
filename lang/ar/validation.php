<?php

return [

    'required' => 'حقل :attribute مطلوب.',
    'email'    => 'يجب أن يكون :attribute بريدًا إلكترونيًا صحيحًا.',
    'unique'   => 'تم استخدام :attribute من قبل.',
    'max'      => [
        'string' => 'يجب ألا يزيد :attribute عن :max أحرف.',
    ],
    'min'      => [
        'string' => 'يجب ألا يقل :attribute عن :min أحرف.',
    ],
    'string'   => 'يجب أن يكون :attribute نص.',
    'numeric'  => 'يجب أن يكون :attribute رقم.',
    'enum'     => 'القيمة المحددة في :attribute غير صحيحة.',

    'password' => [
        'min'        => 'يجب ألا تقل :attribute عن :min أحرف.',
        'mixed'      => 'يجب أن تحتوي :attribute على حرف كبير وحرف صغير على الأقل.',
        'letters'    => 'يجب أن تحتوي :attribute على حرف واحد على الأقل.',
        'numbers'    => 'يجب أن تحتوي :attribute على رقم واحد على الأقل.',
        'symbols'    => 'يجب أن تحتوي :attribute على رمز واحد على الأقل.',
        'uncompromised' => ':attribute ظهر في تسريب بيانات. الرجاء اختيار كلمة مرور مختلفة.',
    ],

    'strong' => 'يجب أن تتكون :attribute من 8 أحرف على الأقل وتحتوي على حرف كبير ورقم.',

    'custom' => [
        'password' => [
            'strong' => 'كلمة المرور يجب أن تكون أقوى (٨ أحرف على الأقل، حرف كبير، ورقم).',
        ],

        'service_item_id' => [
            'required' => 'حقل الخدمة مطلوب.',
            'exists'   => 'الخدمة المختارة غير موجودة.',
        ],
        'price' => [
            'numeric' => 'يجب أن يكون السعر رقمًا.',
            'min'     => 'يجب ألا يقل السعر عن 0.',
        ],
        'period' => [
            'enum' => 'قيمة الفترة غير صحيحة.',
        ],
    ],

    'attributes' => [
        'name'     => 'الاسم',
        'email'    => 'البريد الإلكتروني',
        'phone'    => 'رقم الهاتف',
        'login'    => 'البريد الإلكتروني أو رقم الهاتف',
        'password' => 'كلمة المرور',
        'message'  => 'الرسالة',

        'service_item_id' => 'الخدمة',
        'price'           => 'السعر',
        'period'          => 'الفترة',
        'status'          => 'الحالة',
    ],

];
