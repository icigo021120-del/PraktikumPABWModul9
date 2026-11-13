<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Peminjaman\Models\Peminjaman;

test('users can view books while admin pages remain restricted', function () {
    $user = User::factory()->create();
    $admin = User::factory()->admin()->create();

    $this->actingAs($user)
        ->get('/buku')
        ->assertOk();

    $this->actingAs($user)->get('/buku/create')->assertForbidden();
    $this->actingAs($user)->get('/admin/users')->assertForbidden();

    $this->actingAs($admin)->get('/buku/create')->assertOk();
});

test('admins can manage books and create users with assigned roles', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post('/buku', [
            'judul' => 'Dasar Pengarsipan Digital',
            'penulis' => 'Dina Rahma',
            'penerbit' => 'Pustaka Kampus',
            'tahun_terbit' => 2024,
            'stok' => 7,
        ])
        ->assertRedirect('/buku');

    $this->assertDatabaseHas('bukus', [
        'judul' => 'Dasar Pengarsipan Digital',
        'stok' => 7,
    ]);

    $this->actingAs($admin)
        ->post('/admin/users', [
            'name' => 'Anggota Baru',
            'email' => 'anggota-baru@example.test',
            'role' => 'user',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])
        ->assertRedirect('/admin/users');

    $this->assertDatabaseHas('users', [
        'email' => 'anggota-baru@example.test',
        'role' => 'user',
    ]);
});

test('admins cannot demote or delete their own account', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->patch("/admin/users/{$admin->id}", [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'user',
        ])
        ->assertSessionHasErrors('role');

    $this->actingAs($admin)
        ->delete("/admin/users/{$admin->id}")
        ->assertRedirect('/admin/users')
        ->assertSessionHas('error');

    $this->assertDatabaseHas('users', ['id' => $admin->id, 'role' => 'admin']);
});

test('peminjaman supports ajax validation, file replacement, and file cleanup', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $payload = [
        'nama_peminjam' => 'Anggota Uji',
        'judul_buku' => 'Pengantar Literasi Digital',
        'tanggal_pinjam' => '2026-11-10',
        'tanggal_kembali' => '2026-11-17',
        'status' => 'Dipinjam',
    ];

    $this->actingAs($user)
        ->postJson('/peminjaman', $payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors('bukti');

    $this->postJson('/peminjaman', [
        ...$payload,
        'bukti' => UploadedFile::fake()->create('terlalu-besar.pdf', 2049, 'application/pdf'),
    ])->assertUnprocessable()->assertJsonValidationErrors('bukti');

    $this->postJson('/peminjaman', [
        ...$payload,
        'bukti' => UploadedFile::fake()->create('format-salah.txt', 100, 'text/plain'),
    ])->assertUnprocessable()->assertJsonValidationErrors('bukti');

    $this->post('/peminjaman', [
        ...$payload,
        'bukti' => UploadedFile::fake()->create('bukti-awal.pdf', 100, 'application/pdf'),
    ], ['Accept' => 'application/json'])
        ->assertOk()
        ->assertJsonStructure(['success']);

    $peminjaman = Peminjaman::query()->firstOrFail();
    $oldPath = $peminjaman->bukti;
    Storage::disk('public')->assertExists($oldPath);

    $this->getJson('/peminjaman/data')
        ->assertOk()
        ->assertJsonPath('0.bukti', $oldPath)
        ->assertJsonPath('0.bukti_url', asset('storage/'.$oldPath));

    $this->post("/peminjaman/{$peminjaman->id}", [
        ...$payload,
        '_method' => 'PUT',
        'bukti' => UploadedFile::fake()->create('bukti-baru.pdf', 100, 'application/pdf'),
    ], ['Accept' => 'application/json'])->assertOk();

    $peminjaman->refresh();
    $newPath = $peminjaman->bukti;
    expect($newPath)->not->toBe($oldPath);
    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($newPath);

    $this->deleteJson("/peminjaman/{$peminjaman->id}")
        ->assertOk()
        ->assertJsonStructure(['success']);

    Storage::disk('public')->assertMissing($newPath);
});
