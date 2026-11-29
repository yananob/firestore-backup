<?php

declare(strict_types=1);

namespace App\Infrastructure\Storage;

use App\Domain\Service\StorageServiceInterface;
use App\Domain\Service\StreamingStorageServiceInterface;
use Google\Cloud\Storage\StorageClient;

/**
 * Google Cloud Storage を利用したストレージサービス実装
 */
class GcsStorageService implements StorageServiceInterface, StreamingStorageServiceInterface
{
    private StorageClient $storageClient;

    public function __construct(?StorageClient $storageClient = null)
    {
        $this->storageClient = $storageClient ?? new StorageClient();
    }

    public function upload(string $bucket, string $objectPath, string $content): void
    {
        $bucketInstance = $this->storageClient->bucket($bucket);
        $cleanPath = ltrim($objectPath, '/');
        $bucketInstance->upload($content, [
            'name' => $cleanPath,
        ]);
    }

    /**
     * @param resource $stream
     */
    public function uploadStream(string $bucket, string $objectPath, mixed $stream): void
    {
        $bucketInstance = $this->storageClient->bucket($bucket);
        $cleanPath = ltrim($objectPath, '/');
        $bucketInstance->upload($stream, [
            'name' => $cleanPath,
        ]);
    }
}
