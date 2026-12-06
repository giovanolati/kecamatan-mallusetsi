<?php

namespace Tests\Feature;

use App\Models\LetterRequest;
use App\Models\Profile;
use App\Models\User;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_citizen_with_admin_substring_in_email_or_name_cannot_access_admin_panel(): void
    {
        $citizen = User::create([
            'name' => 'Admin Palsu',
            'nama' => 'Admin Palsu',
            'email' => 'admin.operator@example.com',
            'role' => 'masyarakat',
            'password' => Hash::make('password123'),
        ]);

        $this->assertFalse($citizen->isAdmin());

        $response = $this->actingAs($citizen)->get('/admin/dashboard');
        $response->assertRedirect();
    }

    public function test_admin_cannot_bypass_tte_pin_via_update_status_completed(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'realadmin@mallusetasi.go.id',
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        Profile::create([
            'camat_name' => 'Camat Mallusetasi',
            'camat_nip' => '198105142006041014',
            'history' => 'Sejarah',
            'vision' => 'Visi',
            'mission' => 'Misi',
            'system_settings' => [
                'tte_pin' => Hash::make('654321'),
            ],
        ]);

        $village = Village::create([
            'name' => 'Palanro',
            'type' => 'Kelurahan',
            'population_count' => 1000,
        ]);

        $letter = LetterRequest::create([
            'tracking_code' => 'MLS-20261206-SEC1',
            'service_type' => 'izin_fasilitas_umum',
            'applicant_name' => 'Pemohon',
            'nik' => '7311021204980001',
            'address' => 'Palanro',
            'village_id' => $village->id_village,
            'phone_number' => '081234567890',
            'status' => 'pending',
        ]);

        $bypassAttempt = $this->actingAs($admin)->post(route('admin.letters.update-status', $letter->id), [
            'status' => 'completed',
        ]);
        $bypassAttempt->assertSessionHas('error');
        $letter->refresh();
        $this->assertEquals('pending', $letter->status);
    }

    public function test_public_edit_and_download_require_authenticated_owner(): void
    {
        $owner = User::create([
            'name' => 'Owner',
            'email' => 'owner@example.com',
            'role' => 'masyarakat',
            'password' => Hash::make('password123'),
        ]);

        $other = User::create([
            'name' => 'Other',
            'email' => 'other@example.com',
            'role' => 'masyarakat',
            'password' => Hash::make('password123'),
        ]);

        $village = Village::create([
            'name' => 'Palanro',
            'type' => 'Kelurahan',
            'population_count' => 1000,
        ]);

        $letter = LetterRequest::create([
            'user_id' => $owner->id_user,
            'tracking_code' => 'MLS-20261206-IDOR',
            'service_type' => 'rekomendasi_nikah',
            'applicant_name' => 'Owner',
            'nik' => '7311021204980002',
            'address' => 'Palanro',
            'village_id' => $village->id_village,
            'phone_number' => '081234567890',
            'status' => 'rejected',
        ]);

        $this->get(route('services.edit', $letter->tracking_code))->assertRedirect(route('login'));
        $this->actingAs($other)->get(route('services.edit', $letter->tracking_code))->assertStatus(403);
        $this->actingAs($other)->get(route('services.download-pdf', $letter->tracking_code))->assertStatus(403);
    }

    public function test_get_logout_route_is_removed(): void
    {
        $response = $this->get('/logout');
        $this->assertContains($response->status(), [404, 405]);
    }
}
