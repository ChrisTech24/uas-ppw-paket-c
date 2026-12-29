<?php

test('halaman utama mengarah ke daftar dokumen', function () {
    $this->get('/')->assertRedirect('/dokumen');
});
