<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BioexonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@bioexon.org'],
            [
                'name' => 'مدير بيوكسون',
                'password' => Hash::make('password'),
                'is_admin' => true,
                'phone' => '+963000000000',
                'company_name' => 'بيوكسون لاستيراد وتصدير الأدوية',
            ],
        );

        $categories = [
            ['name' => 'مضادات حيوية', 'slug' => 'antibiotics'],
            ['name' => 'مسكنات ومضادات التهاب', 'slug' => 'analgesics'],
            ['name' => 'أدوية القلب والأوعية', 'slug' => 'cardiovascular'],
            ['name' => 'فيتامينات ومكملات', 'slug' => 'vitamins'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }

        $services = [
            [
                'title' => 'استيراد وتصدير',
                'description' => 'ننظّم استيراد الأدوية وتصديرها عبر قنوات مرخّصة، مع متابعة التسجيل والوثائق والاشتراطات التنظيمية لكل شحنة.',
                'icon' => '🌐',
            ],
            [
                'title' => 'التوزيع والتوريد',
                'description' => 'نورّد المستحضرات إلى المستشفيات والصيدليات وشركاء الجملة وفق جداول توريد واضحة وكميات مضبوطة.',
                'icon' => '🚚',
            ],
            [
                'title' => 'سلاسل الإمداد',
                'description' => 'ندير النقل والتخزين وفق ممارسات التوزيع الجيد، مع عناية خاصة بالأدوية التي تحتاج سلسلة تبريد.',
                'icon' => '🔗',
            ],
            [
                'title' => 'شراكات دولية',
                'description' => 'نبني علاقات مع المصانع والوكلاء الدوليين لتوفير مستحضرات موثوقة وتوسيع نطاق التوافر الدوائي.',
                'icon' => '🤝',
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['title' => $service['title']], $service);
        }

        $categoryIds = Category::query()->pluck('id', 'slug');

        $products = [
            [
                'category_id' => $categoryIds['antibiotics'],
                'name' => 'أموكسيسيلين 500 ملغ',
                'slug' => 'amoxicillin-500',
                'description' => 'مضاد حيوي واسع الطيف ضمن مجموعة البنسلينات، متوفر للجهات الصحية المرخّصة عبر قنوات بيوكسون.',
                'dosage_form' => 'أقراص',
                'image' => 'images/product-placeholder.svg',
            ],
            [
                'category_id' => $categoryIds['antibiotics'],
                'name' => 'أزيثروميسين 250 ملغ',
                'slug' => 'azithromycin-250',
                'description' => 'مضاد حيوي من زمرة الماكروليد، يُورَّد للصيدليات والمستشفيات ضمن سلسلة توريد موثّقة.',
                'dosage_form' => 'كبسولات',
                'image' => 'images/product-placeholder.svg',
            ],
            [
                'category_id' => $categoryIds['analgesics'],
                'name' => 'باراسيتامول 500 ملغ',
                'slug' => 'paracetamol-500',
                'description' => 'مسكن وخافض للحرارة من المستحضرات الأساسية في قوائم التوريد الدوائي.',
                'dosage_form' => 'أقراص',
                'image' => 'images/product-placeholder.svg',
            ],
            [
                'category_id' => $categoryIds['analgesics'],
                'name' => 'إيبوبروفين 100 ملغ/5 مل',
                'slug' => 'ibuprofen-syrup',
                'description' => 'مضاد التهاب غير ستيروئيدي بشكل شراب، مخصص لقنوات التوزيع المعتمدة.',
                'dosage_form' => 'شراب',
                'image' => 'images/product-placeholder.svg',
            ],
            [
                'category_id' => $categoryIds['cardiovascular'],
                'name' => 'أتورفاستاتين 20 ملغ',
                'slug' => 'atorvastatin-20',
                'description' => 'مستحضر لخفض الدهون يُدار ضمن برامج توريد أدوية القلب والأوعية.',
                'dosage_form' => 'أقراص مغلفة',
                'image' => 'images/product-placeholder.svg',
            ],
            [
                'category_id' => $categoryIds['vitamins'],
                'name' => 'فيتامين د3 1000 وحدة',
                'slug' => 'vitamin-d3-1000',
                'description' => 'مكمل فيتامين د للجهات الصحية، يُخزَّن ويُوزَّع وفق شروط الحفظ المعتمدة.',
                'dosage_form' => 'كبسولات',
                'image' => 'images/product-placeholder.svg',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['slug' => $product['slug']], $product);
        }
    }
}
