<?php

namespace Tests\Feature;

use App\Services\WebpConverter;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class WebpConverterTest extends TestCase
{
    public function test_色のメモが少し変な写真でも、WebPに変えられる(): void
    {
        $file = UploadedFile::fake()->image('x.png');
        $png = (string) file_get_contents($file->getRealPath());

        // 中身がおかしい「色のメモ」を、写真に入れる
        $memo = "iCCPx\0\0" . gzcompress(str_repeat("\0", 200)) . 'extra';
        $chunk = pack('N', strlen($memo) - 4) . $memo . pack('N', crc32($memo));
        file_put_contents($file->getRealPath(), substr($png, 0, 33) . $chunk . substr($png, 33));

        $this->assertStringContainsString('WEBP', (string) app(WebpConverter::class)->convert($file));
    }
}
