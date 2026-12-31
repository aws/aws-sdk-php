<?php
namespace Aws\Test\Script;

use Aws;
use Aws\Script\Composer\Composer;
use Symfony\Component\Filesystem\Exception\IOException;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use Symfony\Component\Filesystem\Filesystem;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

#[CoversClass(Composer::class)]
class ComposerTest extends TestCase
{
    public static function invalidServiceNameProvider(): array
    {
        return [
            [['foo'], 'foo'],
            [['S3', 'foo'], 'foo'],
            [[''], ''],
            [['S3', ''], '']
        ];
    }

    #[DataProvider('invalidServiceNameProvider')]
    public function testListInvalidServiceName($serviceList, $invalidService): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(
            "'$invalidService' is not a valid AWS service namespace. Please check spelling and casing."
        );

        Composer::removeUnusedServices($this->getMockEvent($serviceList));
    }

    public function testNoListedServices(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(
            "There are no services listed. Did you intend to use this script?"
        );

        Composer::removeUnusedServices($this->getMockEvent([]));
    }

    public static function servicesToKeepProvider(): array
    {
        return [
            [['S3']],
            [['S3', 'Rds']],
            [['signer']],
            [['signer', 'kendra']],
            [['CloudFront', 'SageMaker']],
            [['DynamoDbStreams']]
        ];
    }

    #[DataProvider('servicesToKeepProvider')]
    public function testRemoveServices($servicesToKeep): void
    {
        $filesystem = new Filesystem();

        $tempDir = sys_get_temp_dir();
        $vendorDir = $tempDir . '/aws/aws-sdk-php';
        $clientPath = $vendorDir . '/src/';
        $modelPath = $clientPath . 'data/';

        $serviceList = composer::buildServiceMapping();

        foreach ($serviceList as $client => $data) {
            $clientDir = $clientPath . $client;
            $modelDir = $modelPath . $data;

            $filesystem->mkdir($clientDir);
            $filesystem->mkdir($modelDir);
        }
        $filesystem->mkdir( $clientPath . 'Api');

        $unsafeForDeletion = ['Kms', 'S3', 'SSO', 'SSOOIDC', 'Sts', 'Signin'];
        if (in_array('DynamoDbStreams', $servicesToKeep)) {
            $unsafeForDeletion[] = 'DynamoDb';
        }
        //offset to allow for values listed as unsafe and also to keep
        $servicesKept = count($servicesToKeep);
        $unsafeAndNotKept = count($unsafeForDeletion) - count(array_intersect($servicesToKeep, $unsafeForDeletion));
        $keptActual = $servicesKept + $unsafeAndNotKept;
        $servicesToRemove = (count($serviceList) - $keptActual);
        $message = 'Removed ' . $servicesToRemove . ' AWS services';

        Composer::removeUnusedServices(
            $this->getMockEvent($servicesToKeep, $tempDir, $message),
            $filesystem
        );

        $this->assertTrue($filesystem->exists($clientPath . 'Api'));
        foreach ($serviceList as $client => $data) {
            $clientDir = $clientPath . $client;
            $modelDir = $modelPath . $data;

            if (!in_array($client, $servicesToKeep) &&
                !in_array($client, $unsafeForDeletion)
            ) {
                $this->assertFalse($filesystem->exists([$clientDir, $modelDir]));
            } else {
                $this->assertTrue($filesystem->exists([$clientDir, $modelDir]));
            }
        }
    }

    #[DataProvider('retryProvider')]
    public function testRetriesOnException($success, $writeCalls): void
    {
        if (!$success) {
            $this->expectException(IOException::class);
            $this->expectExceptionMessage(
                'Removal failed after several attempts. Last error: Simulated Exception'
            );
        }
        $filesystem = $this->createMock(Filesystem::class);

        $calls = 0;
        $filesystem
            ->method('remove')
            ->willReturnCallback(function () use ($success, &$writeCalls, &$calls): bool {
                if ($success && $calls >= ($writeCalls - 1)) {
                    return true;
                }

                $calls++;

                throw new IOException('Simulated Exception');
            });
        $filesystem
            ->method('exists')
            ->willReturn(true);

        $tempDir = sys_get_temp_dir();
        $vendorDir = $tempDir . '/aws/aws-sdk-php';
        $clientPath = $vendorDir . '/src/';
        $modelPath = $clientPath . 'data/';

        $serviceList = composer::buildServiceMapping();

        foreach ($serviceList as $client => $data) {
            $clientDir = $clientPath . $client;
            $modelDir = $modelPath . $data;

            $filesystem->mkdir($clientDir);
            $filesystem->mkdir($modelDir);
            break; //one service directory is all that's needed
        }

        Composer::removeUnusedServices(
            $this->getMockEvent(
                ['S3'],
                $tempDir,
                null,
                $writeCalls
            ),
            $filesystem
        );
    }

    public static function retryProvider(): array
    {
        return [
            'success' => [true , 3],
            'failure' => [false, 2]
        ];
    }

    private function getMockEvent(
        array $servicesToKeep,
        $vendorDir = '',
        $message = null,
        $writeCalls = 0
    ) {
        $mockPackage = $this->createMock('Composer\Package\RootPackage');
        $mockPackage
            ->method('getExtra')
            ->willReturn(['aws/aws-sdk-php' => $servicesToKeep]);

        $mockConfig = $this->createMock('Composer\Config');
        $mockConfig
            ->method('get')
            ->willReturn($vendorDir);

        $mockComposer = $this->createMock('Composer\Composer');
        $mockComposer
            ->method('getPackage')
            ->willReturn($mockPackage);
        $mockComposer
            ->method('getConfig')
            ->willReturn($mockConfig);

        $mockEvent = $this->createMock('Composer\Script\Event');
        $mockEvent
            ->method('getComposer')
            ->willReturn($mockComposer);

        if ($message || $writeCalls) {
            $mockIO = $this->createMock('Composer\IO\ConsoleIO');
            if ($writeCalls) {
                $mockIO->expects($this->exactly($writeCalls))
                    ->method('write');
            } elseif($message) {
                $mockIO->expects($this->once())
                    ->method('write')
                    ->with($message);
            }
            $mockEvent
                ->method('getIO')
                ->willReturn($mockIO);
        }

        return $mockEvent;
    }
}
