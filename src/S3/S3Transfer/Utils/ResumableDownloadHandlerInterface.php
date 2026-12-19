<?php

namespace Aws\S3\S3Transfer\Utils;

interface ResumableDownloadHandlerInterface
{
    public function getResumeFilePath(): string;

    public function getTemporaryFilePath(): string;

    public function getDestination(): string;

    public function getFixedPartSize(): int;
}
