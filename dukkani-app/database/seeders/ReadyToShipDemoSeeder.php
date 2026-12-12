<?php

namespace Database\Seeders;

use App\Enums\StoreType;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\StoreHour;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * A ready-to-ship fashion store used to demo the non-food storefront theme,
 * instant checkout, and stock tracking next to the made-to-order bakery.
 */
class ReadyToShipDemoSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::updateOrCreate(
            ['email' => 'leila@dukkani.jo'],
            ['name' => 'ليلى النعيمي', 'password' => 'demo1234']
        );

        $owner->forceFill(['email_verified_at' => now()])->save();

        $store = Store::updateOrCreate(
            ['slug' => 'leila-style'],
            [
                'owner_id' => $owner->id,
                'name' => 'ليلى ستايل',
                'store_type' => StoreType::Fashion->value,
                'order_mode' => StoreType::Fashion->defaultOrderMode()->value,
                'tagline' => 'قطع مختارة بعناية، جاهزة للشحن إلى بابك.',
                'description' => "ليلى ستايل بدأت من غرفة صغيرة في عبدون، بشغف بالقطع الهادئة اللي تلبسها أكثر من مرة. نختار كل قطعة بعناية من خامات مريحة وألوان تناسب يومك ومناسباتك.\n\nكل القطع المعروضة موجودة فعلياً في المخزون، ونجهّزها ونشحنها بعد تأكيد طلبك مباشرة. وإذا احتجت مقاساً أو تنسيقاً معيناً، فريقنا جاهز يساعدك على واتساب.",
                'cover_path' => 'images/leila-style/store-cover.svg',
                'phone' => '079 000 0001',
                'whatsapp' => '9627900000001',
                'instagram' => 'leilastyle.jo',
                'city' => 'عمّان',
                'address' => 'شارع الأمير محمد ٨، عبدون',
                'currency' => 'JOD',
                'delivery_fee_fils' => 2500,
                'pickup_enabled' => true,
                'delivery_enabled' => true,
                'lead_time_hours' => 24,
                'timezone' => 'Asia/Amman',
                'status' => 'active',
                'plan' => 'pro',
                'onboarding_completed_at' => now(),
            ]
        );

        $hours = [
            0 => ['10:00', '21:00', false],
            1 => ['10:00', '21:00', false],
            2 => ['10:00', '21:00', false],
            3 => ['10:00', '21:00', false],
            4 => ['10:00', '21:00', false],
            5 => [null, null, true],
            6 => ['11:00', '22:00', false],
        ];

        foreach ($hours as $day => [$open, $close, $closed]) {
            StoreHour::updateOrCreate(
                ['store_id' => $store->id, 'day_of_week' => $day],
                ['open_time' => $open, 'close_time' => $close, 'is_closed' => $closed]
            );
        }

        $categories = collect([
            ['name' => 'عبايات وأزياء', 'sort_order' => 1],
            ['name' => 'حقائب وإكسسوارات', 'sort_order' => 2],
            ['name' => 'عطور وهدايا', 'sort_order' => 3],
        ])->map(fn ($data) => Category::updateOrCreate(
            ['store_id' => $store->id, 'name' => $data['name']],
            $data + ['is_active' => true]
        ));

        $productData = [
            [
                'name' => 'عباية كتان سوداء',
                'slug' => 'black-linen-abaya',
                'category' => 0,
                'price' => 42000,
                'stock' => 8,
                'featured' => true,
                'image' => 'images/leila-style/abaya-black.svg',
                'description' => 'عباية كتان خفيفة بقصة واسعة ومريحة، بتفاصيل ذهبية بسيطة عند الأكمام. مناسبة للدوام والمناسبات، وتُغسل بسهولة.',
                'options' => [
                    ['المقاس', true, [['S', 0], ['M', 0], ['L', 0]]],
                    ['التطريز', false, [['بدون', 0], ['تطريز ذهبي', 2500]]],
                ],
            ],
            [
                'name' => 'عباية زيتونية مطرزة',
                'slug' => 'olive-embroidered-abaya',
                'category' => 0,
                'price' => 48500,
                'stock' => 3,
                'featured' => true,
                'image' => 'images/leila-style/abaya-olive.svg',
                'description' => 'لون زيتوني هادئ مع تطريز خفيف على الأكمام، وقماش يتنفس مناسب للطقس الدافئ. كمية محدودة من هذه الدرجة.',
                'options' => [
                    ['المقاس', true, [['S', 0], ['M', 0], ['L', 0]]],
                ],
            ],
            [
                'name' => 'حقيبة جلد صغيرة',
                'slug' => 'mini-leather-bag',
                'category' => 1,
                'price' => 36000,
                'stock' => 12,
                'featured' => true,
                'image' => 'images/leila-style/leather-bag.svg',
                'description' => 'حقيبة يد بجلد ناعم وحجم عملي، مع حزام كتف قابل للفك وإغلاق ذهبي. تتسع للجوال والمحفظة والأساسيات.',
                'options' => [
                    ['اللون', true, [['عسلي', 0], ['أسود', 0], ['وردي', 1000]]],
                ],
            ],
            [
                'name' => 'شال حرير مطبوع',
                'slug' => 'printed-silk-scarf',
                'category' => 1,
                'price' => 14500,
                'stock' => 20,
                'featured' => false,
                'image' => 'images/leila-style/silk-scarf.svg',
                'description' => 'شال حرير خفيف بطبعة وردية هادئة، يضيف لمسة أنيقة للعباية أو الإطلالة اليومية. يأتي بتغليف ورقي بسيط.',
                'options' => [
                    ['اللون', false, [['وردي', 0], ['كريمي', 0]]],
                ],
            ],
            [
                'name' => 'بوكس هدية عطور',
                'slug' => 'perfume-gift-box',
                'category' => 2,
                'price' => 29500,
                'stock' => 5,
                'featured' => true,
                'image' => 'images/leila-style/gift-box.svg',
                'description' => 'عطر شرقي خفيف مع بطاقة إهداء وتغليف أنيق، جاهز للعيد أو المناسبات. يمكن إضافة بطاقة مكتوبة باسم الشخص.',
                'options' => [
                    ['التغليف', false, [['كلاسيكي', 0], ['فاخر مع بطاقة', 1500]]],
                ],
            ],
            [
                'name' => 'شمعة عود فاخرة',
                'slug' => 'oud-candle',
                'category' => 2,
                'price' => 12000,
                'stock' => 0,
                'featured' => false,
                'image' => 'images/leila-style/oud-candle.svg',
                'description' => 'شمعة عود بلمسة دافئة، في وعاء زجاجي عنبري. مدة احتراق طويلة — تُطلب عادة مع بوكس الهدايا.',
                'options' => [],
            ],
        ];

        foreach ($productData as $index => $data) {
            $product = Product::updateOrCreate(
                ['store_id' => $store->id, 'slug' => $data['slug']],
                [
                    'category_id' => $categories[$data['category']]->id,
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'price_fils' => $data['price'],
                    'image_path' => $data['image'],
                    'lead_time_hours' => 24,
                    'track_stock' => true,
                    'stock_quantity' => $data['stock'],
                    'is_active' => true,
                    'is_featured' => $data['featured'],
                    'sort_order' => $index + 1,
                ]
            );

            $product->options()->delete();

            foreach ($data['options'] as $optionIndex => [$name, $required, $values]) {
                $option = $product->options()->create([
                    'name' => $name,
                    'type' => 'single',
                    'is_required' => $required,
                    'sort_order' => $optionIndex,
                ]);

                foreach ($values as $valueIndex => [$value, $delta]) {
                    $option->values()->create([
                        'value' => $value,
                        'price_delta_fils' => $delta,
                        'sort_order' => $valueIndex,
                    ]);
                }
            }
        }
    }
}
