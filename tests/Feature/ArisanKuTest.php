<?php

use App\Models\{ArisanGroup, Due, MemberProfile, User};
use App\Services\{DuesService, PaymentService};
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);
beforeEach(fn () => $this->seed());

it('melindungi dashboard dari tamu', fn () => $this->get('/')->assertRedirect('/login'));

it('dapat login dan menolak kata sandi salah', function () {
    $this->post('/login', ['login' => 'ketua@arisanku.test', 'password' => 'salah'])->assertSessionHasErrors('login');
    $this->post('/login', ['login' => 'ketua@arisanku.test', 'password' => 'password'])->assertRedirect('/');
});

it('mencegah anggota ganda dalam kelompok', function () {
    $group = ArisanGroup::first();
    $member = $group->members->first();
    try {
        $group->members()->attach($member->id, ['joined_at' => today(), 'participant_number' => 99, 'status' => 'active']);
    } catch (Throwable) {
        // Unique database constraint rejected the duplicate as expected.
    }
    expect($group->members()->whereKey($member->id)->count())->toBe(1);
});

it('generate tagihan tidak membuat duplikasi', function () {
    $group = ArisanGroup::first();
    $service = app(DuesService::class);
    expect($service->generate($group, '2027-01'))->toBeGreaterThan(0)
        ->and($service->generate($group, '2027-01'))->toBe(0);
});

it('verifikasi pembayaran melunasi tagihan', function () {
    $due = Due::where('status', 'unpaid')->first();
    $user = User::where('role', 'treasurer')->first();
    $service = app(PaymentService::class);
    $payment = $service->record($due, ['amount_paid' => $due->total, 'method' => 'Tunai']);
    $service->verify($payment, $user);
    expect($due->fresh()->status)->toBe('paid')->and($payment->fresh()->status)->toBe('verified');
});

it('api anggota tidak dapat melihat tagihan anggota lain', function () {
    $member = MemberProfile::first();
    $other = MemberProfile::whereKeyNot($member->id)->first();
    $token = $member->user->createToken('test')->plainTextToken;
    $this->withToken($token)->getJson('/api/v1/dues/'.$other->dues()->first()->id)->assertNotFound();
});

it('login api menghasilkan token', function () {
    $this->postJson('/api/v1/auth/login', ['login' => 'anggota@arisanku.test', 'password' => 'password'])
        ->assertOk()->assertJsonPath('success', true)->assertJsonStructure(['data' => ['token']]);
});

it('semua halaman admin utama dapat dibuka', function () {
    $this->actingAs(User::where('role', 'chairman')->first());
    foreach (['/', '/kelompok', '/anggota', '/iuran', '/pembayaran', '/jadwal', '/pengundian', '/pemenang', '/pengeluaran', '/laporan', '/pengumuman', '/pengaturan'] as $url) {
        $this->get($url)->assertOk();
    }
});
