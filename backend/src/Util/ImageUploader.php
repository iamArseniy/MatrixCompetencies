<?php

namespace App\Util;

use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\String\Slugger\SluggerInterface;

class ImageUploader
{
    public function __construct(
        private readonly string $targetDirectory,
        private readonly SluggerInterface $slugger
    ){
        if (!is_dir($this->targetDirectory)) {
            throw new \RuntimeException("Directory " . $this->targetDirectory . " does not exist");
        }
    }

    public function upload(UploadedFile $file): string
    {
        if ($file->getSize() > 2 * 1024 * 1024) {
            throw new \RuntimeException('File is too large');
        }

        if (!in_array($file->getMimeType(), ['image/jpeg', 'image/png'], true)) {
            throw new \RuntimeException('Invalid file type');
        }

        $original = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safe = $this->slugger->slug($original);
        $fileName = sprintf('%s-%s.%s', $safe, uniqid() ,$file->guessExtension());

        try {
            $file->move($this->targetDirectory, $fileName);
        } catch (\Throwable $e) {
            throw new \RuntimeException(sprintf(
                'Ошибка при сохранении в "%s\%s": %s',
                $this->targetDirectory,
                $fileName,
                $e->getMessage()
            ));
        }

        return 'https://arsenij_baranov.intern.shire.local/uploads/images/'.$fileName;
    }

}
