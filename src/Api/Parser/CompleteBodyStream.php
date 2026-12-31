<?php
namespace Aws\Api\Parser;

use GuzzleHttp\Psr7\StreamDecoratorTrait;
use Psr\Http\Message\StreamInterface;

/**
 * Fails the read that finds a streamed response body ended before its declared
 * Content-Length, which PHP's HTTP streams report as a normal end of file.
 *
 * @internal
 */
final class CompleteBodyStream implements StreamInterface
{
    use StreamDecoratorTrait;

    private bool $failed = false;

    public function __construct(
        private StreamInterface $stream,
        private int $contentLength
    ) {
    }

    public function read($length): string
    {
        $data = $this->stream->read($length);

        if ($data === '' && $this->stream->eof()) {
            $this->failWhenCutShort();
        }

        return $data;
    }

    public function getContents(): string
    {
        // Unlike a loop of reads, the stream itself also returns a complete
        // body when the server keeps the connection open.
        $data = $this->stream->getContents();
        $this->failWhenCutShort();

        return $data;
    }

    public function eof(): bool
    {
        // Callers that stop at the end of the stream have to reach the read
        // that reports the missing bytes, but only once.
        return $this->stream->eof() && ($this->failed || !$this->isCutShort());
    }

    private function isCutShort(): bool
    {
        return $this->stream->tell() < $this->contentLength;
    }

    private function failWhenCutShort(): void
    {
        if ($this->isCutShort()) {
            $this->failed = true;
            throw new \RuntimeException(
                "The response body ended after {$this->stream->tell()} of"
                . " {$this->contentLength} bytes"
            );
        }
    }
}
