<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\ServicesPage;
use App\Models\User;
use App\ServiceStatus;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ServiceManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_services_index_lists_seeded_processes(): void
    {
        $this->seed(ServiceSeeder::class);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.services.index'))
            ->assertOk()
            ->assertSee('Corte a Laser', false)
            ->assertSee('Publicado', false)
            ->assertSee('Texto da página', false);
    }

    public function test_the_service_forms_expose_the_1_by_1_cropper(): void
    {
        $this->seed(ServiceSeeder::class);

        $service = Service::query()->where('slug', 'corte-a-laser')->firstOrFail();

        $this->actingAs(User::factory()->create())
            ->get(route('admin.services.create'))
            ->assertOk()
            ->assertSee('data-crop-ratio="1:1"', false)
            ->assertSee('data-crop-width="1200"', false)
            ->assertSee('data-crop-height="1200"', false)
            ->assertSee('admin-image-crop-modal', false);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.services.edit', $service))
            ->assertOk()
            ->assertSee('data-crop-ratio="1:1"', false);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.services.page.edit'))
            ->assertOk()
            ->assertSee('data-crop-ratio="1:1"', false);
    }

    public function test_an_admin_can_create_and_publish_a_service_visible_on_home_and_interest(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->post(route('admin.services.store'), [
                'name' => 'Usinagem CNC',
                'slug' => 'usinagem-cnc',
                'sort_order' => 6,
                'seo_title' => 'Usinagem CNC — ARVIFOR',
                'seo_description' => 'Usinagem de precisão.',
                'image_alt' => 'Fresadora CNC em operação',
                'caption' => 'Fresadora CNC em operação.',
                'summary' => 'Usinagem com precisão dimensional.',
                'body' => 'Processo de usinagem CNC para peças metálicas com alta precisão.',
                'icon' => 'bi-tools',
                'status' => ServiceStatus::Published->value,
                'image_width' => 1200,
                'image_height' => 800,
                'image_file' => UploadedFile::fake()->image('usinagem.jpg', 1200, 800),
            ])
            ->assertRedirect(route('admin.services.index'))
            ->assertSessionHas('success', 'Serviço cadastrado.');

        $service = Service::query()->where('slug', 'usinagem-cnc')->first();

        $this->assertNotNull($service);
        $this->assertTrue($service->isPublished());
        Storage::disk('public')->assertExists($service->image);

        $this->get(route('site.home'))
            ->assertOk()
            ->assertSee('Usinagem CNC', false)
            ->assertSee(route('site.service', $service), false);

        $this->get(route('site.contact'))
            ->assertOk()
            ->assertSee('Usinagem CNC', false)
            ->assertSee('Outro', false);
    }

    public function test_draft_and_hidden_services_stay_off_the_public_site(): void
    {
        $draft = Service::factory()->draft()->create([
            'name' => 'Rascunho Laser',
            'slug' => 'rascunho-laser',
        ]);
        $hidden = Service::factory()->hidden()->create([
            'name' => 'Oculto Polimento',
            'slug' => 'oculto-polimento',
        ]);
        Service::factory()->create([
            'name' => 'Corte Publicado',
            'slug' => 'corte-publicado',
            'sort_order' => 1,
        ]);

        $this->get(route('site.services'))
            ->assertOk()
            ->assertSee('Corte Publicado', false)
            ->assertDontSee('Rascunho Laser', false)
            ->assertDontSee('Oculto Polimento', false);

        $this->get(route('site.service', $draft))->assertNotFound();
        $this->get(route('site.service', $hidden))->assertNotFound();
        $this->get(route('site.home'))
            ->assertOk()
            ->assertSee('Corte Publicado', false)
            ->assertDontSee('Rascunho Laser', false);
    }

    public function test_an_admin_can_update_the_services_page_copy(): void
    {
        $this->actingAs(User::factory()->create())
            ->put(route('admin.services.page.update'), [
                ...ServicesPage::defaults(),
                'hero_title' => 'Serviços industriais atualizados',
                'fronts_lead' => 'Texto editado das formas de contratar nos serviços.',
            ])
            ->assertRedirect(route('admin.services.page.edit'))
            ->assertSessionHas('success', 'Página de serviços atualizada.');

        $this->get(route('site.services'))
            ->assertOk()
            ->assertSee('Serviços industriais atualizados', false)
            ->assertSee('Texto editado das formas de contratar nos serviços.', false);
    }
}
