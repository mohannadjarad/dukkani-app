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
 * A ready-to-ship gift shop that showcases the gift-storefront design next to
 * the bakery and fashion demos.
 */
class GiftShopDemoSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::updateOrCreate(
            ['email' => 'noor@dukkani.jo'],
            ['name' => 'نورة الحداد', 'password' => 'demo1234']
        );

        $owner->forceFill(['email_verified_at' => now()])->save();

        $store = Store::updateOrCreate(
            ['slug' => 'lamsa-gifts'],
            [
                'owner_id' => $owner->id,
                'name' => 'لمسة هدية',
                'store_type' => StoreType::Gifts->value,
                'order_mode' => StoreType::Gifts->defaultOrderMode()->value,
                'tagline' => 'هدايا وبوكسات مناسبات، مغلّفة بعناية وجاهزة للتسليم.',
                'description' => "لمسة هدية بدأت من فكرة بسيطة: الهدية الحلوة مش بس الشي اللي جواه، هي كمان الإحساس اللي بيوصلك وأنت بتفتحها. نختار كل قطعة بعناية ونغلّفها يدوياً بشريط وبطاقة إهداء.\n\nعندنا بوكسات جاهزة للمناسبات السريعة، وخيارات تتخصّص فيها الاسم أو الرسالة. وإذا كنت تبحث عن هدايا شركات أو بوكسات بالجملة، فريقنا يرتّبها معك على واتساب.",
                'cover_path' => 'images/lamsa-gifts/store-cover.svg',
                'phone' => '079 000 0002',
                'whatsapp' => '9627900000002',
                'instagram' => 'lamsagifts.jo',
                'city' => 'عمّان',
                'address' => 'شارع عبدالله غوشة ١٢، الشميساني',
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
            ['name' => 'بوكسات هدايا', 'sort_order' => 1],
            ['name' => 'شموع وعطور', 'sort_order' => 2],
            ['name' => 'أكواب وهدايا صغيرة', 'sort_order' => 3],
        ])->map(fn ($data) => Category::updateOrCreate(
            ['store_id' => $store->id, 'name' => $data['name']],
            $data + ['is_active' => true]
        ));

        $productData = [
            [
                'name' => 'بوكس صباح الخير',
                'slug' => 'morning-box',
                'category' => 0,
                'price' => 32000,
                'stock' => 6,
                'featured' => true,
                'image' => 'images/lamsa-gifts/box-morning.svg',
                'description' => 'بوكس جاهز للإهداء فيه شمعة صغيرة، كوب، وبطاقة صباح الخير. مناسب لهدية شكر أو بداية يوم مميز، ويأتي بتغليف أخضر وشريط ذهبي.',
                'options' => [
                    ['التغليف', false, [['كلاسيكي', 0], ['فاخر مع بطاقة', 2000]]],
                ],
            ],
            [
                'name' => 'بوكس عيد ميلاد فاخر',
                'slug' => 'birthday-box',
                'category' => 0,
                'price' => 45000,
                'stock' => 4,
                'featured' => true,
                'image' => 'images/lamsa-gifts/box-birthday.svg',
                'description' => 'بوكس دائري بلمسة وردية، فيه شوكولاتة مختارة وبطاقة عيد ميلاد. نكتب الاسم على البطاقة ونغلّف البوكس بشريط ذهبي.',
                'options' => [
                    ['البطاقة', true, [['اسم فقط', 0], ['اسم ورسالة قصيرة', 1000]]],
                ],
            ],
            [
                'name' => 'شمعة عود وردي',
                'slug' => 'rose-oud-candle',
                'category' => 1,
                'price' => 12000,
                'stock' => 15,
                'featured' => true,
                'image' => 'images/lamsa-gifts/candle-rose.svg',
                'description' => 'شمعة بوعاء زجاجي وردي، برائحة العود والورد. مدة احتراق طويلة، وتأتي ببطاقة صغيرة جاهزة للإهداء.',
                'options' => [
                    ['الرائحة', false, [['عود وورد', 0], ['فانيليا', 0], ['ياسمين', 1000]]],
                ],
            ],
            [
                'name' => 'كوب سيراميك مكتوب',
                'slug' => 'ceramic-mug',
                'category' => 2,
                'price' => 9500,
                'stock' => 18,
                'featured' => true,
                'image' => 'images/lamsa-gifts/mug-ceramic.svg',
                'description' => 'كوب سيراميك بخط ذهبي، يمكن كتابة اسم أو عبارة قصيرة عليه. مثالي للهدايا الصغيرة مع بوكس أو بطاقة.',
                'options' => [
                    ['الكتابة', false, [['بدون', 0], ['اسم مخصص', 1500]]],
                ],
            ],
            [
                'name' => 'بوكس شوكولاتة وقهوة',
                'slug' => 'chocolate-coffee-box',
                'category' => 0,
                'price' => 27000,
                'stock' => 0,
                'featured' => false,
                'image' => 'images/lamsa-gifts/chocolate-box.svg',
                'description' => 'بوكس خشبي فيه شوكولاتة مختارة وكيس قهوة صغير. مناسب لهدايا الشكر والمناسبات المكتبية، ويتوفر بالكميات.',
                'options' => [
                    ['القهوة', false, [['محوجة', 0], ['تركية', 0]]],
                ],
            ],
            [
                'name' => 'بطاقة إهداء مطبوعة',
                'slug' => 'printed-gift-card',
                'category' => 2,
                'price' => 2500,
                'stock' => 30,
                'featured' => false,
                'image' => 'images/lamsa-gifts/gift-card.svg',
                'description' => 'بطاقة ورقية سميكة بلمسة ذهبية، نطبع عليها الاسم أو رسالة قصيرة. تُضاف مع أي بوكس أو هدية.',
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
