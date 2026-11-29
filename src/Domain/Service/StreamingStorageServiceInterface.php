<?php

declare(strict_types=1);

namespace App\Domain\Service;

/**
 * ストリームからクラウドストレージへ保存を行うサービスインターフェース
 */
interface StreamingStorageServiceInterface
{
    /**
     * 指定されたバケットおよびオブジェクトパスにストリームの内容を保存します。
     *
     * @param resource $stream アップロードするストリーム
     */
    public function uploadStream(string $bucket, string $objectPath, mixed $stream): void;
}
