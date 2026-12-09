<?php

use App\Support\YtDlpHelper;

test('it identifies youtube urls accurately', function () {
    expect(YtDlpHelper::isYouTubeUrl('https://www.youtube.com/watch?v=aqz-KE-bpKQ'))->toBeTrue()
        ->and(YtDlpHelper::isYouTubeUrl('https://youtu.be/aqz-KE-bpKQ'))->toBeTrue()
        ->and(YtDlpHelper::isYouTubeUrl('https://www.instagram.com/p/aye83DjauH/'))->toBeFalse()
        ->and(YtDlpHelper::isYouTubeUrl('https://www.reddit.com/r/videos/comments/abc/'))->toBeFalse()
        ->and(YtDlpHelper::isYouTubeUrl('https://www.facebook.com/watch/?v=123'))->toBeFalse();
});

test('it extracts descending resolutions for landscape and portrait formats', function () {
    $formats = [
        ['width' => 640, 'height' => 360],
        ['width' => 1280, 'height' => 720],
        ['width' => 720, 'height' => 1280],
        ['width' => 1080, 'height' => 1920],
        ['width' => 1920, 'height' => 1080],
        ['width' => 160, 'height' => 90],
    ];

    expect(YtDlpHelper::extractResolutions($formats))->toBe([1080, 720, 360]);
});
