<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Interfaces\ImageInterface;
use Intervention\Image\Laravel\Facades\Image;
use RuntimeException;

class ProdutoImagemService
{
    public function store(UploadedFile $upload): array
    {
        $name = Str::uuid()->toString().'.jpg';
        $path = 'produtos/'.$name;
        $thumbnailPath = 'produtos/miniaturas/'.$name;
        $source = Image::read($upload->getPathname());

        try {
            $this->writeResized($source, $path, 1600);
            $this->writeResized($source, $thumbnailPath, 480);
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete([$path, $thumbnailPath]);
            throw $exception;
        }

        return ['caminho' => $path, 'miniatura_caminho' => $thumbnailPath];
    }

    public function delete(string ...$paths): void
    {
        Storage::disk('public')->delete($paths);
    }

    private function writeResized(ImageInterface $source, string $path, int $maxDimension): void
    {
        $contents = $source->scaleDown($maxDimension, $maxDimension)->toJpeg(quality: 86)->toString();

        if (! Storage::disk('public')->put($path, $contents)) {
            throw new RuntimeException('Não foi possível salvar a imagem do produto.');
        }
    }
}
