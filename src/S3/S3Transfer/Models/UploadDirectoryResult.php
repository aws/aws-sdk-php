<?php

namespace Aws\S3\S3Transfer\Models;

use Throwable;

final readonly class UploadDirectoryResult
{
    private int $objectsUploaded;

    private int $objectsFailed;

    private ?Throwable $reason;

    public function __construct(
        int $objectsUploaded,
        int $objectsFailed,
        ?Throwable $exception = null
    )
    {
        $this->objectsUploaded = $objectsUploaded;
        $this->objectsFailed = $objectsFailed;
        $this->reason = $exception;
    }

    public function getObjectsUploaded(): int
    {
        return $this->objectsUploaded;
    }

    public function getObjectsFailed(): int
    {
        return $this->objectsFailed;
    }

    public function getReason(): ?Throwable
    {
        return $this->reason;
    }

    public function __toString(): string
    {
        return sprintf(
            "UploadDirectoryResult: %d objects uploaded, %d objects failed",
            $this->objectsUploaded,
            $this->objectsFailed
        );
    }
}
