<?php

return [
    'brand' => [
        'name' => 'Dream Bazar',
        'name_bn' => 'ড্রিম বাজার',
        'tagline_bn' => 'বিশ্বস্ত অনলাইন শপিং — দ্রুত ডেলিভারি ও সেরা মানের নিশ্চয়তা',
        'tagline_en' => 'Trusted online shopping — fast delivery & guaranteed quality',
        'description_bn' => 'ড্রিম বাজার বাংলাদেশের অন্যতম বিশ্বস্ত অনলাইন শপিং প্ল্যাটফর্ম। ইলেকট্রনিক্স, ফ্যাশন, হোম ও কিচেনসহ দৈনন্দিন প্রয়োজনীয় সব পণ্য পাবেন সেরা দামে এবং সারা দেশে ক্যাশ অন ডেলিভারি সুবিধায়।',
        'description_en' => 'Dream Bazar is a trusted Bangladeshi online shopping destination offering electronics, fashion, home, beauty, and kitchen essentials at great prices with nationwide Cash on Delivery.',
        'phone' => '01700-000000',
        'phone_tel' => '+8801700000000',
        'whatsapp' => '8801700000000',
        'email' => 'support@dreambazar.com.bd',
        'address_bn' => 'হাউস #১২, রোড #৭, ধানমন্ডি, ঢাকা-১২০৫, বাংলাদেশ',
        'address_en' => 'House #12, Road #7, Dhanmondi, Dhaka-1205, Bangladesh',
        'hours_bn' => 'সকাল ৯টা – রাত ১১টা (প্রতিদিন)',
        'hours_en' => '9:00 AM – 11:00 PM (Daily)',
    ],

    'announcement' => [
        'bn' => 'সারা দেশে ক্যাশ অন ডেলিভারি সুবিধা',
        'en' => 'Cash on Delivery available nationwide across Bangladesh',
    ],

    'currency' => [
        'symbol' => '৳',
        'code' => 'BDT',
    ],

    'delivery_zones' => [
        'inside_dhaka' => [
            'key' => 'inside_dhaka',
            'label_bn' => 'ঢাকার ভেতরে',
            'label_en' => 'Inside Dhaka',
            'charge' => 60,
            'eta_bn' => '১–২ কার্যদিবস',
            'eta_en' => '1–2 business days',
        ],
        'around_dhaka' => [
            'key' => 'around_dhaka',
            'label_bn' => 'ঢাকার আশেপাশে (সাভার/গাজীপুর/নারায়ণগঞ্জ)',
            'label_en' => 'Around Dhaka (Savar/Gazipur/Narayanganj)',
            'charge' => 100,
            'eta_bn' => '২–৩ কার্যদিবস',
            'eta_en' => '2–3 business days',
        ],
        'outside_dhaka' => [
            'key' => 'outside_dhaka',
            'label_bn' => 'ঢাকার বাইরে (সারা বাংলাদেশ)',
            'label_en' => 'Outside Dhaka (All Bangladesh)',
            'charge' => 120,
            'eta_bn' => '৩–৫ কার্যদিবস',
            'eta_en' => '3–5 business days',
        ],
    ],

    'hosting' => [
        'upload_disk' => env('DREAMBAZAR_UPLOAD_DISK', 'public'),
        'upload_path' => env('DREAMBAZAR_UPLOAD_PATH', 'products'),
        'enable_hosting_check_route' => env('DREAMBAZAR_HOSTING_CHECK', false),
        'hosting_check_token' => env('DREAMBAZAR_HOSTING_CHECK_TOKEN'),
    ],

    'integrations' => [
        'fb_pixel_id' => env('FB_PIXEL_ID'),
        'fb_capi_token' => env('FB_CAPI_TOKEN'),
        'steadfast_api_key' => env('STEADFAST_API_KEY'),
        'pathao_client_id' => env('PATHAO_CLIENT_ID'),
    ],
];
