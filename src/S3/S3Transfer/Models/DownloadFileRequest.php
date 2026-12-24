<?php

namespace Aws\S3\S3Transfer\Models;

use Aws\S3\S3Transfer\Utils\FileDownloadHandler;

final class DownloadFileRequest
{
    private readonly string $destination;

    /**
     * To decide whether an error should be raised
     * if the destination file exists.
     */
    private readonly bool $failsWhenDestinationExists;

    private readonly DownloadRequest $downloadRequest;

    public function __construct(
        string $destination,
        bool $failsWhenDestinationExists,
        DownloadRequest $downloadRequest
    ) {
        $this->destination = $destination;
        $this->failsWhenDestinationExists = $failsWhenDestinationExists;
        $this->downloadRequest = DownloadRequest::fromDownloadRequestAndDownloadHandler(
            $downloadRequest,
            new FileDownloadHandler(
                $destination,
                $failsWhenDestinationExists,
                $downloadRequest->getConfig()['resume_enabled'] ?? false
            )
        );
    }

    public function getDestination(): string
    {
        return $this->destination;
    }

    public function isFailsWhenDestinationExists(): bool
    {
        return $this->failsWhenDestinationExists;
    }

    public function getDownloadRequest(): DownloadRequest
    {
        return $this->downloadRequest;
    }
}
