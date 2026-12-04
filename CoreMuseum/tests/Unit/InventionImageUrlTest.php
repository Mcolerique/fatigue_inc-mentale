<?php

use App\Models\Invention;
use Tests\TestCase;

uses(TestCase::class);

test('an uploaded image is served from the storage folder', function () {
    $invention = new Invention(['ref_image' => 'inventions/abc.png']);

    expect($invention->hasUploadedImage())->toBeTrue()
        ->and($invention->image_url)->toBe(asset('storage/inventions/abc.png'));
});

test('a seeder image is served from the img folder', function () {
    $invention = new Invention(['ref_image' => 'chaffy.png']);

    expect($invention->hasUploadedImage())->toBeFalse()
        ->and($invention->image_url)->toBe(asset('img/chaffy.png'));
});
