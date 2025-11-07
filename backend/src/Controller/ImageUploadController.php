<?php

namespace App\Controller;

use App\Util\ImageUploader;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ImageUploadController
{
    #[Route('/api/image/uploads', name: 'image_upload', methods: ['POST'])]
    public function imageUpload(Request $request, ImageUploader $imageUploader): Response
    {
        $file = $request->files->get('image');
        if (!$file) {
            return new JsonResponse(['message' => 'File not uploaded'], Response::HTTP_BAD_REQUEST);
        }

        try {
            $imagePath = $imageUploader->upload($file);
        }catch (\Exception $e){
            return new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }

        return new JsonResponse(['message' => 'Image uploaded successfully', 'imagePath' => $imagePath], Response::HTTP_CREATED);
    }

}
