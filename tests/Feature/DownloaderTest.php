<?php

test('it renders the downloader page successfully', function () {
    $response = $this->get(route('downloader.index'));

    $response->assertOk()
        ->assertSee('Download Any Video or Audio')
        ->assertSee('Media URL')
        ->assertSee('Custom Filename')
        ->assertSee('Video Resolution')
        ->assertSee('Audio Bitrate');
});

test('it validates required fields for download', function () {
    $response = $this->post(route('downloader.process'), []);

    $response->assertSessionHasErrors(['url', 'format']);
});

test('it validates url format', function () {
    $response = $this->post(route('downloader.process'), [
        'url' => 'not-a-valid-url',
        'format' => 'video',
    ]);

    $response->assertSessionHasErrors(['url']);
});

test('it validates allowed media formats', function () {
    $response = $this->post(route('downloader.process'), [
        'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        'format' => 'invalid-format',
    ]);

    $response->assertSessionHasErrors(['format']);
});

test('it validates allowed video resolutions', function () {
    $response = $this->post(route('downloader.process'), [
        'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        'format' => 'video',
        'resolution' => 'invalid-res',
    ]);

    $response->assertSessionHasErrors(['resolution']);
});

test('it validates allowed audio bitrates', function () {
    $response = $this->post(route('downloader.process'), [
        'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        'format' => 'audio',
        'bitrate' => 'invalid-bitrate',
    ]);

    $response->assertSessionHasErrors(['bitrate']);
});

test('it validates url for info endpoint', function () {
    $response = $this->postJson(route('downloader.info'), []);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['url']);
});
