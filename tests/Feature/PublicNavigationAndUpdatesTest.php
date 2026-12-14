<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Certificate;
use App\Models\InternshipStory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicNavigationAndUpdatesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_content_is_reflected_on_the_public_homepage(): void
    {
        InternshipStory::create([
            'student_name' => 'Rifqi Contoh',
            'institution' => 'SMK Contoh',
            'quote' => 'Pengalaman belajar yang baik.',
            'product_name' => 'Produk Contoh',
            'product_description' => 'Ringkasan produk contoh.',
        ]);
        Certificate::create([
            'full_name' => 'Alya Contoh',
            'institution' => 'Universitas Contoh',
            'file_path' => 'certificates/contoh.pdf',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Pengalaman belajar yang baik.')
            ->assertSee('Produk Contoh')
            ->assertSee('Alya Contoh')
            ->assertSee('wire:navigate');
    }

    public function test_admin_dashboard_does_not_load_livewire_navigation(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('admin-body')
            ->assertDontSee('livewire.min.js');
    }
}
