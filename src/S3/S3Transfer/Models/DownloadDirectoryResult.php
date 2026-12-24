<?php

namespace Aws\S3\S3Transfer\Models;

use Throwable;

final readonly class DownloadDirectoryResult
{
    private int $objectsDownloaded;

    private int $objectsFailed;

    private ?\Throwable $reason;

    public function __construct(
        int $objectsDownloaded,
        int $objectsFailed,
        ?Throwable $reason = null
    ) {
        $this->objectsDownloaded = $objectsDownloaded;
        $this->objectsFailed = $objectsFailed;
        $this->reason = $reason;
    }

    public function getObjectsDownloaded(): int
    {
        return $this->objectsDownloaded;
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
            "DownloadDirectoryResult: %d objects downloaded, %d objects failed",
            $this->objectsDownloaded,
            $this->objectsFailed
        );
    }
}
