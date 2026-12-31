<?php
namespace Aws\Test\S3Control;

use Aws\Endpoint\PartitionEndpointProvider;
use Aws\S3Control\S3ControlClient;
use GuzzleHttp\Promise;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\RequestInterface;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use GuzzleHttp\Promise\PromiseInterface;
use PHPUnit\Framework\Attributes\DataProvider;

#[CoversClass(S3ControlClient::class)]
class S3ControlClientTest extends TestCase
{
    use S3ControlTestingTrait;

    public function testAppliesS3ControlEndpointMiddleware(): void
    {
        // test applies the hostprefix trait for account id
        $handler = function (RequestInterface $req): PromiseInterface {
            $this->assertSame(
                '111222333444.s3-control.us-west-2.amazonaws.com',
                $req->getUri()->getHost()
            );
            return Promise\Create::promiseFor(new Response);
        };

        $client = $this->getTestClient([
            'http_handler' => $handler,
        ]);
        $client->deletePublicAccessBlock([
            'AccountId' => '111222333444',
        ]);
    }

    public static function storageLensEncryptionProvider(): array
    {
        return [
            'SSE-KMS' => [
                ['SSEKMS' => ['KeyId' => 'key-id']],
                '<Encryption><SSE-KMS><KeyId>key-id</KeyId></SSE-KMS></Encryption>',
            ],
            'SSE-S3' => [
                ['SSES3' => []],
                '<Encryption><SSE-S3/></Encryption>',
            ],
        ];
    }

    #[DataProvider('storageLensEncryptionProvider')]
    public function testSerializesEncryptionMemberLocationName(
        array $encryption,
        string $expected
    ): void {
        $body = null;
        $handler = function (RequestInterface $req) use (&$body) {
            $body = (string) $req->getBody();
            return Promise\Create::promiseFor(new Response);
        };

        $client = $this->getTestClient([
            'http_handler' => $handler,
            'credentials' => false,
        ]);
        $client->putStorageLensConfiguration([
            'ConfigId' => 'config-id',
            'AccountId' => '123456789012',
            'StorageLensConfiguration' => [
                'Id' => 'config-id',
                'AccountLevel' => ['BucketLevel' => []],
                'IsEnabled' => true,
                'DataExport' => [
                    'S3BucketDestination' => [
                        'Format' => 'CSV',
                        'OutputSchemaVersion' => 'V_1',
                        'AccountId' => '123456789012',
                        'Arn' => 'arn:aws:s3:::destination',
                        'Encryption' => $encryption,
                    ],
                ],
            ],
        ]);

        $this->assertStringContainsString($expected, $body);
        $this->assertStringNotContainsString('<SSEKMS>', $body);
        $this->assertStringNotContainsString('<SSES3', $body);
    }

    public function testParsesEncryptionMemberLocationName(): void
    {
        $body = '<?xml version="1.0" encoding="UTF-8"?>'
            . '<StorageLensConfiguration xmlns="http://awss3control.amazonaws.com/doc/2018-08-20/">'
            . '<Id>config-id</Id><AccountLevel><BucketLevel/></AccountLevel>'
            . '<DataExport><S3BucketDestination><Format>CSV</Format>'
            . '<OutputSchemaVersion>V_1</OutputSchemaVersion><AccountId>123456789012</AccountId>'
            . '<Arn>arn:aws:s3:::destination</Arn>'
            . '<Encryption><SSE-KMS><KeyId>key-id</KeyId></SSE-KMS></Encryption>'
            . '</S3BucketDestination></DataExport><IsEnabled>true</IsEnabled>'
            . '</StorageLensConfiguration>';
        $client = $this->getTestClient([
            'http_handler' => function () use ($body) {
                return Promise\Create::promiseFor(new Response(200, [], $body));
            },
            'credentials' => false,
        ]);

        $result = $client->getStorageLensConfiguration([
            'ConfigId' => 'config-id',
            'AccountId' => '123456789012',
        ]);

        $this->assertSame(
            ['SSEKMS' => ['KeyId' => 'key-id']],
            $result['StorageLensConfiguration']['DataExport']['S3BucketDestination']['Encryption']
        );
    }

    public function testDoesNotUseEndpointArnMiddlewareByDefault(): void
    {
        $client = $this->getTestClient([]);
        $list = $client->getHandlerList();
        $this->assertStringNotContainsString(
            's3control.endpoint_arn_middleware', $list->__toString()
        );
    }

    public function testLegacyEndpointProviderUsesEndpointArnMiddleware(): void
    {
        $client = $this->getTestClient(
            ['endpoint_provider' => PartitionEndpointProvider::defaultProvider()]
        );
        $list = $client->getHandlerList();
        $this->assertStringContainsString(
            's3control.endpoint_arn_middleware', $list->__toString()
        );
    }
}
