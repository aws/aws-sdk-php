<?php

namespace Aws\Test\S3\Parser;

use Aws\Api\ApiProvider;
use Aws\AwsClientInterface;
use Aws\Command;
use Aws\HandlerList;
use Aws\HashingStream;
use Aws\Result;
use Aws\S3\Exception\S3Exception;
use Aws\S3\S3Client;
use Aws\S3\Parser\ValidateResponseChecksumResultMutator;
use Aws\Test\UsesServiceTrait;
use GuzzleHttp\Promise;
use GuzzleHttp\Psr7\NoSeekStream;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use GuzzleHttp\Promise\PromiseInterface;

/**
 * The tests defined here are similar to the tests
 * from ValidateResponseChecksumParserTest.
 */
#[CoversClass(ValidateResponseChecksumResultMutator::class)]
class ValidateResponseChecksumResultMutatorTest extends TestCase
{
    use UsesServiceTrait;

    #[DataProvider('checksumCasesDataProvider')]
    public function testChecksumValidation(
        array $responseAlgorithms,
        array $checksumHeadersReturned,
        ?string $expectedChecksumAlgorithm,
        array $config,
        string $operation,
        ?string $checksumMode
    ) {
        if (!empty($responseAlgorithms)
            && $responseAlgorithms[0] === 'CRC32C'
            && !extension_loaded('awscrt')
        ) {
            $this->markTestSkipped();
        }

        $s3Client = $this->getTestS3ClientWithResponseAlgorithms(
            $operation,
            $responseAlgorithms
        );
        $mutator = new ValidateResponseChecksumResultMutator(
            $s3Client->getApi(),
            $config
        );
        $result = new Result();
        $command = new Command(
            $operation,
            [
                'ChecksumMode' => $checksumMode
            ],
            new HandlerList()
        );
        $response = new Response(200, [], "response body");
        foreach ($checksumHeadersReturned as $header) {
            $response = $response->withAddedHeader(
                'x-amz-checksum-' . $header[0],
                $header[1]
            );
        }

        $result = $mutator($result, $command, $response);
        $this->assertEquals(
            $expectedChecksumAlgorithm,
            $result['ChecksumValidated']
        );
    }

    /**
     * Returns a set of cases for testing
     * checksum selection.
     *
     * @return array[]
     */
    public static function checksumCasesDataProvider(): array
    {
        return [
            //Default, when_supported, no checksum headers, skips validation
            [
                ['CRC32', 'CRC32C'],
                [],
                null,
                [],
                'GetObject',
                null
            ],
            //Default, when_supported, no modeled checksums, skips validation
            [
                [],
                [],
                null,
                [],
                'GetObject',
                null
            ],
            //Default, when_supported with modeled checksums
            [
                ['SHA256', 'CRC32'],
                [
                    ['sha256', 'E6TOUbfBBDPqSyozecOzDgB3K9CZKCI6d7PbKBAYvo0=']
                ],
                "SHA256",
                [],
                'GetObject',
                null
            ],
            //Default, when_supported with modeled checksums
            [
                ['CRC32', 'CRC32C'],
                [
                    ["sha256", 'E6TOUbfBBDPqSyozecOzDgB3K9CZKCI6d7PbKBAYvo0='],
                    ['crc32', 'DIt2Ng==']
                ],
                "CRC32",
                [],
                'GetObject',
                null
            ],
            //Default, when_supported with modeled checksums
            [
                ['CRC32', 'CRC32C'],
                [
                    ['crc64', '']
                ],
                null,
                [],
                'GetObject',
                null
            ],
            //Default, when_supported, with modeled checksums, CRC32C
            [
                ['CRC32C', 'CRC32'],
                [
                    ["crc32c", 'k2udew=='],
                ],
                "CRC32C",
                [],
                'GetObject',
                null
            ],
            // when_required, with modeled checksums, with mode "enabled"
            [
                ['CRC32', 'CRC32C'],
                [
                    ["sha256", 'E6TOUbfBBDPqSyozecOzDgB3K9CZKCI6d7PbKBAYvo0='],
                    ['crc32', 'DIt2Ng==']
                ],
                "CRC32",
                ['response_checksum_validation' => 'when_required'],
                'GetObject',
                'enabled'
            ],
            // when_required, with modeled checksums, with mode "enabled"
            [
                ['SHA256', 'CRC32'],
                [
                    ['sha256', 'E6TOUbfBBDPqSyozecOzDgB3K9CZKCI6d7PbKBAYvo0=']
                ],
                "SHA256",
                ['response_checksum_validation' => 'when_required'],
                'GetObject',
                'enabled'
            ],
            // when_required, with modeled checksums, with mode "enabled" CRC32C
            [
                ['CRC32C', 'CRC32'],
                [
                    ["crc32c", 'k2udew=='],
                ],
                "CRC32C",
                ['response_checksum_validation' => 'when_required'],
                'GetObject',
                'enabled'
            ],
            // when_required, with modeled checksums, with mode unset, skips validation
            [
                ['CRC32'],
                [
                    ["crc32", ''],
                ],
                null,
                ['response_checksum_validation' => 'when_required'],
                'GetObject',
                ''
            ],
        ];
    }

    public function testValidatesChecksumFailsOnBadValue()
    {
        $this->expectException(S3Exception::class);
        $this->expectExceptionMessage(
            'Calculated response checksum did not match the expected value'
        );
        $mutator = $this->getValidateResponseChecksumMutator();
        $result = new Result();
        $command = new Command(
            'GetObject',
            [
                'ChecksumMode' => 'enabled'
            ],
            new HandlerList()
        );
        $response = new Response(200, [], "response body");
        $response = $response->withAddedHeader(
            'x-amz-checksum-sha256',
            "abc"
        );
        $mutator($result, $command, $response);
    }

    public function testValidatesChecksumSucceeds()
    {
        $mutator = $this->getValidateResponseChecksumMutator();
        $expectedValue = "E6TOUbfBBDPqSyozecOzDgB3K9CZKCI6d7PbKBAYvo0=";
        $expectedAlgorithm = "SHA256";
        $result = new Result();
        $command = new Command(
            'GetObject',
            [
                'ChecksumMode' => 'enabled'
            ],
            new HandlerList()
        );
        $response = new Response(200, [], "response body");
        $response = $response->withAddedHeader(
            'x-amz-checksum-sha256',
            $expectedValue
        );
        $result = $mutator($result, $command, $response);

        $this->assertEquals($expectedAlgorithm, $result['ChecksumValidated']);
    }

    public function testValidatesChecksumSkipsValidation()
    {
        $mutator = $this->getValidateResponseChecksumMutator();
        $result = new Result();
        $command = new Command(
            'GetObject',
            [
                'ChecksumMode' => 'enabled'
            ],
            new HandlerList()
        );
        $response = new Response(200, [], "response body");
        $result = $mutator($result, $command, $response);

        $this->assertEmpty($result['ChecksumValidated']);
    }

    public function testSkipsGetObjectReturnsFullMultipart()
    {
        $expectedValue = "E6TOUbfBBDPqSyozecOzDgB3K9CZKCI6d7PbK-1034";
        $mutator = $this->getValidateResponseChecksumMutator();
        $result = new Result();
        $command = new Command(
            'GetObject',
            [
                'ChecksumMode' => 'enabled'
            ],
            new HandlerList()
        );
        $response = new Response(200, [], "response body");
        $response = $response->withAddedHeader(
            'x-amz-checksum-sha256',
            $expectedValue
        );
        $mutator($result, $command, $response);

        //if it reached here, it didn't throw the error
        self::assertTrue(true);
    }

    public function testValidatesSha256()
    {
        $expectedValue = "E6TOUbfBBDPqSyozecOzDgB3K9CZKCI6d7PbKBAYvo0=";
        $mutator = $this->getValidateResponseChecksumMutator();
        $result = new Result();
        $command = new Command(
            'GetObject',
            [
                'ChecksumMode' => 'enabled'
            ],
            new HandlerList()
        );
        $response = new Response(200, [], "response body");
        $response = $response->withAddedHeader(
            'x-amz-checksum-sha256',
            $expectedValue
        );
        $result = $mutator($result, $command, $response);
        // if it reached here, it didn't throw the error
        self::assertSame("SHA256", $result['ChecksumValidated']);
    }

    public function testDefersValidationForNonSeekableResponseBody()
    {
        $body = new NoSeekStream(Utils::streamFor('response body'));
        $response = new Response(
            200,
            ['x-amz-checksum-crc32' => 'DIt2Ng=='],
            $body
        );
        $result = new Result(['Body' => $body]);
        $command = new Command(
            'GetObject',
            ['ChecksumMode' => 'enabled'],
            new HandlerList()
        );

        $result = $this->getValidateResponseChecksumMutator()(
            $result,
            $command,
            $response
        );

        $this->assertInstanceOf(HashingStream::class, $result['Body']);
        $this->assertNull($result['ChecksumValidated']);
        $this->assertSame('resp', $result['Body']->read(4));
        $this->assertNull($result['ChecksumValidated']);
        $this->assertSame('onse body', $result['Body']->getContents());
        $this->assertSame('CRC32', $result['ChecksumValidated']);
        $this->assertSame('', $result['Body']->read(1));
    }

    public function testThrowsOnInvalidNonSeekableResponseChecksum()
    {
        $body = new NoSeekStream(Utils::streamFor('response body'));
        $response = new Response(
            200,
            ['x-amz-checksum-crc32' => 'invalid'],
            $body
        );
        $result = new Result(['Body' => $body]);
        $command = new Command(
            'GetObject',
            ['ChecksumMode' => 'enabled'],
            new HandlerList()
        );
        $result = $this->getValidateResponseChecksumMutator()(
            $result,
            $command,
            $response
        );

        $this->expectException(S3Exception::class);
        $this->expectExceptionMessage(
            'Calculated response checksum did not match the expected value'
        );

        $result['Body']->getContents();
    }

    #[DataProvider('decodedResponseHeadersProvider')]
    public function testSkipsValidationForDecodedResponseBody(string $header)
    {
        $response = new Response(
            200,
            [
                $header => 'gzip',
                'x-amz-checksum-crc32' => 'invalid'
            ],
            'response body'
        );
        $command = new Command(
            'GetObject',
            ['ChecksumMode' => 'enabled'],
            new HandlerList()
        );
        $result = $this->getValidateResponseChecksumMutator()(
            new Result(),
            $command,
            $response
        );

        $this->assertNull($result['ChecksumValidated']);
    }

    public static function decodedResponseHeadersProvider(): array
    {
        return [
            ['Content-Encoding'],
            ['x-encoded-content-encoding'],
        ];
    }

    public function testValidatesIdentityEncodedResponseBody()
    {
        $response = new Response(
            200,
            [
                'x-encoded-content-encoding' => 'identity',
                'x-amz-checksum-crc32' => 'DIt2Ng=='
            ],
            'response body'
        );
        $command = new Command(
            'GetObject',
            ['ChecksumMode' => 'enabled'],
            new HandlerList()
        );
        $result = $this->getValidateResponseChecksumMutator()(
            new Result(),
            $command,
            $response
        );

        $this->assertSame('CRC32', $result['ChecksumValidated']);
    }

    public function testValidatesEncodedResponseBodyWhenDecodingIsDisabled()
    {
        $response = new Response(
            200,
            [
                'Content-Encoding' => 'gzip',
                'x-amz-checksum-crc32' => 'DIt2Ng=='
            ],
            'response body'
        );
        $command = new Command(
            'GetObject',
            [
                'ChecksumMode' => 'enabled',
                '@http' => ['decode_content' => false]
            ],
            new HandlerList()
        );
        $result = $this->getValidateResponseChecksumMutator()(
            new Result(),
            $command,
            $response
        );

        $this->assertSame('CRC32', $result['ChecksumValidated']);
    }

    public function testValidatesRawBodyThenInflatesGzipResponse()
    {
        $compressed = gzencode('response body');
        $checksum = base64_encode(hash('crc32b', $compressed, true));
        $decodeContent = null;
        $client = new S3Client([
            'region' => 'us-east-1',
            'version' => 'latest',
            'credentials' => ['key' => 'foo', 'secret' => 'bar'],
            'http_handler' => function ($request, array $options) use (
                $compressed,
                $checksum,
                &$decodeContent
            ): PromiseInterface {
                $decodeContent = $options['decode_content'] ?? null;

                return Promise\Create::promiseFor(new Response(
                    200,
                    [
                        'Content-Encoding' => 'gzip',
                        'x-amz-checksum-crc32' => $checksum
                    ],
                    $compressed
                ));
            },
        ]);

        $result = $client->getObject(['Bucket' => 'foo', 'Key' => 'bar']);

        $this->assertFalse($decodeContent);
        $this->assertSame('CRC32', $result['ChecksumValidated']);
        $this->assertSame('response body', (string) $result['Body']);
    }

    public function testThrowsWhenRawGzipResponseChecksumDoesNotMatch()
    {
        $client = new S3Client([
            'region' => 'us-east-1',
            'version' => 'latest',
            'credentials' => ['key' => 'foo', 'secret' => 'bar'],
            'http_handler' => function (): PromiseInterface {
                return Promise\Create::promiseFor(new Response(
                    200,
                    [
                        'Content-Encoding' => 'gzip',
                        'x-amz-checksum-crc32' => 'AAAAAA=='
                    ],
                    gzencode('response body')
                ));
            },
        ]);

        $this->expectException(S3Exception::class);
        $this->expectExceptionMessage('Calculated response checksum did not match');
        $client->getObject(['Bucket' => 'foo', 'Key' => 'bar']);
    }

    #[DataProvider('compositeChecksumProvider')]
    public function testSkipsCompositeChecksumsAtRangeBounds(string $suffix)
    {
        $response = new Response(
            200,
            ['x-amz-checksum-sha1' => 'invalid' . $suffix],
            'response body'
        );
        $command = new Command(
            'GetObject',
            ['ChecksumMode' => 'enabled'],
            new HandlerList()
        );
        $result = $this->getValidateResponseChecksumMutator()(
            new Result(),
            $command,
            $response
        );

        $this->assertNull($result['ChecksumValidated']);
    }

    public static function compositeChecksumProvider(): array
    {
        return [['-1'], ['-10000']];
    }

    public function testValidatesChecksumWithPartCountAboveRange()
    {
        $this->expectException(S3Exception::class);
        $response = new Response(
            200,
            ['x-amz-checksum-sha1' => 'invalid-10001'],
            'response body'
        );
        $command = new Command(
            'GetObject',
            ['ChecksumMode' => 'enabled'],
            new HandlerList()
        );
        $this->getValidateResponseChecksumMutator()(
            new Result(),
            $command,
            $response
        );
    }

    /**
     * Returns an instance of ValidateResponseChecksumResultMutator
     * for testing purposes.
     *
     * @return ValidateResponseChecksumResultMutator
     */
    private function getValidateResponseChecksumMutator(
        array $config = []
    ): ValidateResponseChecksumResultMutator
    {
        return new ValidateResponseChecksumResultMutator(
            $this->getTestS3Client()->getApi(), $config
        );
    }

    /**
     * Returns an instance of S3 client for testing purposes.
     *
     * @see \Aws\Test\UsesServiceTrait::getTestClient() for more information.
     *
     * @return AwsClientInterface
     */
    private function getTestS3Client(): AwsClientInterface
    {
        return $this->getTestClient(
            's3',
            ['api_provider' => ApiProvider::filesystem(__DIR__ . '/../fixtures')]
        );
    }

    /**
     * Returns an instance of S3 client, and it alters the api
     * definition to use the provided response algorithms at the
     * command specified.
     *
     * @param string $commandName
     * @param array $responseAlgorithms
     *
     * @see \Aws\Test\UsesServiceTrait::getTestClient() for more information.
     *
     * @return AwsClientInterface
     */
    private function getTestS3ClientWithResponseAlgorithms(
        string $commandName,
        array $responseAlgorithms
    ): AwsClientInterface {
        // Get the client and alter the api definition
        $s3Client = $this->getTestS3Client();
        $clientDefinition = $s3Client->getApi()->getDefinition();
        $httpChecksum = $clientDefinition['operations'][$commandName]['httpChecksum'];
        $httpChecksum['responseAlgorithms'] = $responseAlgorithms;
        $clientDefinition['operations'][$commandName]['httpChecksum'] = $httpChecksum;
        $s3Client->getApi()->setDefinition($clientDefinition);

        return $s3Client;
    }
}
