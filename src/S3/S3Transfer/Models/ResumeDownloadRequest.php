<?php

namespace Aws\S3\S3Transfer\Models;

use Aws\S3\S3Transfer\Progress\AbstractTransferListener;
use Aws\S3\S3Transfer\Utils\FileDownloadHandler;

final class ResumeDownloadRequest
{
    /** @var ResumableDownload|string */
    private ResumableDownload|string $resumableDownload;

    /** @var string */
    private string $downloadHandlerClass;

    /** @var array */
    private array $listeners;

    /** @var AbstractTransferListener|null */
    private ?AbstractTransferListener $progressTracker;

    public function __construct(
        string|ResumableDownload $resumableDownload,
        string $downloadHandlerClass = FileDownloadHandler::class,
        array $listeners = [],
        ?AbstractTransferListener $progressTracker = null
    ) {
        $this->resumableDownload = $resumableDownload;
        $this->downloadHandlerClass = $downloadHandlerClass;
        $this->listeners = $listeners;
        $this->progressTracker = $progressTracker;
    }

    public function getResumableDownload(): string|ResumableDownload
    {
        return $this->resumableDownload;
    }

    public function getDownloadHandlerClass(): string
    {
        return $this->downloadHandlerClass;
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
