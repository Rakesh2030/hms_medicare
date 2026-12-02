<?php

namespace Tests\Feature;

use App\Models\WebsiteContent;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class HomepageContentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_only_published_homepage_content_is_rendered(): void
    {
        WebsiteContent::create([
            'type' => 'home_hero', 'title' => 'Database Driven Healthcare', 'subtitle' => 'Trusted care',
            'description' => 'This homepage hero comes from the database.', 'is_active' => true,
        ]);
        WebsiteContent::create([
            'type' => 'services', 'title' => 'Unpublished Service', 'description' => 'Must stay private.',
            'is_active' => false,
        ]);

        $this->get(route('site.home'))
            ->assertOk()
            ->assertSee('Database Driven Healthcare')
            ->assertDontSee('Unpublished Service');
    }

    public function test_each_dynamic_homepage_section_renders_its_published_content(): void
    {
        $items = [
            ['home_hero', 'Hero database title'],
            ['home_hero_metric', 'Hero metric'],
            ['home_about', 'About database title'],
            ['home_about_stat', 'About statistic'],
            ['home_capability', 'Clinical capability'],
            ['home_department_spotlight', 'Department spotlight'],
            ['departments', 'Dynamic department'],
            ['home_department_banner', 'Department banner'],
            ['services', 'Dynamic service'],
            ['home_doctor_intro', 'Doctor section'],
            ['doctors', 'Dr Database'],
            ['home_cta', 'CTA database title'],
            ['home_cta_metric', 'CTA metric'],
            ['home_support', 'Support database title'],
        ];

        foreach ($items as [$type, $title]) {
            WebsiteContent::create([
                'type' => $type,
                'title' => $title,
                'subtitle' => $type === 'home_about_stat' ? '98' : 'Active',
                'description' => 'Database supplied description.',
                'is_active' => true,
            ]);
        }

        $response = $this->get(route('site.home'))->assertOk();
        foreach ($items as [, $title]) {
            $response->assertSee($title);
        }
    }

    public function test_admin_can_create_publish_and_delete_homepage_content_with_an_image(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $this->actingAs($admin)->post(route('admin.content.store'), [
            'type' => 'services',
            'title' => 'Imaging Service',
            'subtitle' => 'Diagnostic',
            'description' => 'Accurate imaging services.',
            'meta' => json_encode(['icon' => 'bi bi-activity']),
            'sort_order' => 10,
            'is_active' => 1,
            'image' => UploadedFile::fake()->image('imaging.png', 800, 600),
        ])->assertRedirect(route('admin.content.index', ['type' => 'services']));

        $item = WebsiteContent::where('title', 'Imaging Service')->firstOrFail();
        $this->assertTrue($item->is_active);
        $this->assertFileExists(public_path($item->image));

        $this->actingAs($admin)->patch(route('admin.content.toggle', $item))
            ->assertSessionHas('success');
        $this->assertFalse($item->fresh()->is_active);

        $this->actingAs($admin)->delete(route('admin.content.destroy', $item))
            ->assertRedirect(route('admin.content.index', ['type' => 'services']));
        $this->assertFileDoesNotExist(public_path($item->image));
    }

    public function test_staff_without_cms_permission_cannot_manage_homepage_content(): void
    {
        $doctor = User::factory()->create();
        $doctor->assignRole('Doctor');

        $this->actingAs($doctor)->get(route('admin.content.index'))->assertForbidden();
    }
}
