<?php
namespace Aws\Test;

use Aws\Api\ApiProvider;
use Aws\CloudWatchLogs\CloudWatchLogsClient;
use Aws\CommandInterface;
use Aws\DynamoDb\DynamoDbClient;
use Aws\MetricsBuilder;
use Aws\Result;
use Aws\ResultPaginator;
use Aws\S3\S3Client;
use GuzzleHttp\Promise;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\RequestInterface;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\CoversClass;
use GuzzleHttp\Promise\PromiseInterface;

#[CoversClass(ResultPaginator::class)]
class ResultPaginatorTest extends TestCase
{
    use UsesServiceTrait;
    use MetricsBuilderTestTrait;

    private function getCustomClientProvider(array $config)
    {
        // Create the client and paginator
        $provider = ApiProvider::defaultProvider();
        return new DynamoDbClient([
            'region'  => 'us-west-2',
            'version' => 'latest',
            'api_provider' => function ($t, $s, $v) use ($provider, $config) {
                if ($t === 'paginator') {
                    $res = $provider($t, $s, $v);
                    $res['pagination']['ListTables'] = $config
                        + $res['pagination']['ListTables'];
                    return $res;
                }

                return $provider($t, $s, $v);
            }
        ]);
    }

    #[DataProvider('getPaginatorIterationData')]
    public function testStandardIterationWorkflow(
        array $config,
        array $results,
        $expectedRequestCount,
        array $expectedTableNames
    ) {
        $requestCount = 0;
        $client = $this->getCustomClientProvider($config);
        $this->addMockResults(
            $client,
            $results,
            function () use (&$requestCount): void {
                $requestCount++;
            }
        );

        $paginator = $client->getPaginator('ListTables');

        // Iterate over the paginator and keep track of the keys and values
        $tableNames = [];
        $lastKey = $result = null;
        foreach ($paginator as $key => $result) {
            $tableNames = array_merge($tableNames, $result['TableNames']);
            $lastKey = $key;
        }

        // Make sure the paginator yields the expected results
        $this->assertInstanceOf(Result::class, $result);
        $this->assertEquals($expectedRequestCount, $requestCount);
        $this->assertEquals($expectedRequestCount - 1, $lastKey);
        $this->assertEquals($expectedTableNames, $tableNames);
    }

    #[DataProvider('getPaginatorIterationData')]
    public function testAsyncWorkflow(
        array $config,
        array $results,
        $expectedRequestCount,
        array $expectedTableNames
    ) {
        $client = $this->getCustomClientProvider($config);
        $this->addMockResults($client, $results);
        $paginator = $client->getPaginator('ListTables', []);

        $tables = [];
        $lastResult = $paginator->each(function (Result $result) use (&$tables): void {
            $tables = array_merge($tables, $result['TableNames']);
        })->wait();

        // Make sure the paginator yields the expected results
        $this->assertInstanceOf(Result::class, $lastResult);
        $this->assertEquals($expectedTableNames, $tables);
    }

    public function testNonIterator()
    {
        // Get test data
        $data = self::getPaginatorIterationData();
        $config = $data[0][0];
        $results = $data[0][1];
        // Create the client and paginator
        $client = $this->getCustomClientProvider($config);
        $this->addMockResults($client, $results);
        $paginator = $client->getPaginator('ListTables', [], $config);
        $this->assertEquals(['test1', 'test2'], $paginator->current()['TableNames']);
        $this->assertEquals(['NextToken' => 'test2'], $this->getPropertyValue($paginator, 'nextToken'), '[1]');
        $paginator->next();
        $this->assertEquals([], $paginator->current()['TableNames']);
        $this->assertEquals(['NextToken' => 'test2'], $this->getPropertyValue($paginator, 'nextToken'), '[2]');
        $paginator->next();
        $this->assertEquals(['test3'], $paginator->current()['TableNames']);
        $this->assertEmpty($this->getPropertyValue($paginator, 'nextToken'), '[3]');
    }

    /**
     * @return array Test data
     */
    public static function getPaginatorIterationData(): array
    {
        return [
            // Single field token case
            [
                // Config
                ['input_token' => 'NextToken', 'output_token' => 'LastToken'],
                // Results
                [
                    new Result(['LastToken' => 'test2', 'TableNames' => ['test1', 'test2']]),
                    new Result(['LastToken' => 'test2', 'TableNames' => []]),
                    new Result(['TableNames' => ['test3']]),
                ],
                // Request count
                3,
                // Table names
                ['test1', 'test2', 'test3'],
            ],
            [
                // Config
                ['input_token' => ['NT1', 'NT2'], 'output_token' => ['LT1', 'LT2']],
                // Results
                [
                    new Result(['LT1' => 'foo', 'LT2' => 'bar', 'TableNames' => ['test1', 'test2']]),
                    new Result(['LT1' => 'foo', 'LT2' => 'bar', 'TableNames' => []]),
                    new Result(['TableNames' => ['test3']]),
                ],
                // Request count
                3,
                // Table names
                ['test1', 'test2', 'test3'],
            ],
            [
                // Config
                ['output_token' => null],
                // Results
                [new Result(['TableNames' => ['test1']]),],
                // Request count
                1,
                // Table names
                ['test1'],
            ],
            [
                // Config
                ['more_results' => 'IsTruncated'],
                // Results
                [new Result(['TableNames' => ['test1'], 'IsTruncated' => false]),],
                // Request count
                1,
                // Table names
                ['test1'],
            ],
            [
                // Config
                ['input_token' => ['NT1', 'NT2', 'NT3'], 'output_token' => ['LT1', 'LT2', 'NT3']],
                // Results
                [
                    new Result(['LT1' => 'foo', 'LT2' => 'bar', 'TableNames' => ['test1', 'test2']]),
                    new Result(['LT1' => 'foo', 'LT2' => 'bar', 'TableNames' => []]),
                    new Result(['TableNames' => ['test3']]),
                ],
                // Request count
                3,
                // Table names
                ['test1', 'test2', 'test3'],
            ],
        ];
    }

    public function testCanSearchOverResultsUsingFlatMap()
    {
        $requestCount = 0;
        $client = $this->getCustomClientProvider([
            'input_token'  => 'NextToken',
            'output_token' => 'LastToken'
        ]);

        $this->addMockResults($client, [
            new Result(['LastToken' => 'b2', 'TableNames' => ['a1', 'b2']]),
            new Result(['LastToken' => 'b2', 'TableNames' => []]),
            new Result(['LastToken' => 'b2', 'TableNames' => ['c3']]),
            new Result(['TableNames' => ['d4']]),
        ], function () use (&$requestCount): void {
            $requestCount++;
        });

        $paginator = $client->getPaginator('ListTables');

        $tableNames = [];
        foreach ($paginator->search('TableNames[] | [::-1]') as $table) {
            $tableNames[] = $table;
        }

        $this->assertSame(4, $requestCount);
        $this->assertEquals(['b2', 'a1', 'c3', 'd4'], $tableNames);
    }

    public function testGracefullyHandlesSingleValueResults()
    {
        $client = $this->getCustomClientProvider([
            'input_token'  => 'NextToken',
            'output_token' => 'LastToken'
        ]);
        $this->addMockResults($client, [
            new Result(['LastToken' => 'b2', 'TableNames' => ['a1', 'b2']]),
            new Result(['LastToken' => 'b2', 'TableNames' => []]),
            new Result(['TableNames' => ['c3']]),
        ]);

        $paginator = $client->getPaginator('ListTables');

        $tableNames = [];
        foreach ($paginator->search('TableNames[0]') as $table) {
            $tableNames[] = $table;
        }

        $this->assertEquals(['a1', 'c3'], $tableNames);
    }

    public function testYieldsReturnedCallbackPromises()
    {
        $client = $this->getTestClient('s3');
        $results = [
            [
                'IsTruncated' => true,
                'Contents' => [
                    ['Key' => 0],
                    ['Key' => 1],
                ]
            ],
            [],
            [
                'IsTruncated' => false,
                'Contents' => [
                    ['Key' => 2],
                    ['Key' => 3],
                ]
            ],
            []
        ];

        $handler = function (CommandInterface $cmd, RequestInterface $request) use (&$results, &$cmds) {
            $cmds[] = $cmd;
            return Promise\Create::promiseFor(
                new Result(array_shift($results))
            );
        };

        $client->getHandlerList()->setHandler($handler);
        $p = $client->getPaginator('ListObjects', ['Bucket' => 'foo']);
        $promise = $p->each(function ($page) use ($client) {
            return $client->headObjectAsync([
                'Bucket' => 'foo',
                'Key'    => implode('.', \JmesPath\search('Contents[].Key', $page))
            ]);
        });

        $promise->wait();
        $this->assertCount(4, $cmds);
        $this->assertSame('ListObjects', $cmds[0]->getName());
        $this->assertSame('HeadObject', $cmds[1]->getName());
        $this->assertSame('ListObjects', $cmds[2]->getName());
        $this->assertSame('HeadObject', $cmds[3]->getName());
        $this->assertSame('0.1', $cmds[1]['Key']);
        $this->assertSame('2.3', $cmds[3]['Key']);
    }

    public function testMarkerUpdated()
    {
        $client = $this->getTestClient('s3');
        $objects = [
            ['Key' => 0],
            ['Key' => 1],
            ['Key' => 2],
            ['Key' => 3],
            ['Key' => 4],
        ];

        $handler = function (CommandInterface $cmd, RequestInterface $request) use ($objects, &$cmds): PromiseInterface {
            $cmds[] = $cmd;

            $result = [
                'IsTruncated' => false,
                'Contents' => []
            ];
            foreach ($objects as $object) {
                if ($object['Key'] <= $cmd['Marker']) {
                    continue;
                }
                $result['Contents'] []= $object;
                if (count($result['Contents']) >= $cmd['MaxKeys']) {
                    $result['IsTruncated'] = true;
                    break;
                }
            }

            return Promise\Create::promiseFor(new Result($result));
        };

        $client->getHandlerList()->setHandler($handler);
        $p = $client->getPaginator('ListObjects', [
            'Bucket' => 'foo',
            'Marker' => 1,
            'MaxKeys' => 2,
        ]);
        $resultSets = 0;
        $promise = $p->each(function ($page) use ($client, &$resultSets) {
            if ($resultSets++ > 1) {
                $this->fail('Marker has not moved.');
            }
            return $client->headObjectAsync([
                'Bucket' => 'foo',
                'Key'    => implode('.', \JmesPath\search('Contents[].Key', $page))
            ]);
        });

        $promise->wait();
        $this->assertCount(4, $cmds);
        $this->assertSame('ListObjects', $cmds[0]->getName());
        $this->assertSame('HeadObject', $cmds[1]->getName());
        $this->assertSame('ListObjects', $cmds[2]->getName());
        $this->assertSame('HeadObject', $cmds[3]->getName());
        $this->assertSame('2.3', $cmds[1]['Key']);
        $this->assertSame('4', $cmds[3]['Key']);
    }

    public function testDoesNotInsertMissingOutputTokensIntoNextRequest()
    {
        $client = $this->getTestClient('route53');
        $pagingChatter = [
            [
                'request' => [],
                'response' => [
                    'IsTruncated' => true,
                    "NextRecordName" => 'foo',
                    "NextRecordType" => 'bar',
                    'ResourceRecordSets' => [['ResourceId' => 'a']],
                ],
            ],
            [
                'request' => [
                    'StartRecordName' => 'foo',
                    'StartRecordType' => 'bar',
                ],
                'response' => [
                    'IsTruncated' => true,
                    "NextRecordName" => 'foo',
                    "NextRecordType" => 'bar',
                    "NextRecordIdentifier" => 'baz',
                    'ResourceRecordSets' => [['ResourceId' => 'b']],
                ],
            ],
            [
                'request' => [
                    'StartRecordName' => 'foo',
                    'StartRecordType' => 'bar',
                    'StartRecordIdentifier' => 'baz',
                ],
                'response' => [
                    'IsTruncated' => true,
                    "NextRecordName" => 'foo',
                    "NextRecordType" => 'bar',
                    'ResourceRecordSets' => [['ResourceId' => 'c']],
                ],
            ],
            [
                'request' => [
                    'StartRecordName' => 'foo',
                    'StartRecordType' => 'bar',
                ],
                'response' => [
                    'IsTruncated' => false,
                    'ResourceRecordSets' => [['ResourceId' => 'd']],
                ],
            ]
        ];

        $handler = function (CommandInterface $cmd, RequestInterface $request) use (&$pagingChatter): PromiseInterface {
            $currentWindow = array_shift($pagingChatter);
            foreach ($currentWindow['request'] as $expectedKey => $expectedValue) {
                $this->assertArrayHasKey($expectedKey, $cmd);
                $this->assertSame($expectedValue, $cmd[$expectedKey]);
            }
            return Promise\Create::promiseFor(
                new Result($currentWindow['response'])
            );
        };

        $client->getHandlerList()->setHandler($handler);
        $paginator = $client->getPaginator('ListResourceRecordSets', ['HostedZoneId' => 'id']);

        $setIds = [];
        foreach ($paginator->search('a') as $b) {

        }
    }

    public function testLastPageHasPreviousToken()
    {
        $config = ['input_token' => 'nextToken', 'output_token' => 'nextForwardToken'];
        $provider = ApiProvider::defaultProvider();
        $client = new CloudWatchLogsClient([
            'region'  => 'us-west-2',
            'version' => 'latest',
            'api_provider' => function ($t, $s, $v) use ($provider, $config) {
                if ($t === 'paginator') {
                    $res = $provider($t, $s, $v);
                    $res['pagination']['GetLogEvents'] = $config
                        + $res['pagination']['GetLogEvents'];
                    return $res;
                }

                return $provider($t, $s, $v);
            }
        ]);
        $results = [
            new Result(['nextToken' => 'foo', 'nextForwardToken' => 'foo']),
            new Result(['nextToken' => 'bar', 'nextForwardToken' => 'bar']),
            new Result(['nextToken' => 'bar', 'nextForwardToken' => 'bar']),
            new Result(['nextToken' => 'baz', 'nextForwardToken' => 'baz']),
        ];
        $requestCount = 0;
        $this->addMockResults(
            $client,
            $results,
            function () use (&$requestCount): void {
                $requestCount++;
            }
        );
        $paginator = $client->getPaginator('GetLogEvents', [
            "logGroupName" => "foo",
            "logStreamName" => 'bar',
        ]);
        // Iterate over the paginator
        foreach ($paginator as $key => $result) {}
        // Make sure the paginator yields the expected results
        $this->assertInstanceOf(Result::class, $result);
        $this->assertEquals(3, $requestCount);
    }

    #[DataProvider('getRepeatedForwardTokenCases')]
    public function testAsyncStopsAtRepeatedForwardToken(
        array $args,
        array $results,
        array $expectedTokens,
        array $expectedEvents
    ): void {
        $client = $this->getTestClient('logs');
        $tokens = [];
        $this->addMockResults($client, array_map(function (array $page) use (&$tokens) {
            return static function (CommandInterface $command) use (&$tokens, $page): Result {
                $tokens[] = $command['nextToken'];
                return new Result($page);
            };
        }, $results));
        $paginator = $client->getPaginator('GetLogEvents', $args + [
            'logGroupName' => 'group',
            'logStreamName' => 'stream',
            'startFromHead' => true,
        ]);

        $events = [];
        $lastResult = $paginator->each(function (Result $page) use (&$events): void {
            $events[] = $page['events'];
        })->wait();

        $this->assertSame($expectedTokens, $tokens);
        $this->assertSame($expectedEvents, $events);
        $this->assertSame([], $lastResult['events']);
    }

    public static function getRepeatedForwardTokenCases(): array
    {
        $firstPage = ['nextForwardToken' => 'f/1', 'events' => [['message' => 'first']]];
        $terminalPage = ['nextForwardToken' => 'f/1', 'events' => []];
        $unexpectedPage = ['events' => [['message' => 'unexpected']]];

        return [
            'token from the preceding page' => [
                [],
                [$firstPage, $terminalPage, $unexpectedPage],
                [null, 'f/1'],
                [$firstPage['events'], []],
            ],
            'token supplied by the caller' => [
                ['nextToken' => 'f/1'],
                [$terminalPage, $unexpectedPage],
                ['f/1'],
                [[]],
            ],
        ];
    }

    public function testAppendsMetricsCaptureMiddleware()
    {
        $client = new S3Client([
            'region' => 'us-east-2',
            'http_handler' => function (RequestInterface $request): Response {
                $this->assertTrue(
                    in_array(
                        MetricsBuilder::PAGINATOR,
                        $this->getMetricsAsArray($request)
                    )
                );

                return new Response();
            }
        ]);
        $paginator = $client->getPaginator('ListBuckets');
        $paginator->current();
    }
}
