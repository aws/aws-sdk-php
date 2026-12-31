<?php
namespace Aws\Test\S3;

use Aws\Command;
use Aws\CommandInterface;
use Aws\Middleware;
use Aws\Result;
use Aws\S3\MultipartUploader;
use Aws\S3\ObjectCopier;
use Aws\S3\S3Client;
use Aws\Test\UsesServiceTrait;
use GuzzleHttp\Promise;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use GuzzleHttp\Promise\PromiseInterface;

#[CoversClass(ObjectCopier::class)]
class ObjectCopierTest extends TestCase
{
    use UsesServiceTrait;

    #[DataProvider('copyDataProvider')]
    public function testDoesCorrectOperation(
        array $mockedResults,
        array $options
    ): void {
        /** @var \Aws\S3\S3Client $client */
        $client = $this->getTestClient('S3');
        $this->addMockResults($client, $mockedResults);
        $result = (new ObjectCopier(
            $client,
            ['Bucket' => 'source-bucket', 'Key' => 'sourceKey'],
            ['Bucket' => 'bucket', 'Key' => 'key'],
            'private',
            $options
        ))->copy();
        $this->assertSame('https://bucket.s3.amazonaws.com/key', $result['ObjectURL']);
        $this->assertTrue($this->mockQueueEmpty());
    }

    #[DataProvider('copyWithPathStyleDataProvider')]
    public function testDoesCorrectOperationWithPathStyle(
        array $mockedResults,
        array $options
    ): void {
        /** @var \Aws\S3\S3Client $client */
        $client = $this->getTestClient('S3', [
            'use_path_style_endpoint' => true
        ]);
        $this->addMockResults($client, $mockedResults);
        $result = (new ObjectCopier(
            $client,
            ['Bucket' => 'sourceBucket', 'Key' => 'sourceKey'],
            ['Bucket' => 'bucket', 'Key' => 'key'],
            'private',
            $options
        ))->copy();
        $this->assertSame('https://s3.amazonaws.com/bucket/key', $result['ObjectURL']);
        $this->assertTrue($this->mockQueueEmpty());
    }

    #[DataProvider('copyDataProvider')]
    public function testDoesCorrectOperationWithAccessPointArn(
        array $mockedResults,
        array $options
    ): void {
        /** @var \Aws\S3\S3Client $client */
        $client = $this->getTestClient('S3', [
            'region' => 'us-west-2'
        ]);
        $client->getHandlerList()->appendSign(Middleware::tap(
            function (CommandInterface $cmd, RequestInterface $req): PromiseInterface {

                switch($cmd->getName()) {
                    case 'UploadPartCopy':
                    case 'CopyObject':
                        $this->assertSame(
                            'mydest-123456789012.s3-accesspoint.us-west-2.amazonaws.com',
                            $req->getUri()->getHost()
                        );
                        $this->assertSame('/destKey', $req->getUri()->getPath());
                        $this->assertEquals(
                            'arn:aws:s3:us-west-2:123456789012:accesspoint:mydest',
                            $cmd['Bucket']
                        );
                        $this->assertEquals(
                            'arn:aws:s3:us-west-2:123456789012:accesspoint:mysource/object/sourceKey',
                            $cmd['CopySource']
                        );
                        $this->assertEquals(
                                'arn:aws:s3:us-west-2:123456789012:accesspoint:mysource/object/sourceKey',
                                $req->getHeader('x-amz-copy-source')[0]
                        );
                        break;

                    case 'CreateMultipartUpload':
                    case 'CompleteMultipartUpload':
                        $this->assertSame(
                            'mydest-123456789012.s3-accesspoint.us-west-2.amazonaws.com',
                            $req->getUri()->getHost()
                        );
                        $this->assertSame('/destKey', $req->getUri()->getPath());
                        $this->assertEquals(
                            'arn:aws:s3:us-west-2:123456789012:accesspoint:mydest',
                            $cmd['Bucket']
                        );
                        break;

                    case 'HeadObject':
                        $this->assertSame(
                            'mysource-123456789012.s3-accesspoint.us-west-2.amazonaws.com',
                            $req->getUri()->getHost()
                        );
                        $this->assertSame('/sourceKey', $req->getUri()->getPath());
                        break;

                    default:
                        $this->fail('Unexpected command encountered.');

                }

                return Promise\Create::promiseFor(new Result([]));
            }
        ));
        $this->addMockResults($client, $mockedResults);
        (new ObjectCopier(
            $client,
            ['Bucket' => 'arn:aws:s3:us-west-2:123456789012:accesspoint:mysource', 'Key' => 'sourceKey'],
            ['Bucket' => 'arn:aws:s3:us-west-2:123456789012:accesspoint:mydest', 'Key' => 'destKey'],
            'private',
            $options
        ))->copy();
        $this->assertTrue($this->mockQueueEmpty());
    }

    #[DataProvider('copyDataProvider')]
    public function testDoesCorrectOperationAsynchronously(
        array $mockedResults,
        array $options
    ): void {
        /** @var \Aws\S3\S3Client $client */
        $client = $this->getTestClient('S3');
        $this->addMockResults($client, $mockedResults);
        $promise = (new ObjectCopier(
            $client,
            ['Bucket' => 'source-bucket', 'Key' => 'sourceKey'],
            ['Bucket' => 'bucket', 'Key' => 'key'],
            'private',
            $options
        ))->promise();
        $this->assertFalse($this->mockQueueEmpty());
        $result = $promise->wait();
        $this->assertSame('https://bucket.s3.amazonaws.com/key', $result['ObjectURL']);
        $this->assertTrue($this->mockQueueEmpty());
    }

    #[DataProvider('copyWithPathStyleDataProvider')]
    public function testDoesCorrectOperationAsynchronouslyWithPathStyle(
        array $mockedResults,
        array $options
    ): void {
        /** @var \Aws\S3\S3Client $client */
        $client = $this->getTestClient('S3', [
            'use_path_style_endpoint' => true
        ]);
        $this->addMockResults($client, $mockedResults);
        $promise = (new ObjectCopier(
            $client,
            ['Bucket' => 'sourceBucket', 'Key' => 'sourceKey'],
            ['Bucket' => 'bucket', 'Key' => 'key'],
            'private',
            $options
        ))->promise();
        $this->assertFalse($this->mockQueueEmpty());
        $result = $promise->wait();
        $this->assertSame('https://s3.amazonaws.com/bucket/key', $result['ObjectURL']);
        $this->assertTrue($this->mockQueueEmpty());
    }

    private static function getSmallPutObjectMockResult(): array
    {
        $smallHeadObject = new Result(['ContentLength' => 1024 * 1024 * 6]);
        $putObject = new Result();

        return [$smallHeadObject, $putObject];
    }

    private static function getMultipartMockResults($key = 'key'): array
    {
        $smallHeadObject = new Result(['ContentLength' => 1024 * 1024 * 6]);
        $partCount = ceil($smallHeadObject['ContentLength'] / MultipartUploader::PART_MIN_SIZE);
        $initiate = new Result(['UploadId' => 'foo']);
        $putPart = new Result(['ETag' => 'bar']);
        $complete = new Result(['Location' => 'https://bucket.s3.amazonaws.com/'.$key]);

        return array_merge(
            [$smallHeadObject, $initiate],
            array_fill(0, $partCount, $putPart),
            [$complete]
        );
    }

    public static function copyDataProvider(): array
    {
        return [
            [
                self::getSmallPutObjectMockResult(),
                []
            ],
            [
                self::getMultipartMockResults(),
                ['mup_threshold' => MultipartUploader::PART_MIN_SIZE]
            ],
        ];
    }

    private static function getPathStyleMultipartMockResults(): array
    {
        $smallHeadObject = new Result(['ContentLength' => 1024 * 1024 * 6]);
        $partCount = ceil($smallHeadObject['ContentLength'] / MultipartUploader::PART_MIN_SIZE);
        $initiate = new Result(['UploadId' => 'foo']);
        $putPart = new Result(['ETag' => 'bar']);
        $complete = new Result(['Location' => 'https://s3.amazonaws.com/bucket/key']);

        return array_merge(
            [$smallHeadObject, $initiate],
            array_fill(0, $partCount, $putPart),
            [$complete]
        );
    }

    public static function copyWithPathStyleDataProvider(): array
    {
        return [
            [
                self::getSmallPutObjectMockResult(),
                []
            ],
            [
                self::getPathStyleMultipartMockResults(),
                ['mup_threshold' => MultipartUploader::PART_MIN_SIZE]
            ],
        ];
    }

    public function testCanCopyVersions(): void
    {
        $client = $this->getMockBuilder(S3Client::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['getCommand', 'executeAsync'])
            ->getMock();

        $headObjectCommand = new Command('HeadObject');
        $headCommandParams = [
            'Bucket' => 'bucket',
            'Key' => 'key',
            'VersionId' => 'V+ID',
        ];
        $copyObjectCommand = new Command('CopyObject');
        $copyCommandParams = [
            'Bucket' => 'newBucket',
            'Key' => 'newKey',
            'ACL' => 'private',
            'MetadataDirective' => 'COPY',
            'CopySource' => '/bucket/key?versionId=V+ID',
        ];

        $client->expects($this->exactly(2))
            ->method('getCommand')
            ->willReturnMap([
                ['HeadObject', $headCommandParams, $headObjectCommand],
                ['CopyObject', $copyCommandParams, $copyObjectCommand],
            ]);

        $client->expects($this->exactly(2))
            ->method('executeAsync')
            ->willReturnMap([
                [
                    $headObjectCommand,
                    Promise\Create::promiseFor(new Result(['ContentLength' => 1024 * 1024 * 6]))
                ],
                [$copyObjectCommand, Promise\Create::promiseFor(new Result)],
            ]);

        (new ObjectCopier(
            $client,
            ['Bucket' => 'bucket', 'Key' => 'key', 'VersionId' => 'V+ID'],
            ['Bucket' => 'newBucket', 'Key' => 'newKey'],
            'private'
        ))->copy();
    }

    public function testS3ObjectCopierCopyObjectParams(): void
    {
        /** @var \Aws\S3\S3Client $client */
        $client = $this->getTestClient('s3');
        $copyOptions = [
            'params'          => ['RequestPayer' => 'test'],
            'before_lookup'   => function($command): void {
                $this->assertSame('test', $command['RequestPayer']);
            },
            'before_upload'   => function($command): void {
                $this->assertSame('test', $command['RequestPayer']);
            },
        ];
        $url = 'https://bucket.s3.amazonaws.com/key';

        $this->addMockResults(
            $client,
            self::getSmallPutObjectMockResult()
        );

        $uploader = new ObjectCopier(
            $client,
            ['Bucket' => 'sourceBucket', 'Key' => 'sourceKey'],
            ['Bucket' => 'bucket', 'Key' => 'key'],
            'private',
            $copyOptions);
        $this->assertFalse($this->mockQueueEmpty());
        $result = $uploader->copy();

        $this->assertSame($url, $result['ObjectURL']);
        $this->assertTrue($this->mockQueueEmpty());
    }

    public function testS3ObjectCopierMultipartParams(): void
    {
        /** @var \Aws\S3\S3Client $client */
        $client = $this->getTestClient('s3');
        $copyOptions = [
            'mup_threshold'   => MultipartUploader::PART_MIN_SIZE,
            'params'          => ['RequestPayer' => 'test'],
            'before_lookup'   => function($command): void {
                $this->assertSame('test', $command['RequestPayer']);
            },
            'before_initiate' => function($command): void {
                $this->assertSame('test', $command['RequestPayer']);
            },
            'before_upload'   => function($command): void {
                $this->assertSame('test', $command['RequestPayer']);
            },
            'before_complete' => function($command): void {
                $this->assertSame('test', $command['RequestPayer']);
            }
        ];
        $url = 'https://bucket.s3.amazonaws.com/key';

        $this->addMockResults(
            $client,
            self::getMultipartMockResults()
        );

        $uploader = new ObjectCopier(
            $client,
            ['Bucket' => 'sourceBucket', 'Key' => 'sourceKey'],
            ['Bucket' => 'bucket', 'Key' => 'key'],
            'private',
            $copyOptions);
        $this->assertFalse($this->mockQueueEmpty());
        $result = $uploader->copy();

        $this->assertSame($url, $result['ObjectURL']);
        $this->assertTrue($this->mockQueueEmpty());
    }

    public function testS3ObjectCopierDoesTransformUnicodeKeyToEncodedURL(): void
    {
        /** @var \Aws\S3\S3Client $client */
        $client = $this->getTestClient('s3');
        $chinese = "中文";
        $url = 'https://bucket.s3.amazonaws.com/' . rawurlencode($chinese);

        $this->addMockResults(
            $client,
            self::getSmallPutObjectMockResult()
        );

        $uploader = new ObjectCopier(
            $client,
            ['Bucket' => 'sourceBucket', 'Key' => $chinese],
            ['Bucket' => 'bucket', 'Key' => $chinese],
            'private'
        );

        $this->assertFalse($this->mockQueueEmpty());
        $result = $uploader->copy();

        $this->assertSame($url, $result['ObjectURL']);
    }

    public static function MultipartCopierProvider(): array
    {
        return [
            ["中文", "文件夹/文件"],
            ["文件夹/文件", "中文"],
            ["first-folder/second-folder/key", "first-folder/second-folder/key"],
        ];
    }

    #[DataProvider('MultipartCopierProvider')]
    public function testS3ObjectMultipartCopier(string $input, string $expectedOutput): void
    {
        /** @var \Aws\S3\S3Client $client */
        $client = $this->getTestClient('s3');

        $this->addMockResults(
            $client,
            $this->getMultipartMockResults($expectedOutput)
        );

        $uploader = new ObjectCopier(
            $client,
            ['Bucket' => 'sourceBucket', 'Key' => $input],
            ['Bucket' => 'bucket', 'Key' => $input],
            'private',
            ['mup_threshold' => MultipartUploader::PART_MIN_SIZE]
        );

        $this->assertFalse($this->mockQueueEmpty());
        $result = $uploader->copy();

        $this->assertSame(
            "https://bucket.s3.amazonaws.com/{$expectedOutput}",
            $result['ObjectURL']
        );
        $this->assertTrue($this->mockQueueEmpty());
    }
}
