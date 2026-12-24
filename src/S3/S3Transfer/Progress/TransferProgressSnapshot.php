<?php

namespace Aws\S3\S3Transfer\Progress;

use Throwable;

final class TransferProgressSnapshot
{
    private readonly string $identifier;

    private readonly int $transferredBytes;

    private readonly int $totalBytes;

    private readonly array|null $response;

    private readonly Throwable|string|null $reason;

    public function __construct(
        string $identifier,
        int $transferredBytes,
        int $totalBytes,
        ?array $response = null,
        Throwable|string|null $reason = null,
    ) {
        $this->identifier = $identifier;
        $this->transferredBytes = $transferredBytes;
        $this->totalBytes = $totalBytes;
        $this->response = $response;
        $this->reason = $reason;
    }

    public function getIdentifier(): string
    {
        return $this->identifier;
    }

    public function getTransferredBytes(): int
    {
        return $this->transferredBytes;
    }

    public function getTotalBytes(): int
    {
        return $this->totalBytes;
    }

    public function getResponse(): array|null
    {
        return $this->response;
    }

    public function ratioTransferred(): float
    {
        if ($this->totalBytes === 0) {
            // Unable to calculate ratio
            return 0;
        }

        return $this->transferredBytes / $this->totalBytes;
    }

    public function getReason(): Throwable|string|null
    {
        return $this->reason;
    }

    public function toArray(): array
    {
        return [
            'identifier' => $this->identifier,
            'transferredBytes' => $this->transferredBytes,
            'totalBytes' => $this->totalBytes,
            'reason' => $this->reason,
            'response' => $this->response,
        ];
    }

    public function withResponse(array $response): TransferProgressSnapshot
    {
        return new self(
            $this->identifier,
            $this->transferredBytes,
            $this->totalBytes,
            $response,
        );
    }

    public static function fromArray(array $data): TransferProgressSnapshot
    {
        return new self(
            $data['identifier'] ?? null,
            $data['transferredBytes'] ?? 0,
            $data['totalBytes'] ?? 0,
            $data['response'] ?? null,
            $data['reason'] ?? null
        );
    }
}
