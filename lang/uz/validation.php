<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Tekshiruv (Validation) uchun til satrlari
    |--------------------------------------------------------------------------
    |
    | Quyidagi satrlar validator klassi tomonidan ishlatiladigan sukutdagi
    | xabarlarni o‘z ichiga oladi. Ba’zi qoidalar bir nechta versiyalarga ega,
    | masalan, "size" qoidasi. Siz ularni xohlaganingizcha o‘zgartirishingiz mumkin.
    |
    */

    'accepted' => ':attribute maydoni qabul qilinishi kerak.',
    'accepted_if' => ':other :value bo‘lganda :attribute maydoni qabul qilinishi kerak.',
    'active_url' => ':attribute maydoni to‘g‘ri URL bo‘lishi kerak.',
    'after' => ':attribute maydoni :date sanasidan keyingi sana bo‘lishi kerak.',
    'after_or_equal' => ':attribute maydoni :date sanasidan keyin yoki teng bo‘lishi kerak.',
    'alpha' => ':attribute maydoni faqat harflardan iborat bo‘lishi kerak.',
    'alpha_dash' => ':attribute maydoni faqat harflar, raqamlar, chiziqcha va pastki chiziqlardan iborat bo‘lishi kerak.',
    'alpha_num' => ':attribute maydoni faqat harflar va raqamlardan iborat bo‘lishi kerak.',
    'array' => ':attribute maydoni massiv bo‘lishi kerak.',
    'ascii' => ':attribute maydoni faqat bitta baytli belgilar va ramzlardan iborat bo‘lishi kerak.',
    'before' => ':attribute maydoni :date sanasidan oldingi sana bo‘lishi kerak.',
    'before_or_equal' => ':attribute maydoni :date sanasidan oldin yoki teng bo‘lishi kerak.',
    'between' => [
        'array' => ':attribute maydoni :min va :max element orasida bo‘lishi kerak.',
        'file' => ':attribute fayl hajmi :min va :max kilobayt orasida bo‘lishi kerak.',
        'numeric' => ':attribute qiymati :min va :max orasida bo‘lishi kerak.',
        'string' => ':attribute matni :min va :max ta belgi orasida bo‘lishi kerak.',
    ],
    'boolean' => ':attribute maydoni faqat true yoki false bo‘lishi kerak.',
    'confirmed' => ':attribute tasdiqlanishi mos emas.',
    'current_password' => 'Parol noto‘g‘ri.',
    'date' => ':attribute to‘g‘ri sana bo‘lishi kerak.',
    'date_equals' => ':attribute :date sanasiga teng bo‘lishi kerak.',
    'date_format' => ':attribute formati :format shaklida bo‘lishi kerak.',
    'declined' => ':attribute rad etilishi kerak.',
    'different' => ':attribute va :other bir-biridan farq qilishi kerak.',
    'digits' => ':attribute maydoni :digits xonali bo‘lishi kerak.',
    'digits_between' => ':attribute :min va :max xonalar orasida bo‘lishi kerak.',
    'dimensions' => ':attribute noto‘g‘ri o‘lchamdagi rasm.',
    'distinct' => ':attribute maydoni takroriy qiymatga ega.',
    'email' => ':attribute haqiqiy email manzil bo‘lishi kerak.',
    'ends_with' => ':attribute quyidagilardan biri bilan tugashi kerak: :values.',
    'exists' => 'Tanlangan :attribute noto‘g‘ri.',
    'file' => ':attribute fayl bo‘lishi kerak.',
    'filled' => ':attribute qiymatga ega bo‘lishi kerak.',
    'gt' => [
        'array' => ':attribute :value tadan ortiq elementga ega bo‘lishi kerak.',
        'file' => ':attribute :value kilobaytdan katta bo‘lishi kerak.',
        'numeric' => ':attribute :value dan katta bo‘lishi kerak.',
        'string' => ':attribute :value belgidan ko‘p bo‘lishi kerak.',
    ],
    'gte' => [
        'array' => ':attribute kamida :value ta elementga ega bo‘lishi kerak.',
        'file' => ':attribute kamida :value kilobayt bo‘lishi kerak.',
        'numeric' => ':attribute kamida :value bo‘lishi kerak.',
        'string' => ':attribute kamida :value belgidan iborat bo‘lishi kerak.',
    ],
    'image' => ':attribute rasm fayl bo‘lishi kerak.',
    'in' => 'Tanlangan :attribute noto‘g‘ri.',
    'in_array' => ':attribute maydoni :other da mavjud emas.',
    'integer' => ':attribute butun son bo‘lishi kerak.',
    'ip' => ':attribute haqiqiy IP manzil bo‘lishi kerak.',
    'ipv4' => ':attribute haqiqiy IPv4 manzil bo‘lishi kerak.',
    'ipv6' => ':attribute haqiqiy IPv6 manzil bo‘lishi kerak.',
    'json' => ':attribute to‘g‘ri JSON satr bo‘lishi kerak.',
    'lowercase' => ':attribute faqat kichik harflarda bo‘lishi kerak.',
    'lt' => [
        'array' => ':attribute :value tadan kam elementga ega bo‘lishi kerak.',
        'file' => ':attribute :value kilobaytdan kichik bo‘lishi kerak.',
        'numeric' => ':attribute :value dan kichik bo‘lishi kerak.',
        'string' => ':attribute :value belgidan kam bo‘lishi kerak.',
    ],
    'lte' => [
        'array' => ':attribute :value tadan ortiq elementga ega bo‘lmasligi kerak.',
        'file' => ':attribute :value kilobaytdan oshmasligi kerak.',
        'numeric' => ':attribute :value dan oshmasligi kerak.',
        'string' => ':attribute :value belgidan oshmasligi kerak.',
    ],
    'mac_address' => ':attribute haqiqiy MAC manzil bo‘lishi kerak.',
    'max' => [
        'array' => ':attribute :max elementdan oshmasligi kerak.',
        'file' => ':attribute :max kilobaytdan oshmasligi kerak.',
        'numeric' => ':attribute :max dan oshmasligi kerak.',
        'string' => ':attribute :max belgidan oshmasligi kerak.',
    ],
    'min' => [
        'array' => ':attribute kamida :min elementdan iborat bo‘lishi kerak.',
        'file' => ':attribute kamida :min kilobayt bo‘lishi kerak.',
        'numeric' => ':attribute kamida :min bo‘lishi kerak.',
        'string' => ':attribute kamida :min belgidan iborat bo‘lishi kerak.',
    ],
    'not_in' => 'Tanlangan :attribute noto‘g‘ri.',
    'not_regex' => ':attribute formati noto‘g‘ri.',
    'numeric' => ':attribute raqam bo‘lishi kerak.',
    'present' => ':attribute maydoni mavjud bo‘lishi kerak.',
    'prohibited' => ':attribute maydonidan foydalanish taqiqlangan.',
    'regex' => ':attribute formati noto‘g‘ri.',
    'required' => ':attribute maydoni to‘ldirilishi shart.',
    'required_if' => ':other :value bo‘lganda :attribute maydoni talab qilinadi.',
    'required_unless' => ':other :values ichida bo‘lmasa, :attribute talab qilinadi.',
    'required_with' => ':values mavjud bo‘lganda :attribute talab qilinadi.',
    'required_without' => ':values mavjud bo‘lmaganda :attribute talab qilinadi.',
    'same' => ':attribute va :other bir xil bo‘lishi kerak.',
    'size' => [
        'array' => ':attribute :size elementdan iborat bo‘lishi kerak.',
        'file' => ':attribute hajmi :size kilobayt bo‘lishi kerak.',
        'numeric' => ':attribute qiymati :size bo‘lishi kerak.',
        'string' => ':attribute :size belgidan iborat bo‘lishi kerak.',
    ],
    'string' => ':attribute satr (matn) bo‘lishi kerak.',
    'timezone' => ':attribute haqiqiy vaqt mintaqasi bo‘lishi kerak.',
    'unique' => ':attribute allaqachon mavjud.',
    'uploaded' => ':attribute yuklanmadi.',
    'uppercase' => ':attribute faqat katta harflarda bo‘lishi kerak.',
    'url' => ':attribute to‘g‘ri URL bo‘lishi kerak.',
    'uuid' => ':attribute haqiqiy UUID bo‘lishi kerak.',

    /*
    |--------------------------------------------------------------------------
    | Maxsus xabarlar (Custom Validation)
    |--------------------------------------------------------------------------
    |
    | Bu yerda siz maxsus qoidalar uchun xabarlarni aniqlashingiz mumkin.
    | Masalan: 'email.required' => 'Email kiritish majburiy.'
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'maxsus-xabar',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Maydon nomlarini yaxshiroq ko‘rsatish
    |--------------------------------------------------------------------------
    |
    | Quyidagi satrlar "email" o‘rniga "Elektron pochta manzili" kabi
    | foydalanuvchiga tushunarli ko‘rinishni ta’minlaydi.
    |
    */

    'attributes' => [
        'email' => 'elektron pochta manzili',
        'password' => 'parol',
        'name' => 'ism',
        'username' => 'foydalanuvchi nomi',
        'title' => 'sarlavha',
        'body' => 'matn',
    ],

];
