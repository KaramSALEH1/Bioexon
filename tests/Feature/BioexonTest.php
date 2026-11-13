<?php

namespace Tests\Feature;

use App\Mail\ContactMail;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BioexonTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_lists_seeded_services(): void
    {
        $this->seed();

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('دواء موثوق، يصل إلى حيث يحتاجه الجميع');
        $response->assertSee('استيراد وتصدير');
        $response->assertSee('شراكات دولية');
    }

    public function test_catalog_filters_products_by_category(): void
    {
        $this->seed();

        $response = $this->get(route('products.index', ['category' => 'antibiotics']));

        $response->assertOk();
        $response->assertSee('أموكسيسيلين 500 ملغ');
        $response->assertDontSee('باراسيتامول 500 ملغ');
    }

    public function test_guest_is_sent_to_login_before_contact(): void
    {
        $this->get(route('contact.index'))->assertRedirect(route('login'));
    }

    public function test_contact_mail_uses_the_authenticated_account(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'name' => 'سارة',
            'email' => 'sara@example.com',
            'phone' => '0999000000',
            'company_name' => 'صيدلية النور',
        ]);

        $this->actingAs($user)->post(route('contact.send'), [
            'subject' => 'طلب توريد',
            'message' => 'نحتاج عرض أسعار.',
        ])->assertRedirect();

        Mail::assertSent(ContactMail::class, function (ContactMail $mail) {
            return $mail->hasTo('contact@bioexon.org')
                && $mail->senderEmail === 'sara@example.com'
                && $mail->subjectLine === 'طلب توريد';
        });
    }

    public function test_non_admin_cannot_open_the_dashboard(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_can_create_a_service_and_a_product_with_an_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::create(['name' => 'مسكنات', 'slug' => 'pain']);

        $this->actingAs($admin)->post(route('admin.services.store'), [
            'title' => 'تخزين مبرّد',
            'description' => 'مساحات تخزين وفق درجة الحرارة المطلوبة.',
            'icon' => '❄️',
        ])->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseHas('services', ['title' => 'تخزين مبرّد']);

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'باراسيتامول اختبار',
            'slug' => 'paracetamol-test',
            'description' => 'منتج تجريبي.',
            'dosage_form' => 'أقراص',
            'image' => UploadedFile::fake()->image('paracetamol.jpg'),
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('slug', 'paracetamol-test')->first();

        $this->assertNotNull($product);
        Storage::disk('public')->assertExists($product->image);

        $this->get(route('products.show', $product))->assertOk()->assertSee('باراسيتامول اختبار');
    }

    public function test_registration_stores_phone_and_company(): void
    {
        $this->post('/register', [
            'name' => 'مستخدم جديد',
            'email' => 'new@bioexon.org',
            'phone' => '0944000000',
            'company_name' => 'شركة الشفاء',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->assertDatabaseHas('users', [
            'email' => 'new@bioexon.org',
            'phone' => '0944000000',
            'company_name' => 'شركة الشفاء',
            'is_admin' => false,
        ]);
    }
}
