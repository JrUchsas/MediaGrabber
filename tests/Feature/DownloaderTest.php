<?php

use Illuminate\Support\Facades\Cache;

test('it renders the downloader page successfully', function () {
    $response = $this->get(route('downloader.index'));

    $response->assertOk()
        ->assertSee('Download Any Video or Audio')
        ->assertSee('Media URL')
        ->assertSee('Custom Filename')
        ->assertSee('Video Resolution')
        ->assertSee('Audio Bitrate')
        ->assertSee('Extra Media Utilities')
        ->assertSee('Recent Downloads')
        ->assertSee('Includes embedded HD Cover Art');
});

test('it validates required fields for download', function () {
    $response = $this->postJson(route('downloader.process'), []);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['url', 'format']);
});

test('it validates url format', function () {
    $response = $this->postJson(route('downloader.process'), [
        'url' => 'not-a-valid-url',
        'format' => 'video',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['url']);
});

test('it validates allowed media formats', function () {
    $response = $this->postJson(route('downloader.process'), [
        'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        'format' => 'invalid-format',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['format']);
});

test('it validates allowed video resolutions', function () {
    $response = $this->postJson(route('downloader.process'), [
        'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        'format' => 'video',
        'resolution' => 'invalid-res',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['resolution']);
});

test('it validates allowed audio bitrates', function () {
    $response = $this->postJson(route('downloader.process'), [
        'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        'format' => 'audio',
        'bitrate' => 'invalid-bitrate',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['bitrate']);
});

test('it validates url for info endpoint', function () {
    $response = $this->postJson(route('downloader.info'), []);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['url']);
});

test('it starts async download task and returns download_id', function () {
    $response = $this->postJson(route('downloader.process'), [
        'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        'format' => 'video',
        'resolution' => 'best',
    ]);

    $response->assertOk()
        ->assertJsonStructure(['success', 'download_id']);
});

test('it returns progress status for a download task', function () {
    $downloadId = 'test_progress_123';
    Cache::put("download_progress_{$downloadId}", [
        'stage' => 'downloading',
        'percent' => 50,
        'size' => '25.0MiB',
        'speed' => '5.2MiB/s',
        'text' => 'Downloading media stream (50%)...',
    ], 60);

    $response = $this->getJson(route('downloader.progress', ['downloadId' => $downloadId]));

    $response->assertOk()
        ->assertJson([
            'success' => true,
            'stage' => 'downloading',
            'percent' => 50,
            'speed' => '5.2MiB/s',
        ]);
});

test('it validates url for thumbnail download', function () {
    $response = $this->post(route('downloader.thumbnail'), []);

    $response->assertSessionHasErrors(['url']);
});

test('it validates required fields for subtitle download', function () {
    $response = $this->post(route('downloader.subtitles'), []);

    $response->assertSessionHasErrors(['url', 'lang', 'format']);
});

test('it validates subtitle format values', function () {
    $response = $this->post(route('downloader.subtitles'), [
        'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        'lang' => 'en',
        'format' => 'invalid_sub_format',
    ]);

    $response->assertSessionHasErrors(['format']);
});
