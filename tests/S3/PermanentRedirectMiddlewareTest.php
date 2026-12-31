<?php
namespace Aws\Test\S3;

use Aws\Test\UsesServiceTrait;
use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use Aws\S3\PermanentRedirectMiddleware;

#[CoversClass(PermanentRedirectMiddleware::class)]
class PermanentRedirectMiddlewareTest extends TestCase
{
    use UsesServiceTrait;

    public function testThrowsSpecificException(): void
    {
        $this->expectExceptionMessage("Encountered a permanent redirect while requesting");
        $this->expectException(\Aws\S3\Exception\PermanentRedirectException::class);
        $s3 = $this->getTestClient('s3');
        $this->addMockResults($s3, [['@metadata' => ['statusCode' => 301]]]);
        $s3->getObject(['Bucket' => 'test', 'Key' => 'key']);
    }

    #[DoesNotPerformAssertions]
    public function testPassesThroughUntouched(): void
    {
        $s3 = $this->getTestClient('s3');
        $this->addMockResults($s3, [['@metadata' => ['statusCode' => 200]]]);
        $s3->getObject(['Bucket' => 'test', 'Key' => 'key']);
    }
}
