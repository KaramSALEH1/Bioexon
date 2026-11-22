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
            ['name' => 'مضادات حيوية', 'name_en' => 'Antibiotics', 'slug' => 'antibiotics', 'type' => 'medicine'],
            ['name' => 'مسكنات ومضادات التهاب', 'name_en' => 'Analgesics', 'slug' => 'analgesics', 'type' => 'medicine'],
            ['name' => 'أدوية القلب والأوعية', 'name_en' => 'Cardiovascular', 'slug' => 'cardiovascular', 'type' => 'medicine'],
            ['name' => 'فيتامينات ومكملات', 'name_en' => 'Vitamins', 'slug' => 'vitamins', 'type' => 'medicine'],
            ['name' => 'مستلزمات جراحية', 'name_en' => 'Surgical Supplies', 'slug' => 'surgical-supplies', 'type' => 'medical_supplies'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }

        $services = [
            [
                'title' => 'استيراد وتصدير',
                'title_en' => 'Import and Export',
                'description' => 'ننظّم استيراد الأدوية وتصديرها عبر قنوات مرخّصة، مع متابعة التسجيل والوثائق والاشتراطات التنظيمية لكل شحنة.',
                'description_en' => 'We arrange licensed import and export of medicines, including registration documents and regulatory requirements for every shipment.',
                'icon' => '🌐',
            ],
            [
                'title' => 'التوزيع والتوريد',
                'title_en' => 'Distribution and Supply',
                'description' => 'نورّد المستحضرات إلى المستشفيات والصيدليات وشركاء الجملة وفق جداول توريد واضحة وكميات مضبوطة.',
                'description_en' => 'We supply products to hospitals, pharmacies, and wholesale partners on clear schedules and controlled quantities.',
                'icon' => '🚚',
            ],
            [
                'title' => 'سلاسل الإمداد',
                'title_en' => 'Supply Chains',
                'description' => 'ندير النقل والتخزين وفق ممارسات التوزيع الجيد، مع عناية خاصة بالأدوية التي تحتاج سلسلة تبريد.',
                'description_en' => 'We manage transport and storage under good distribution practice, including medicines that need a cold chain.',
                'icon' => '🔗',
            ],
            [
                'title' => 'شراكات دولية',
                'title_en' => 'International Partnerships',
                'description' => 'نبني علاقات مع المصانع والوكلاء الدوليين لتوفير مستحضرات موثوقة وتوسيع نطاق التوافر الدوائي.',
                'description_en' => 'We build relationships with manufacturers and international agents to secure reliable products.',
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
                'name_en' => 'Amoxicillin 500 mg',
                'slug' => 'amoxicillin-500',
                'description' => 'مضاد حيوي واسع الطيف ضمن مجموعة البنسلينات، متوفر للجهات الصحية المرخّصة عبر قنوات بيوكسون.',
                'description_en' => 'A broad-spectrum penicillin antibiotic supplied to licensed healthcare buyers through Bioexon.',
                'dosage_form' => 'أقراص',
                'dosage_form_en' => 'Tablets',
                'image' => 'images/product-placeholder.svg',
            ],
            [
                'category_id' => $categoryIds['antibiotics'],
                'name' => 'أزيثروميسين 250 ملغ',
                'name_en' => 'Azithromycin 250 mg',
                'slug' => 'azithromycin-250',
                'description' => 'مضاد حيوي من زمرة الماكروليد، يُورَّد للصيدليات والمستشفيات ضمن سلسلة توريد موثّقة.',
                'description_en' => 'A macrolide antibiotic supplied to pharmacies and hospitals through a documented chain.',
                'dosage_form' => 'كبسولات',
                'dosage_form_en' => 'Capsules',
                'image' => 'images/product-placeholder.svg',
            ],
            [
                'category_id' => $categoryIds['analgesics'],
                'name' => 'باراسيتامول 500 ملغ',
                'name_en' => 'Paracetamol 500 mg',
                'slug' => 'paracetamol-500',
                'description' => 'مسكن وخافض للحرارة من المستحضرات الأساسية في قوائم التوريد الدوائي.',
                'description_en' => 'An analgesic and antipyretic included in essential supply lists.',
                'dosage_form' => 'أقراص',
                'dosage_form_en' => 'Tablets',
                'image' => 'images/product-placeholder.svg',
            ],
            [
                'category_id' => $categoryIds['analgesics'],
                'name' => 'إيبوبروفين 100 ملغ/5 مل',
                'name_en' => 'Ibuprofen 100 mg/5 ml',
                'slug' => 'ibuprofen-syrup',
                'description' => 'مضاد التهاب غير ستيروئيدي بشكل شراب، مخصص لقنوات التوزيع المعتمدة.',
                'description_en' => 'A non-steroidal anti-inflammatory syrup for approved distribution channels.',
                'dosage_form' => 'شراب',
                'dosage_form_en' => 'Syrup',
                'image' => 'images/product-placeholder.svg',
            ],
            [
                'category_id' => $categoryIds['cardiovascular'],
                'name' => 'أتورفاستاتين 20 ملغ',
                'name_en' => 'Atorvastatin 20 mg',
                'slug' => 'atorvastatin-20',
                'description' => 'مستحضر لخفض الدهون يُدار ضمن برامج توريد أدوية القلب والأوعية.',
                'description_en' => 'A lipid-lowering medicine included in cardiovascular supply programs.',
                'dosage_form' => 'أقراص مغلفة',
                'dosage_form_en' => 'Film-coated tablets',
                'image' => 'images/product-placeholder.svg',
            ],
            [
                'category_id' => $categoryIds['vitamins'],
                'name' => 'فيتامين د3 1000 وحدة',
                'name_en' => 'Vitamin D3 1000 IU',
                'slug' => 'vitamin-d3-1000',
                'description' => 'مكمل فيتامين د للجهات الصحية، يُخزَّن ويُوزَّع وفق شروط الحفظ المعتمدة.',
                'description_en' => 'A vitamin D supplement stored and distributed under the required conditions.',
                'dosage_form' => 'كبسولات',
                'dosage_form_en' => 'Capsules',
                'image' => 'images/product-placeholder.svg',
            ],
            [
                'category_id' => $categoryIds['surgical-supplies'],
                'name' => 'قفازات طبية',
                'name_en' => 'Medical Gloves',
                'slug' => 'medical-gloves',
                'description' => 'قفازات فحص للاستخدام في المنشآت الصحية، ضمن توريدات المستلزمات الطبية.',
                'description_en' => 'Examination gloves for healthcare facilities, supplied as medical consumables.',
                'dosage_form' => 'مستلزم',
                'dosage_form_en' => 'Consumable',
                'image' => 'images/product-placeholder.svg',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['slug' => $product['slug']], $product);
        }
    }
}
