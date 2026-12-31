<?php
namespace Aws\Test;

use GuzzleHttp\Psr7;
use Aws\PhpHash;
use Aws\HashingStream;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(HashingStream::class)]
class HashingStreamTest extends TestCase
{
    public function testCanCreateRollingMd5(): void
    {
        $source = Psr7\Utils::streamFor('foobar');
        $hash = new PhpHash('md5');
        (new HashingStream($source, $hash))->getContents();
        $this->assertSame(md5('foobar'), bin2hex($hash->complete()));
    }

    public function testCallbackTriggeredWhenComplete(): void
    {
        $source = Psr7\Utils::streamFor('foobar');
        $hash = new PhpHash('md5');
        $called = false;
        $stream = new HashingStream($source, $hash, function () use (&$called): void {
            $called = true;
        });
        $stream->getContents();
        $this->assertTrue($called);
    }

    public function testCallbackIsOnlyTriggeredOnceAfterEndOfStream(): void
    {
        $source = Psr7\Utils::streamFor('foobar');
        $hash = new PhpHash('md5');
        $callCount = 0;
        $calculatedHash = null;
        $stream = new HashingStream(
            $source,
            $hash,
            function ($result) use (&$callCount, &$calculatedHash): void {
                $callCount++;
                $calculatedHash = $result;
            }
        );

        $stream->getContents();
        $stream->read(1);
        $stream->read(1);

        $this->assertSame(1, $callCount);
        $this->assertSame(md5('foobar'), bin2hex($calculatedHash));
    }

    public function testSeekingToBeginningResetsCompletionState(): void
    {
        $source = Psr7\Utils::streamFor('foobar');
        $hash = new PhpHash('md5');
        $callCount = 0;
        $stream = new HashingStream(
            $source,
            $hash,
            function () use (&$callCount): void {
                $callCount++;
            }
        );

        $stream->getContents();
        $stream->rewind();
        $stream->getContents();

        $this->assertSame(2, $callCount);
    }

    public function testCompletionExceptionIsRethrown(): void
    {
        $source = Psr7\Utils::streamFor('foobar');
        $hash = new PhpHash('md5');
        $expectedException = new \RuntimeException('callback failed');
        $stream = new HashingStream(
            $source,
            $hash,
            function () use ($expectedException): void {
                throw $expectedException;
            }
        );

        foreach (['getContents', 'read'] as $method) {
            try {
                $method === 'read'
                    ? $stream->read(1)
                    : $stream->getContents();
                $this->fail('Expected the completion exception to be thrown');
            } catch (\RuntimeException $e) {
                $this->assertSame($expectedException, $e);
            }
        }
    }

    public function testCanOnlySeekToTheBeginning(): void
    {
        $source = Psr7\Utils::streamFor('foobar');
        $hash = new PhpHash('md5');
        $stream = new HashingStream($source, $hash);

        // Reading works fine
        $bytes = $stream->read(3);
        $this->assertSame('foo', $bytes);

        // Seeking to 0 is fine
        $stream->seek(0);
        $stream->getContents();
        $this->assertSame(md5('foobar'), bin2hex($hash->complete()));

        // Seeking arbitrarily is not fine
        $stream->seek(3);
    }
}
