<?php

namespace Aws\S3\S3Transfer\Models;

use Aws\S3\S3Transfer\Progress\AbstractTransferListener;

final readonly class ResumeUploadRequest
{
    private ResumableUpload|string $resumableUpload;

    public function __construct(
        string|ResumableUpload $resumableUpload,
        private array $listeners = [],
        private ?AbstractTransferListener $progressTracker = null
    ) {
        $this->resumableUpload = $resumableUpload;
    }

    public function getResumableUpload(): string|ResumableUpload
    {
        return $this->resumableUpload;
    }

    public function getListeners(): array
    {
        return $this->listeners;
    }

    public function getProgressTracker(): ?AbstractTransferListener
    {
        return $this->progressTracker;
    }
}
