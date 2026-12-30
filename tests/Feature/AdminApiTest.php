<?php

namespace Tests\Feature;

use App\Models\ApprovalLog;
use App\Models\Ormawa;
use App\Models\Proposal;
use App\Models\StaffRole;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminApiTest extends TestCase
{
    private string $mainDbPath;
    private string $logDbPath;
    private User $adminUser;
    private StaffRole $adminRole;

    protected function setUp(): void
    {
        parent::setUp();

        $this->mainDbPath = tempnam(sys_get_temp_dir(), 'sipengko_main_');
        $this->logDbPath = tempnam(sys_get_temp_dir(), 'sipengko_log_');

        config([
            'database.default' => 'mysql',
            'database.connections.mysql' => [
                'driver' => 'sqlite',
                'database' => $this->mainDbPath,
                'prefix' => '',
                'foreign_key_constraints' => true,
            ],
            'database.connections.mysql_log' => [
                'driver' => 'sqlite',
                'database' => $this->logDbPath,
                'prefix' => '',
                'foreign_key_constraints' => false,
            ],
        ]);

        DB::purge('mysql');
        DB::purge('mysql_log');

        $this->createSchemas();

        $this->adminUser = User::create([
            'identifier' => 'admin_utama',
            'user_type' => 'staff',
            'role' => 'admin',
            'name' => 'Admin Kemahasiswaan',
            'email' => 'admin@sipengko.test',
            'password' => 'password123',
        ]);

        $this->adminRole = StaffRole::create([
            'id_penduduk' => 'admin_utama',
            'nama_cache' => 'Admin Kemahasiswaan',
            'role' => 'admin',
            'id_fakultas' => 2,
            'is_active' => true,
        ]);
    }

    protected function tearDown(): void
    {
        DB::disconnect('mysql');
        DB::disconnect('mysql_log');

        @unlink($this->mainDbPath);
        @unlink($this->logDbPath);

        parent::tearDown();
    }

    private function createSchemas(): void
    {
        Schema::connection('mysql')->create('users', function (Blueprint $table) {
            $table->id();
            $table->string('identifier', 50)->unique();
            $table->string('user_type')->default('mahasiswa');
            $table->string('name');
            $table->string('email')->nullable()->unique();
            $table->string('nim', 30)->nullable()->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->string('role')->default('mahasiswa');
            $table->string('no_hp', 20)->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::connection('mysql')->create('personal_access_tokens', function (Blueprint $table) {
            $table->id();
            $table->morphs('tokenable');
            $table->text('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::connection('mysql')->create('staff_roles', function (Blueprint $table) {
            $table->id();
            $table->string('id_penduduk', 50);
            $table->string('nama_cache', 150)->nullable();
            $table->string('role');
            $table->unsignedInteger('id_fakultas')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['id_penduduk', 'role']);
        });

        Schema::connection('mysql')->create('ormawas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_ormawa', 150);
            $table->string('singkatan', 30);
            $table->unsignedInteger('id_fakultas');
            $table->foreignId('pembina_id')->nullable()->constrained('staff_roles')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::connection('mysql')->create('sk_verifications', function (Blueprint $table) {
            $table->id();
            $table->string('nim', 30);
            $table->foreignId('ormawa_id')->constrained('ormawas')->cascadeOnDelete();
            $table->string('file_sk_path');
            $table->string('periode', 20);
            $table->string('status')->default('pending');
            $table->foreignId('verified_by')->nullable()->constrained('staff_roles')->nullOnDelete();
            $table->text('catatan_admin')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::connection('mysql')->create('proposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ormawa_id')->constrained('ormawas')->cascadeOnDelete();
            $table->string('nim_pengaju', 30);
            $table->string('judul_kegiatan', 200);
            $table->text('deskripsi');
            $table->date('tanggal_pelaksanaan');
            $table->decimal('anggaran', 15, 2);
            $table->string('file_proposal_path');
            $table->string('file_final_path')->nullable();
            $table->string('status')->default('submitted');
            $table->timestamps();
        });

        Schema::connection('mysql_log')->create('approval_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('proposal_id')->index();
            $table->unsignedBigInteger('actor_id')->index();
            $table->string('tahap');
            $table->string('aksi');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function test_admin_auth_and_role_protection(): void
    {
        // Unauthenticated blocked
        $this->getJson('/api/admin/ormawa')->assertStatus(401);

        // Local admin login with username & email
        $loginByUsername = $this->postJson('/api/auth/login/admin', [
            'username' => 'admin_utama',
            'password' => 'password123',
        ])->assertOk()->assertJsonPath('success', true);
        $this->assertNotEmpty($loginByUsername->json('data.token'));

        $this->postJson('/api/auth/login/admin', [
            'email' => 'admin@sipengko.test',
            'password' => 'password123',
        ])->assertOk()->assertJsonPath('success', true);

        // Wrong password fails
        $this->postJson('/api/auth/login/admin', [
            'username' => 'admin_utama',
            'password' => 'salah123',
        ])->assertStatus(401);

        // Passwordless loginStaff rejects local admin
        $this->postJson('/api/auth/login/staff', [
            'id_penduduk' => 'admin_utama',
        ])->assertStatus(401);

        // Pembina cannot access admin endpoints
        $pembina = StaffRole::create([
            'id_penduduk' => 'dosen01',
            'nama_cache' => 'Dosen Pembina',
            'role' => 'pembina',
            'id_fakultas' => 2,
            'is_active' => true,
        ]);
        $pembinaUser = User::create([
            'identifier' => 'dosen01',
            'user_type' => 'staff',
            'role' => 'pembina',
            'name' => 'Dosen Pembina',
            'email' => 'dosen01@sipengko.local',
        ]);
        Sanctum::actingAs($pembinaUser);
        $this->getJson('/api/admin/ormawa')->assertStatus(403);
        $this->getJson('/api/admin/staff-roles')->assertStatus(403);
        $this->getJson('/api/admin/proposals')->assertStatus(403);
        $this->getJson('/api/admin/admins')->assertStatus(403);
    }

    public function test_ormawa_crud_and_safe_deactivation(): void
    {
        Sanctum::actingAs($this->adminUser);

        $pembina = StaffRole::create([
            'id_penduduk' => 'dsn_p1',
            'nama_cache' => 'Pembina TI',
            'role' => 'pembina',
            'id_fakultas' => 2,
            'is_active' => true,
        ]);

        // Create
        $createResp = $this->postJson('/api/admin/ormawa', [
            'nama_ormawa' => 'Himpunan Mahasiswa TI',
            'singkatan' => 'HIMA-TI',
            'id_fakultas' => 2,
            'pembina_id' => $pembina->id,
        ])->assertStatus(201)->assertJsonPath('data.singkatan', 'HIMA-TI');

        $ormawaId = $createResp->json('data.id');

        // Duplicate singkatan rejected
        $this->postJson('/api/admin/ormawa', [
            'nama_ormawa' => 'Himpunan Duplicate',
            'singkatan' => 'HIMA-TI',
            'id_fakultas' => 2,
        ])->assertStatus(422);

        // Non-pembina pembina_id rejected
        $this->postJson('/api/admin/ormawa', [
            'nama_ormawa' => 'UKM Musik',
            'singkatan' => 'UKM-MUS',
            'id_fakultas' => 2,
            'pembina_id' => $this->adminRole->id,
        ])->assertStatus(422);

        // Create proposal tied to ormawa to verify DELETE does not cascade delete it
        Proposal::create([
            'ormawa_id' => $ormawaId,
            'nim_pengaju' => '23001',
            'judul_kegiatan' => 'Seminar AI',
            'deskripsi' => 'Deskripsi',
            'tanggal_pelaksanaan' => '2026-12-30',
            'anggaran' => 1500000,
            'file_proposal_path' => 'proposals/test.pdf',
            'status' => 'submitted',
        ]);

        // Update
        $this->putJson("/api/admin/ormawa/{$ormawaId}", [
            'nama_ormawa' => 'HIMA Teknologi Informasi',
        ])->assertOk()->assertJsonPath('data.nama_ormawa', 'HIMA Teknologi Informasi');

        // Filter search & status
        $this->getJson('/api/admin/ormawa?search=Teknologi&is_active=true')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        // DELETE safely deactivates
        $this->deleteJson("/api/admin/ormawa/{$ormawaId}")
            ->assertOk()
            ->assertJsonPath('data.is_active', false);

        $this->assertDatabaseHas('ormawas', ['id' => $ormawaId, 'is_active' => 0]);
        $this->assertDatabaseHas('proposals', ['ormawa_id' => $ormawaId, 'judul_kegiatan' => 'Seminar AI']);

        // Deactivated ormawa hidden from /api/ormawas
        $this->getJson('/api/ormawas')->assertOk()->assertJsonCount(0, 'data');

        // Reactivate via PATCH status
        $this->patchJson("/api/admin/ormawa/{$ormawaId}/status", [
            'is_active' => true,
        ])->assertOk()->assertJsonPath('data.is_active', true);

        $this->getJson('/api/ormawas')->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_staff_roles_and_local_admin_crud(): void
    {
        Sanctum::actingAs($this->adminUser);

        $bem = Ormawa::create(['nama_ormawa' => 'BEM FT', 'singkatan' => 'BEM-FT', 'id_fakultas' => 2, 'is_active' => true]);
        $hima = Ormawa::create(['nama_ormawa' => 'HIMA TI', 'singkatan' => 'HIMA-TI', 'id_fakultas' => 2, 'is_active' => true]);

        // Reject admin role in /api/admin/staff-roles
        $this->postJson('/api/admin/staff-roles', [
            'id_penduduk' => 'adm_bad',
            'role' => 'admin',
        ])->assertStatus(422);

        // Create pembina with Ormawa mapping
        $pembinaResp = $this->postJson('/api/admin/staff-roles', [
            'id_penduduk' => 'dsn_100',
            'nama_cache' => 'Dr. Pembina Satu',
            'role' => 'pembina',
            'id_fakultas' => 2,
            'ormawa_ids' => [$bem->id, $hima->id],
        ])->assertStatus(201)->assertJsonCount(2, 'data.ormawas');

        $pembinaId = $pembinaResp->json('data.id');

        // Duplicate (id_penduduk, role) rejected
        $this->postJson('/api/admin/staff-roles', [
            'id_penduduk' => 'dsn_100',
            'role' => 'pembina',
        ])->assertStatus(422);

        // Update pembina mapping & deactivate
        $this->putJson("/api/admin/staff-roles/{$pembinaId}", [
            'ormawa_ids' => [$bem->id],
            'is_active' => false,
        ])->assertOk()
            ->assertJsonPath('data.is_active', false)
            ->assertJsonCount(1, 'data.ormawas');

        $this->assertNull($hima->fresh()->pembina_id);

        // GET staff-roles excludes admin shadow row
        $this->getJson('/api/admin/staff-roles')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        // Create dekan (requires id_fakultas)
        $this->postJson('/api/admin/staff-roles', [
            'id_penduduk' => 'dsn_dekan',
            'nama_cache' => 'Dekan FT',
            'role' => 'dekan',
        ])->assertStatus(422);

        $this->postJson('/api/admin/staff-roles', [
            'id_penduduk' => 'dsn_dekan',
            'nama_cache' => 'Dekan FT',
            'role' => 'dekan',
            'id_fakultas' => 2,
        ])->assertStatus(201);

        // Cannot edit admin role through /api/admin/staff-roles
        $this->putJson("/api/admin/staff-roles/{$this->adminRole->id}", [
            'is_active' => false,
        ])->assertStatus(422);

        // Local Admin CRUD
        $newAdminResp = $this->postJson('/api/admin/admins', [
            'name' => 'Admin Kedua',
            'username' => 'admin_dua',
            'email' => 'admin2@sipengko.test',
            'password' => 'rahasia123',
        ])->assertStatus(201)
            ->assertJsonMissingPath('data.password')
            ->assertJsonPath('data.username', 'admin_dua');

        $newAdminId = $newAdminResp->json('data.id');

        // New admin can login locally
        $this->postJson('/api/auth/login/admin', [
            'username' => 'admin_dua',
            'password' => 'rahasia123',
        ])->assertOk();

        // Update admin
        $this->putJson("/api/admin/admins/{$newAdminId}", [
            'name' => 'Admin Kedua Updated',
            'username' => 'admin_dua_new',
        ])->assertOk()->assertJsonPath('data.username', 'admin_dua_new');

        $this->assertDatabaseHas('staff_roles', [
            'id_penduduk' => 'admin_dua_new',
            'role' => 'admin',
            'nama_cache' => 'Admin Kedua Updated',
        ]);

        // Prevent self deletion & self deactivation
        $this->deleteJson("/api/admin/admins/{$this->adminUser->id}")->assertStatus(422);
        $this->putJson("/api/admin/admins/{$this->adminUser->id}", ['is_active' => false])->assertStatus(422);

        // Delete other admin succeeds
        $this->deleteJson("/api/admin/admins/{$newAdminId}")->assertOk();
        $this->assertDatabaseMissing('users', ['id' => $newAdminId]);
    }

    public function test_admin_proposal_monitoring_and_pdf_urls(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('proposals/prop1.pdf', '%PDF-1.4 proposal');
        Storage::disk('public')->put('disposisi_final/final1.pdf', '%PDF-1.4 final');

        Sanctum::actingAs($this->adminUser);

        $pembina = StaffRole::create([
            'id_penduduk' => 'p_mon',
            'nama_cache' => 'Pembina Monitor',
            'role' => 'pembina',
            'id_fakultas' => 2,
            'is_active' => true,
        ]);
        $dekan = StaffRole::create([
            'id_penduduk' => 'd_mon',
            'nama_cache' => 'Dekan Monitor',
            'role' => 'dekan',
            'id_fakultas' => 2,
            'is_active' => true,
        ]);
        $ormawaA = Ormawa::create(['nama_ormawa' => 'BEM FT', 'singkatan' => 'BEM-FT', 'id_fakultas' => 2, 'pembina_id' => $pembina->id, 'is_active' => true]);
        $ormawaB = Ormawa::create(['nama_ormawa' => 'HIMATRO', 'singkatan' => 'HIMATRO', 'id_fakultas' => 2, 'pembina_id' => $pembina->id, 'is_active' => true]);

        $prop1 = Proposal::create([
            'ormawa_id' => $ormawaA->id,
            'nim_pengaju' => '23001',
            'judul_kegiatan' => 'Lomba Robotika Nasional',
            'deskripsi' => 'Deskripsi 1',
            'tanggal_pelaksanaan' => '2026-12-30',
            'anggaran' => 5000000,
            'file_proposal_path' => 'proposals/prop1.pdf',
            'file_final_path' => 'disposisi_final/final1.pdf',
            'status' => 'approved_dekan',
        ]);

        Proposal::create([
            'ormawa_id' => $ormawaB->id,
            'nim_pengaju' => '23002',
            'judul_kegiatan' => 'Workshop IoT',
            'deskripsi' => 'Deskripsi 2',
            'tanggal_pelaksanaan' => '2026-12-31',
            'anggaran' => 2000000,
            'file_proposal_path' => 'proposals/prop1.pdf',
            'status' => 'submitted',
        ]);

        ApprovalLog::create([
            'proposal_id' => $prop1->id,
            'actor_id' => $pembina->id,
            'tahap' => 'pembina',
            'aksi' => 'approved',
            'catatan' => 'Layak lanjut ke Dekan.',
        ]);
        ApprovalLog::create([
            'proposal_id' => $prop1->id,
            'actor_id' => $dekan->id,
            'tahap' => 'dekan',
            'aksi' => 'approved',
            'catatan' => 'Disetujui dengan disposisi final.',
        ]);

        // List all
        $this->getJson('/api/admin/proposals')->assertOk()->assertJsonCount(2, 'data');

        // Filter by status
        $this->getJson('/api/admin/proposals?status=approved_dekan')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        // Invalid status rejected
        $this->getJson('/api/admin/proposals?status=unknown_status')->assertStatus(422);

        // Filter by ormawa_id & search
        $this->getJson("/api/admin/proposals?ormawa_id={$ormawaB->id}&search=IoT")
            ->assertOk()
            ->assertJsonCount(1, 'data');

        // Detail endpoint includes approval logs + actors + URLs
        $detail = $this->getJson("/api/admin/proposals/{$prop1->id}")
            ->assertOk()
            ->assertJsonPath('data.file_proposal_url', '/storage/proposals/prop1.pdf')
            ->assertJsonPath('data.file_final_url', '/storage/disposisi_final/final1.pdf')
            ->assertJsonCount(2, 'data.approval_logs')
            ->assertJsonPath('data.approval_logs.0.actor.nama_cache', 'Pembina Monitor')
            ->assertJsonPath('data.approval_logs.1.actor.nama_cache', 'Dekan Monitor');

        $this->assertNotNull($detail->json('data.file_proposal_preview_url'));
        $this->assertNotNull($detail->json('data.file_final_download_url'));

        // Stream preview & download
        $this->get("/api/admin/proposals/{$prop1->id}/file/proposal")
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->get("/api/admin/proposals/{$prop1->id}/file/final?download=1")
            ->assertOk();

        $this->getJson("/api/admin/proposals/{$prop1->id}/file/invalid")
            ->assertStatus(404);
    }

    public function test_admin_sk_pdf_preview_download_and_missing_file_handling(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('sk_pengurus/ada.pdf', '%PDF-1.4 sk');

        $ormawa = Ormawa::create(['nama_ormawa' => 'BEM FT', 'singkatan' => 'BEM-FT', 'id_fakultas' => 2, 'is_active' => true]);

        $skAda = \App\Models\SkVerification::create([
            'nim' => '2321300001',
            'ormawa_id' => $ormawa->id,
            'file_sk_path' => 'sk_pengurus/ada.pdf',
            'periode' => '2025/2026',
            'status' => 'pending',
        ]);
        $skHilang = \App\Models\SkVerification::create([
            'nim' => '2321500098',
            'ormawa_id' => $ormawa->id,
            'file_sk_path' => 'sk_pengurus/hilang.pdf',
            'periode' => '2025/2026',
            'status' => 'approved',
        ]);

        // Non-admin ditolak
        $mhs = User::create([
            'identifier' => '2321300001',
            'user_type' => 'mahasiswa',
            'role' => 'mahasiswa',
            'name' => 'Mahasiswa',
            'email' => '2321300001@sipengko.local',
        ]);
        Sanctum::actingAs($mhs);
        $this->getJson("/api/admin/sk/{$skAda->id}/file")->assertStatus(403);

        Sanctum::actingAs($this->adminUser);

        // Daftar SK memuat penanda ketersediaan berkas fisik dan nama mahasiswa
        $list = $this->getJson('/api/admin/sk')->assertOk()->json('data');
        $byId = collect($list)->keyBy('id');
        $this->assertSame('Mahasiswa', $byId[$skAda->id]['nama_mahasiswa']);
        $this->assertSame('Mahasiswa', $byId[$skAda->id]['mahasiswa']['name']);
        $this->assertArrayNotHasKey('email', $byId[$skAda->id]['mahasiswa']);
        $this->assertArrayNotHasKey('password', $byId[$skAda->id]['mahasiswa']);
        $this->assertNull($byId[$skHilang->id]['nama_mahasiswa']);
        $this->assertTrue($byId[$skAda->id]['file_sk_available']);
        $this->assertNotNull($byId[$skAda->id]['file_sk_preview_url']);
        $this->assertFalse($byId[$skHilang->id]['file_sk_available']);
        $this->assertNull($byId[$skHilang->id]['file_sk_preview_url']);

        // Preview inline & unduh untuk berkas yang ada
        $this->get("/api/admin/sk/{$skAda->id}/file")
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
        $this->get("/api/admin/sk/{$skAda->id}/file?download=1")->assertOk();

        // Berkas yang hilang: 404 JSON dengan pesan jelas (bukan halaman error mentah)
        $this->getJson("/api/admin/sk/{$skHilang->id}/file")
            ->assertStatus(404)
            ->assertJsonPath('success', false);

        // Rute publik /storage: ada => 200, hilang/traversal => 404
        $this->get('/storage/sk_pengurus/ada.pdf')->assertOk();
        $this->get('/storage/sk_pengurus/hilang.pdf')->assertStatus(404);
        $this->get('/storage/sk_pengurus/..%2F..%2F.env')->assertStatus(404);

        // Proposal: penanda ketersediaan berkas
        Storage::disk('public')->put('proposals/ada.pdf', '%PDF-1.4 proposal');
        $prop = Proposal::create([
            'ormawa_id' => $ormawa->id,
            'nim_pengaju' => '23001',
            'judul_kegiatan' => 'Seminar',
            'deskripsi' => 'Deskripsi',
            'tanggal_pelaksanaan' => '2026-12-30',
            'anggaran' => 1000000,
            'file_proposal_path' => 'proposals/ada.pdf',
            'file_final_path' => 'disposisi_final/hilang.pdf',
            'status' => 'approved_dekan',
        ]);

        $this->getJson("/api/admin/proposals/{$prop->id}")
            ->assertOk()
            ->assertJsonPath('data.file_proposal_available', true)
            ->assertJsonPath('data.file_final_available', false);

        $this->getJson("/api/admin/proposals/{$prop->id}/file/final")
            ->assertStatus(404)
            ->assertJsonPath('success', false);
    }
}
