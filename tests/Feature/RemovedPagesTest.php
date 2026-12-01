<?php

test('halaman booking tempat, resep seduh, dan coffee catering sudah dihapus', function () {
    $this->get('/booking-tempat')->assertNotFound();
    $this->get('/booking')->assertNotFound();
    $this->get('/panduan-seduh')->assertNotFound();
    $this->get('/resep-seduh')->assertNotFound();
    $this->get('/coffee-catering')->assertNotFound();
    $this->get('/catering')->assertNotFound();

    $this->get('/en/booking')->assertNotFound();
    $this->get('/en/brew-guide')->assertNotFound();
    $this->get('/en/coffee-catering')->assertNotFound();
});

test('halaman beranda dan toko tetap berjalan normal setelah penghapusan', function () {
    $this->get('/')->assertSuccessful();
    $this->get('/shop')->assertSuccessful();
});
