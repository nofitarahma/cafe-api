<?php

use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

$menuData = [
    'name' => 'Kopi Susu',
    'description' => 'Kopi susu enak',
    'price' => 15000,
    'category' => 'Minuman',
    'is_available' => true,
];

test('dapat mengambil semua menu', function () use (&$menuData) {
    Menu::create($menuData);
    Menu::create([...$menuData, 'name' => 'Teh Manis']);
    Menu::create([...$menuData, 'name' => 'Jus Alpukat']);

    $this->getJson('/api/v1/menu')
        ->assertStatus(200)
        ->assertJsonFragment(['message' => 'Berhasil mengambil data menu']);
});

test('dapat membuat menu baru', function () use (&$menuData) {
    $this->postJson('/api/v1/menu', $menuData)
        ->assertStatus(201)
        ->assertJsonFragment(['message' => 'Menu berhasil ditambahkan', 'name' => 'Kopi Susu']);

    $this->assertDatabaseHas('menus', ['name' => 'Kopi Susu']);
});

test('validasi gagal saat membuat menu tanpa field wajib', function () {
    $this->postJson('/api/v1/menu', [])
        ->assertStatus(422);
});

test('dapat mengambil detail menu', function () use (&$menuData) {
    $menu = Menu::create($menuData);

    $this->getJson("/api/v1/menu/{$menu->id}")
        ->assertStatus(200)
        ->assertJsonFragment(['message' => 'Berhasil mengambil detail menu', 'name' => 'Kopi Susu']);
});

test('dapat mengupdate menu', function () use (&$menuData) {
    $menu = Menu::create($menuData);

    $this->putJson("/api/v1/menu/{$menu->id}", ['name' => 'Teh Manis'])
        ->assertStatus(200)
        ->assertJsonFragment(['message' => 'Menu berhasil diperbarui', 'name' => 'Teh Manis']);
});

test('dapat menghapus menu', function () use (&$menuData) {
    $menu = Menu::create($menuData);

    $this->deleteJson("/api/v1/menu/{$menu->id}")
        ->assertStatus(200)
        ->assertJsonFragment(['message' => 'Menu berhasil dihapus']);

    $this->assertDatabaseMissing('menus', ['id' => $menu->id]);
});
