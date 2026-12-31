<?php
namespace Aws\Test\S3;

use Aws\Test\UsesServiceTrait;
use Aws\S3\GetBucketLocationParser;
use Aws\Command;
use Aws\Result;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(GetBucketLocationParser::class)]
class GetBucketLocationParserTest extends TestCase
{
    use UsesServiceTrait;

    #[DataProvider('getTestCases')]
    public function testParsesLocationFromGetBucketLocationOperations(
        string $commandName, string $responseBody, ?string $expectedValue
    ): void {
        $parser = new GetBucketLocationParser(function (): Result {
            return new Result();
        });

        $command = new Command($commandName);
        $response = new Response(200, [], $responseBody);

        $result = $parser($command, $response);

        $this->assertEquals($expectedValue, $result['LocationConstraint']);
    }

    public static function getTestCases(): array
    {
        return [
            ['GetBucketLocation', '<LocationConstraint>us-west-2</LocationConstraint>', 'us-west-2'],
            ['GetBucketLocation', '<LocationConstraint>EU</LocationConstraint>',        'eu-west-1'],
            ['GetBucketLocation', '<LocationConstraint/>',                              'us-east-1'],
            ['GetBucket',         '<LocationConstraint>us-west-2</LocationConstraint>', null],
        ];
    }
}
