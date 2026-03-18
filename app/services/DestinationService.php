<?php

namespace App\Services;

use App\Models\Destination;
use Illuminate\Support\Str;

class DestinationService
{
    protected $imageService;
    protected $imageFolder = 'destinations';

    public function __construct(ImageUploadService $imageService)
    {
        $this->imageService = $imageService;
    }

    /**
     * Prepare destination data
     */
    public function prepareData(array $data, ?Destination $destination = null): array
    {
        $destinationData = [
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'description' => $data['description'],
            'short_description' => $data['short_description'] ?? null,
            'featured' => $data['featured'] ?? false,
            'active' => $data['active'] ?? true,
        ];

        // Handle order
        if (isset($data['order']) && !empty($data['order'])) {
            $destinationData['order'] = $data['order'];
        } elseif (!$destination) {
            $destinationData['order'] = Destination::max('order') + 1;
        }

        return $destinationData;
    }

    /**
     * Create new destination
     */
    public function create(array $data): Destination
    {
        $destinationData = $this->prepareData($data);

        // Handle image upload
        if (isset($data['image'])) {
            $destinationData['image'] = $this->imageService->upload(
                $data['image'], 
                $this->imageFolder
            );
        }

        return Destination::create($destinationData);
    }

    /**
     * Update existing destination
     */
    public function update(Destination $destination, array $data): Destination
    {
        $destinationData = $this->prepareData($data, $destination);

        // Handle image upload
        if (isset($data['image'])) {
            $destinationData['image'] = $this->imageService->upload(
                $data['image'],
                $this->imageFolder,
                $destination->image
            );
        }

        $destination->update($destinationData);
        return $destination->fresh();
    }

    /**
     * Delete destination with its image
     */
    public function delete(Destination $destination): bool
    {
        // Delete associated image
        if ($destination->image) {
            $this->imageService->delete($destination->image);
        }

        return $destination->delete();
    }
}