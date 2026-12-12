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
 * A general ready-to-ship store that showcases the utility storefront design
 * and the stock/sold-out states outside food and fashion.
 */
class GeneralShopDemoSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::updateOrCreate(
            ['email' => 'omar@dukkani.jo'],
            ['name' => 'عمر الراشد', 'password' => 'demo1234']
        );

        $owner->forceFill(['email_verified_at' => now()])->save();

        $store = Store::updateOrCreate(
            ['slug' => 'raffi-market'],
            [
                'owner_id' => $owner->id,
                'name' => 'رفّي ماركت',
                'store_type' => StoreType::General->value,
                'order_mode' => StoreType::General->defaultOrderMode()->value,
                'tagline' => 'منتجات عملية للبيت والمكتب، جاهزة للشحن إلى بابك.',
                'description' => "رفّي ماركت متجر صغير يختار المنتجات العملية اللي بتفرق في الاستخدام اليومي: تنظيم، إلكترونيات صغيرة، وأدوات للبيت والمكتب. نفضّل الجودة والوضوح على كثرة الخيارات.\n\nكل المنتجات المعروضة موجودة في المخزون، والكمية تُحدّث بعد كل طلب. نجهّز طلبك خلال ٢٤ ساعة ونوصله داخل عمّان، أو تجهزه للاستلام. وإذا احتجت كمية أو منتجاً غير معروض، كلمنا على واتساب.",
                'cover_path' => 'images/raffi-market/store-cover.svg',
                'phone' => '079 000 0003',
                'whatsapp' => '9627900000003',
                'instagram' => 'raffimarket.jo',
                'city' => 'عمّان',
                'address' => 'شارع المدينة المنورة ٤٥، تلاع العلي',
                'currency' => 'JOD',
                'delivery_fee_fils' => 2000,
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
            0 => ['09:00', '21:00', false],
            1 => ['09:00', '21:00', false],
            2 => ['09:00', '21:00', false],
            3 => ['09:00', '21:00', false],
            4 => ['09:00', '21:00', false],
            5 => [null, null, true],
            6 => ['10:00', '22:00', false],
        ];

        foreach ($hours as $day => [$open, $close, $closed]) {
            StoreHour::updateOrCreate(
                ['store_id' => $store->id, 'day_of_week' => $day],
                ['open_time' => $open, 'close_time' => $close, 'is_closed' => $closed]
            );
        }

        $categories = collect([
            ['name' => 'تنظيم المكتب', 'sort_order' => 1],
            ['name' => 'إلكترونيات صغيرة', 'sort_order' => 2],
            ['name' => 'أدوات البيت', 'sort_order' => 3],
        ])->map(fn ($data) => Category::updateOrCreate(
            ['store_id' => $store->id, 'name' => $data['name']],
            $data + ['is_active' => true]
        ));

        $productData = [
            [
                'name' => 'منظم مكتب خشبي',
                'slug' => 'desk-organizer',
                'category' => 0,
                'price' => 18000,
                'stock' => 10,
                'featured' => true,
                'image' => 'images/raffi-market/desk-organizer.svg',
                'description' => 'منظم خشبي بثلاث فتحات للأقلام وجيب صغير للملاحظات. يوضع على المكتب ويجمع الأساسيات في مساحة واحدة.',
                'options' => [
                    ['اللون', false, [['خشبي', 0], ['أبيض', 0]]],
                ],
            ],
            [
                'name' => 'شاحن لاسلكي سريع',
                'slug' => 'wireless-charger',
                'category' => 1,
                'price' => 22000,
                'stock' => 8,
                'featured' => true,
                'image' => 'images/raffi-market/wireless-charger.svg',
                'description' => 'قاعدة شحن لاسلكية بسطحة مريحة للجوال، بتصميم بسيط يناسب المكتب أو غرفة النوم. تعمل مع الأجهزة المتوافقة مع Qi.',
                'options' => [
                    ['اللون', false, [['أسود', 0], ['أبيض', 0]]],
                ],
            ],
            [
                'name' => 'طقم أكواب قهوة',
                'slug' => 'coffee-mugs',
                'category' => 2,
                'price' => 16500,
                'stock' => 12,
                'featured' => true,
                'image' => 'images/raffi-market/coffee-mugs.svg',
                'description' => 'طقم أكواب سيراميك بسيط بخط رمادي هادئ، مناسب للقهوة الصباحية أو الضيافة السريعة. اختاري طقم من كوبين أو أربعة.',
                'options' => [
                    ['العدد', true, [['كوبان', 0], ['أربعة أكواب', 4000]]],
                ],
            ],
            [
                'name' => 'سلة تخزين قماشية',
                'slug' => 'storage-basket',
                'category' => 2,
                'price' => 8500,
                'stock' => 0,
                'featured' => false,
                'image' => 'images/raffi-market/storage-basket.svg',
                'description' => 'سلة قماشية بمقابض، مناسبة لترتيب الملابس أو الألعاب أو مستلزمات الحمام. تُطوى بسهولة عند عدم الاستخدام.',
                'options' => [
                    ['اللون', false, [['أزرق', 0], ['رمادي', 0]]],
                ],
            ],
            [
                'name' => 'مصباح طاولة صغير',
                'slug' => 'table-lamp',
                'category' => 1,
                'price' => 24000,
                'stock' => 5,
                'featured' => true,
                'image' => 'images/raffi-market/table-lamp.svg',
                'description' => 'مصباح طاولة بإضاءة دافئة وحجم صغير، يناسب المكتب أو جانب السرير. تصميم بسيط بظل مخروطي وقاعدة ثابتة.',
                'options' => [
                    ['اللون', false, [['أبيض', 0], ['أسود', 0]]],
                ],
            ],
            [
                'name' => 'حامل جوال للسيارة',
                'slug' => 'phone-holder',
                'category' => 1,
                'price' => 7500,
                'stock' => 20,
                'featured' => false,
                'image' => 'images/raffi-market/phone-holder.svg',
                'description' => 'حامل جوال بسيط يتثبت على فتحة التهوية، ويسمح بتدوير الجوال أفقياً أو عمودياً. مناسب للخرائط والمكالمات أثناء القيادة.',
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
