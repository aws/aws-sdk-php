<?php
namespace Aws\Test\Signature;

use Aws\Signature\AnonymousSignature;
use Aws\Signature\DpopSignature;
use Aws\Signature\S3ExpressSignature;
use Aws\Signature\S3SignatureV4;
use Aws\Signature\SignatureInterface;
use Aws\Signature\SignatureProvider;
use Aws\Signature\SignatureV4;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(SignatureProvider::class)]
class SignatureProviderTest extends TestCase
{
    public static function versionProvider(): array
    {
        return [
            ['v4', SignatureV4::class, 'foo'],
            ['v4', S3SignatureV4::class, 's3'],
            ['v4', S3SignatureV4::class, 's3control'],
            ['v4', S3SignatureV4::class, 's3-object-lambda'],
            ['v4a', S3SignatureV4::class, 's3'],
            ['v4a', S3SignatureV4::class, 's3control'],
            ['v4a', S3SignatureV4::class, 's3-object-lambda'],
            ['v4a', SignatureV4::class, 'eventbridge'],
            ['v4a', SignatureV4::class, 'eventbridge'],
            ['v4a', SignatureV4::class, 'eventbridge'],
            ['v4-s3express', S3ExpressSignature::class, 's3express'],
            ['v4-unsigned-body', SignatureV4::class, 'foo'],
            ['anonymous', AnonymousSignature::class, 's3'],
            ['s3v4', S3SignatureV4::class, 's3-outposts'],
            ['dpop', DpopSignature::class, 'signin'],
        ];
    }

    #[DataProvider('versionProvider')]
    public function testCreatesSignatureFromVersionString($v, $type, $service): void
    {
        $fn = SignatureProvider::version();
        $result = $fn($v, $service, 'baz');
        $this->assertInstanceOf($type, $result);
    }

    public function testCanMemoizeSignatures(): void
    {
        $fn = SignatureProvider::version();
        $fn = SignatureProvider::memoize($fn);
        $a = $fn('v4', 'ec2', 'us-west-2');
        $this->assertSame($a, $fn('v4', 'ec2', 'us-west-2'));
        $this->assertNotSame($a, $fn('v4', 'ec2', 'us-east-1'));
    }

    public function testResolvesSignaturesSuccessfully(): void
    {
        $this->assertInstanceOf(
            SignatureInterface::class,
            SignatureProvider::resolve(
                SignatureProvider::version(),
                'v4',
                'ec2',
                'us-west-2'
            )
        );
    }

    public function testResolvesSignaturesWithException(): void
    {
        $this->expectException(\Aws\Exception\UnresolvedSignatureException::class);
        $fn = SignatureProvider::defaultProvider();
        SignatureProvider::resolve($fn, 'foooo', '', '');
    }
}
