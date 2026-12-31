<?php

namespace Aws\Test\S3\S3Transfer\Progress;

use Aws\S3\S3Transfer\Progress\TransferProgressSnapshot;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(TransferProgressSnapshot::class)]
final class TransferProgressSnapshotTest extends TestCase
{
    public function testInitialization(): void
    {
        $snapshot = new TransferProgressSnapshot(
            'FooObject',
            0,
            10,
            ['Foo' => 'Bar']
        );

        $this->assertSame('FooObject', $snapshot->getIdentifier());
        $this->assertSame(0, $snapshot->getTransferredBytes());
        $this->assertSame(10, $snapshot->getTotalBytes());
        $this->assertEquals(['Foo' => 'Bar'], $snapshot->getResponse());
    }

    #[DataProvider('ratioTransferredProvider')]
    public function testRatioTransferred(
        int $transferredBytes,
        int $totalBytes,
        float $expectedRatio
    ): void
    {
        $snapshot = new TransferProgressSnapshot(
            'FooObject',
            $transferredBytes,
            $totalBytes
        );
        $this->assertSame($expectedRatio, $snapshot->ratioTransferred());
    }

    public static function ratioTransferredProvider(): array
    {
        return [
            'ratio_1' => [
                'transferredBytes' => 10,
                'totalBytes' => 100,
                'expectedRatio' => 10 / 100,
            ],
            'ratio_2_transferred_bytes_zero' => [
                'transferredBytes' => 0,
                'totalBytes' => 100,
                'expectedRatio' => 0,
            ],
            'ratio_3_unknown_total_bytes' => [
                'transferredBytes' => 100,
                'totalBytes' => 0,
                'expectedRatio' => 0,
            ],
            'ratio_4' => [
                'transferredBytes' => 50,
                'totalBytes' => 256,
                'expectedRatio' => 50 / 256,
            ],
            'ratio_5' => [
                'transferredBytes' => 250,
                'totalBytes' => 256,
                'expectedRatio' => 250 / 256,
            ],
        ];
    }
}
