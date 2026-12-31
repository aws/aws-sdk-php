<?php
namespace Aws\Test\Arn;

use Aws\Arn\AccessPointArn;
use Aws\Arn\Arn;
use Aws\Arn\ArnParser;
use Aws\Arn\S3\AccessPointArn as S3AccessPointArn;
use Aws\Arn\S3\OutpostsAccessPointArn;
use Aws\Arn\S3\OutpostsBucketArn;
use Aws\Arn\S3\RegionalBucketArn;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(ArnParser::class)]
class ArnParserTest extends TestCase
{

    #[DataProvider('isArnCases')]
    public function testDeterminesShouldAttemptToParseAsArn(?string $string, bool $expected): void
    {
        $this->assertEquals($expected, ArnParser::isArn($string));
    }

    public static function isArnCases(): array
    {
        return [
            [
                'arn:aws:foo:us-west-2:123456789012:bar_type:baz_id',
                true
            ],
            [
                'arn:',
                true
            ],
            [
                'arn',
                false
            ],
            [
                'barn:aws:foo:us-west-2:123456789012:bar_type:baz_id',
                false
            ],
            [
                '',
                false
            ],
            [
                null,
                false
            ]
        ];
    }

    #[DataProvider('parsedArnCases')]
    public function testCorrectlyChoosesArnClass(string $string, $expected): void
    {
        $this->assertInstanceOf($expected, ArnParser::parse($string));
    }

    public static function parsedArnCases(): array
    {
        return [
            [
                'arn:aws:foo:us-west-2:123456789012:bar_type:baz-id',
                Arn::class
            ],
            [
                'arn:aws:foo:us-west-2:123456789012:accesspoint:baz-id',
                AccessPointArn::class
            ],
            [
                'arn:aws:s3:us-west-2:123456789012:accesspoint:baz-id',
                S3AccessPointArn::class
            ],
            [
                'arn:aws:s3-outposts:us-west-2:123456789012:outpost:op-01234567890123456:accesspoint:myaccesspoint',
                OutpostsAccessPointArn::class
            ],
            [
                'arn:aws:s3-outposts:us-west-2:123456789012:outpost:op-01234567890123456:bucket:mybucket',
                OutpostsBucketArn::class,
            ],
        ];
    }
}
