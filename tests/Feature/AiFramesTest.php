<?php

namespace Tests\Feature;

use App\Services\Ai\FrameSequenceService;
use App\Services\Ai\LocalVideoService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class AiFramesTest extends TestCase
{
    public function test_video_is_sliced_into_desktop_and_mobile_frames(): void
    {
        $service = app(FrameSequenceService::class);
        if (! $service->available()) {
            $this->markTestSkipped('ffmpeg não está instalado neste ambiente.');
        }

        Storage::fake('public');
        $input = storage_path('app/ai-frame-test.mp4');
        File::ensureDirectoryExists(dirname($input));
        $this->makeVideo($input);

        try {
            $manifest = $service->slice($input, 'teste-frames', 160);

            $this->assertGreaterThanOrEqual(120, $manifest['total']);
            $this->assertStringContainsString('/storage/images/ai/frames/', $manifest['desktop']);
            $this->assertStringContainsString('{n}', $manifest['desktop']);
            $this->assertStringContainsString('{n}', $manifest['mobile']);
            $this->assertNotEmpty($manifest['poster']);
            Storage::disk('public')->assertExists(ltrim(str_replace('/storage/', '', $manifest['poster']), '/'));
        } finally {
            @unlink($input);
        }
    }

    public function test_local_ken_burns_video_is_created_from_an_image(): void
    {
        $service = app(LocalVideoService::class);
        if (! $service->available()) {
            $this->markTestSkipped('ffmpeg não está instalado neste ambiente.');
        }

        Storage::fake('public');
        $input = storage_path('app/ai-local-test.png');
        File::ensureDirectoryExists(dirname($input));

        $probe = new Process([
            app(FrameSequenceService::class)->binary(),
            '-y', '-f', 'lavfi', '-i', 'color=c=#224466:s=640x360', '-frames:v', '1', $input,
        ], base_path(), null, null, 60);
        $probe->run();
        $this->assertFileExists($input);

        try {
            $video = $service->create($input, 'teste-local', 3, 640, 360);
            $this->assertFileExists($video['absolute']);
            $this->assertGreaterThan(0, filesize($video['absolute']));
        } finally {
            @unlink($input);
            if (isset($video['absolute']) && is_file($video['absolute'])) {
                @unlink($video['absolute']);
            }
        }
    }

    protected function makeVideo(string $output): void
    {
        $process = new Process([
            app(FrameSequenceService::class)->binary(),
            '-y',
            '-f', 'lavfi',
            '-i', 'testsrc=size=640x360:rate=25',
            '-t', '2',
            '-pix_fmt', 'yuv420p',
            $output,
        ], base_path(), null, null, 120);
        $process->run();

        $this->assertFileExists($output, trim($process->getErrorOutput()));
    }
}
