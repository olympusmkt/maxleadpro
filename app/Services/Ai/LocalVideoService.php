<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\Process;

/**
 * Gera um vídeo cinematográfico local (Ken Burns) a partir de uma imagem.
 * Não usa API nem créditos; é o "vídeo padrão" do perfil econômico.
 */
class LocalVideoService
{
    public function __construct(protected FrameSequenceService $frames) {}

    public function available(): bool
    {
        return $this->frames->available();
    }

    /**
     * @return array{path:string,absolute:string,width:int,height:int,duration:int}
     */
    public function create(string $imageUrlOrPath, string $slug, int $duration = 5, int $width = 1920, int $height = 1080): array
    {
        if (! $this->available()) {
            throw new RuntimeException('ffmpeg não está instalado no container.');
        }

        $input = $this->localPath($imageUrlOrPath);
        if (! is_file($input)) {
            throw new RuntimeException('Imagem de origem não encontrada para o vídeo local: '.$imageUrlOrPath);
        }

        $width = $width - ($width % 2);
        $height = $height - ($height % 2);
        $duration = max(3, min(8, $duration));
        $fps = 25;
        $frames = $duration * $fps;

        $slot = Str::slug($slug ?: 'video').'-'.Str::lower(Str::random(6));
        $relative = 'images/ai/videos/'.date('Y/m').'/'.$slot.'.mp4';
        $absolute = Storage::disk('public')->path($relative);
        \Illuminate\Support\Facades\File::ensureDirectoryExists(dirname($absolute));

        // Cobre 16:9, depois zoom lento de 1.00 → 1.18 no centro.
        $filter = sprintf(
            'scale=%d:%d:force_original_aspect_ratio=increase,crop=%d:%d,zoompan=z=\'min(zoom+0.0008,1.18)\':x=\'iw/2-(iw/zoom/2)\':y=\'ih/2-(ih/zoom/2)\':d=%d:s=%dx%d:fps=%d,format=yuv420p',
            $width * 2,
            $height * 2,
            $width * 2,
            $height * 2,
            $frames,
            $width,
            $height,
            $fps
        );

        $process = new Process([
            $this->frames->binary(),
            '-y',
            '-loop', '1',
            '-i', $input,
            '-vf', $filter,
            '-t', (string) $duration,
            '-c:v', 'libx264',
            '-preset', 'veryfast',
            '-crf', '21',
            '-movflags', '+faststart',
            '-an',
            $absolute,
        ], base_path(), null, null, 600);

        $process->run();

        if (! $process->isSuccessful() || ! is_file($absolute)) {
            throw new RuntimeException('Falha ao gerar o vídeo local: '.Str::limit(trim($process->getErrorOutput()), 600));
        }

        return [
            'path' => $relative,
            'absolute' => $absolute,
            'width' => $width,
            'height' => $height,
            'duration' => $duration,
        ];
    }

    protected function localPath(string $urlOrPath): string
    {
        $value = trim($urlOrPath);

        if (str_starts_with($value, '/storage/')) {
            return Storage::disk('public')->path(Str::after($value, '/storage/'));
        }

        if (str_starts_with($value, '/')) {
            $public = public_path(ltrim($value, '/'));

            return is_file($public) ? $public : $value;
        }

        if (filter_var($value, FILTER_VALIDATE_URL)) {
            $bytes = @file_get_contents($value);
            if ($bytes === false) {
                throw new RuntimeException('Não foi possível baixar a imagem para o vídeo local.');
            }
            $tmp = tempnam(sys_get_temp_dir(), 'cine').'.jpg';
            file_put_contents($tmp, $bytes);

            return $tmp;
        }

        return $value;
    }
}
