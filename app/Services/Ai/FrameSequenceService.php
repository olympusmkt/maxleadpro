<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\Process;

/**
 * Fatiamento de vídeo em frames para rolagem cinematográfica.
 *
 * Implementa o contrato da skill site-cinematografico (Etapa 4):
 * 120–180 frames, desktop 1920 px, mobile 960 px, WebP com fallback JPG,
 * gerando um manifesto com padrões {n} consumidos pelo template.
 */
class FrameSequenceService
{
    public function binary(): string
    {
        return (string) config('services.ai_media.ffmpeg', 'ffmpeg');
    }

    public function available(): bool
    {
        try {
            $process = new Process([$this->binary(), '-version'], base_path(), null, null, 10);
            $process->run();

            return $process->isSuccessful();
        } catch (\Throwable $e) {
            return false;
        }
    }

    protected function supportsWebp(): bool
    {
        try {
            $process = new Process([$this->binary(), '-hide_banner', '-encoders'], base_path(), null, null, 10);
            $process->run();

            return str_contains($process->getOutput().$process->getErrorOutput(), 'libwebp');
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Fatiar um vídeo local em frames desktop/mobile.
     *
     * @return array{total:int,desktop:string,mobile:string,poster:string,ext:string,width:int,height:int,duration:float,fps:float,manifest_url:string}
     */
    public function slice(string $videoAbsolutePath, string $slug, ?int $targetFrames = null): array
    {
        if (! is_file($videoAbsolutePath)) {
            throw new RuntimeException('Vídeo não encontrado para fatiar: '.$videoAbsolutePath);
        }
        if (! $this->available()) {
            throw new RuntimeException('ffmpeg não está instalado no container. Adicione o pacote ffmpeg ao Dockerfile.');
        }

        $slot = Str::slug($slug ?: 'video').'-'.Str::lower(Str::random(6));
        $baseRelative = 'images/ai/frames/'.$slot;
        $desktopRelative = $baseRelative.'/desktop';
        $mobileRelative = $baseRelative.'/mobile';

        $desktopAbsolute = Storage::disk('public')->path($desktopRelative);
        $mobileAbsolute = Storage::disk('public')->path($mobileRelative);
        File::ensureDirectoryExists($desktopAbsolute);
        File::ensureDirectoryExists($mobileAbsolute);

        $duration = $this->duration($videoAbsolutePath);
        $targetFrames = max(120, min(180, (int) ($targetFrames ?: config('services.ai_media.frame_count', 160))));
        $fps = $duration > 0 ? max(1.0, $targetFrames / $duration) : 20.0;

        $ext = $this->supportsWebp() ? 'webp' : 'jpg';

        $this->extract($videoAbsolutePath, $desktopAbsolute, 'scale=1920:-2', $fps, $ext);
        $this->extract($videoAbsolutePath, $mobileAbsolute, 'scale=-2:960', $fps, $ext);

        $total = count(glob($desktopAbsolute.'/f_*.'.$ext) ?: []);
        if ($total === 0) {
            throw new RuntimeException('O ffmpeg não gerou frames. Verifique o vídeo de entrada.');
        }

        // Poster = primeiro frame desktop.
        $posterSource = $desktopAbsolute.'/f_0001.'.$ext;
        $posterRelative = $desktopRelative.'/poster.'.$ext;
        if (is_file($posterSource)) {
            File::copy($posterSource, Storage::disk('public')->path($posterRelative));
        }

        $manifest = [
            'total' => $total,
            'desktop' => '/storage/'.$desktopRelative.'/f_{n}.'.$ext,
            'mobile' => '/storage/'.$mobileRelative.'/f_{n}.'.$ext,
            'poster' => '/storage/'.$posterRelative,
            'ext' => $ext,
            'width' => 1920,
            'height' => 1080,
            'duration' => round($duration, 2),
            'fps' => round($fps, 2),
        ];

        $manifestRelative = $baseRelative.'/frames.json';
        Storage::disk('public')->put($manifestRelative, json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        $manifest['manifest_url'] = '/storage/'.$manifestRelative;

        return $manifest;
    }

    protected function extract(string $video, string $outputDir, string $scale, float $fps, string $ext): void
    {
        $pattern = rtrim($outputDir, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.'f_%04d.'.$ext;

        $args = [
            $this->binary(),
            '-y',
            '-i', $video,
            '-vf', 'fps='.number_format($fps, 4, '.', '').','.$scale,
            '-start_number', '1',
        ];

        if ($ext === 'webp') {
            $args = array_merge($args, ['-c:v', 'libwebp', '-quality', '75', '-compression_level', '0']);
        } else {
            $args = array_merge($args, ['-q:v', '3']);
        }

        $args[] = $pattern;

        $process = new Process($args, base_path(), null, null, 600);
        $process->run();

        if (! $process->isSuccessful()) {
            throw new RuntimeException('Falha ao fatiar vídeo: '.Str::limit(trim($process->getErrorOutput()), 600));
        }
    }

    protected function duration(string $video): float
    {
        $ffprobe = (string) config('services.ai_media.ffprobe', 'ffprobe');

        try {
            $process = new Process([
                $ffprobe,
                '-v', 'error',
                '-show_entries', 'format=duration',
                '-of', 'default=noprint_wrappers=1:nokey=1',
                $video,
            ], base_path(), null, null, 30);
            $process->run();

            return max(0.1, (float) trim($process->getOutput()));
        } catch (\Throwable $e) {
            return 5.0;
        }
    }
}
