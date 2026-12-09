<?php

namespace App\Actions\Media;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;

class ProcessPortfolioImageAction
{
    /**
     * @return array{image_path: string, thumb_path: string}
     */
    public function execute(UploadedFile $file, int $studentProfileId): array
    {
        $manager = ImageManager::gd();
        $uuid = (string) Str::uuid();

        $mainPath = "portfolios/{$studentProfileId}/{$uuid}.webp";
        $thumbPath = "portfolios/{$studentProfileId}/thumbs/{$uuid}.webp";

        $mainImage = $manager->read($file->getRealPath())
            ->scaleDown(width: 1200)
            ->toWebp(82);

        $thumbImage = $manager->read($file->getRealPath())
            ->scaleDown(width: 400)
            ->toWebp(78);

        Storage::disk('public')->put($mainPath, (string) $mainImage);
        Storage::disk('public')->put($thumbPath, (string) $thumbImage);

        return [
            'image_path' => $mainPath,
            'thumb_path' => $thumbPath,
        ];
    }

    public function processAvatar(UploadedFile $file, int $studentProfileId): string
    {
        $manager = ImageManager::gd();
        $uuid = (string) Str::uuid();
        $avatarPath = "avatars/{$studentProfileId}/{$uuid}.webp";

        $avatar = $manager->read($file->getRealPath())
            ->scaleDown(width: 400)
            ->toWebp(82);

        Storage::disk('public')->put($avatarPath, (string) $avatar);

        return $avatarPath;
    }
}
