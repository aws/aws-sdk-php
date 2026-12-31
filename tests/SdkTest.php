<?php
namespace Aws\Test;

use Aws\AwsClientInterface;
use Aws\MultiRegionClient;
use Aws\S3\S3MultiRegionClient;
use Aws\Sdk;
use GuzzleHttp\TransportSharing;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Sdk::class)]
class SdkTest extends TestCase
{
    public function testEnsuresMissingMethodThrowsException(): void
    {
        $this->expectException(\BadMethodCallException::class);
        (new Sdk)->foo();
    }

    public function testHasMagicMethods(): void
    {
        $sdk = $this->getMockBuilder(Sdk::class)
            ->onlyMethods(['createClient'])
            ->getMock();
        $sdk->expects($this->once())
            ->method('createClient')
            ->with('Foo', ['bar' => 'baz']);
        $sdk->createFoo(['bar' => 'baz']);
    }

    public function testCreatesClients(): void
    {
        $this->assertInstanceOf(
            AwsClientInterface::class,
            (new Sdk)->createDynamoDb([
                'region'  => 'us-east-1',
                'version' => 'latest'
            ])
        );
    }

    public function testCreatesMultiRegionClients(): void
    {
        $multiregionS3 = (new Sdk)->createMultiRegionS3([
            'version' => 'latest',
        ]);

        $this->assertInstanceOf(AwsClientInterface::class, $multiregionS3);
        $this->assertInstanceOf(MultiRegionClient::class, $multiregionS3);
        $this->assertInstanceOf(S3MultiRegionClient::class, $multiregionS3);
    }

    public function testCreatesClientsWithAlias(): void
    {
        $this->assertInstanceOf(
            AwsClientInterface::class,
            (new Sdk)->createCloudWatch([
                'region'  => 'us-east-1',
                'version' => 'latest'
            ])
        );
    }

    public function testClonesWithExtraArgs(): void
    {
        $sdk = new Sdk([
            'version'  => 'latest',
            'endpoint' => 'https://foo',
            'region'   => 'us-east-1',
        ]);

        $this->assertSame(
            'us-east-1',
            $sdk->createDynamoDb()->getRegion()
        );

        $copy = $sdk->copy([
            'region' => 'eu-west-1',
        ]);

        $this->assertSame(
            'eu-west-1',
            $copy->createDynamoDb()->getRegion()
        );

        $this->assertSame(
            'https://foo',
            (string) $copy->createDynamoDb()->getEndpoint()
        );
    }

    public function testAppliesTransportSharingToSharedHttpHandler(): void
    {
        $sdk = new Sdk([
            'region' => 'us-east-1',
            'version' => 'latest',
            'transport_sharing' => 'persistent_prefer',
        ]);

        $this->assertInstanceOf(
            AwsClientInterface::class,
            $sdk->createDynamoDb()
        );
    }

    public function testSdkConsumesTransportSharingWhenCreatingSharedHandler(): void
    {
        if (!class_exists(TransportSharing::class)) {
            $this->markTestSkipped('Transport sharing requires Guzzle 7.11+.');
        }

        $sdk = new Sdk([
            'region' => 'us-east-1',
            'version' => 'latest',
            'transport_sharing' => 'handler_prefer',
        ]);
        $client = $sdk->createDynamoDb();

        $this->assertNull($client->getConfig('transport_sharing'));
    }
}
