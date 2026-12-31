<?php
namespace Aws\Test\Build\Docs;

use Aws\Api\ApiProvider;
use Aws\Api\Service;
use Aws\Build\Docs\CodeSnippetGenerator;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

#[CoversClass(CodeSnippetGenerator::class)]
class CodeSnippetGeneratorTest extends TestCase
{
    #[DataProvider('exampleProvider')]
    public function testCanBuildCodeExamples(
        Service $service,
        string $operation,
        array $input,
        string $expected,
        $isInput = true
    ): void {
        if (PHP_OS_FAMILY === 'Windows') {
            $this->markTestSkipped();
        }

        $builder = new CodeSnippetGenerator($service);
        $this->assertSame($expected, $builder($operation, $input, [], $isInput));
    }

    public function testCommentsKeyedByListIndex(): void
    {
        if (PHP_OS_FAMILY === 'Windows') {
            $this->markTestSkipped();
        }

        $provider = ApiProvider::defaultProvider();
        $service = new Service($provider->resolve($provider, 'api', 's3', 'latest'), $provider);
        $builder = new CodeSnippetGenerator($service);

        $output = [
            'Parts' => [
                ['PartNumber' => 1, 'Size' => 1024],
                ['PartNumber' => 2, 'Size' => 2048],
            ],
        ];
        $comments = [
            'Parts' => 'the uploaded parts',
            'Parts[0]' => 'first part',
            'Parts[1].Size' => 'size of the second part',
        ];

        $expected = <<<'EOCS'
[
    'Parts' => [
        [
            'PartNumber' => 1,
            'Size' => 1024,
        ], // first part
        [
            'PartNumber' => 2,
            'Size' => 2048, // size of the second part
        ],
    ], // the uploaded parts
]
EOCS;

        $this->assertSame($expected, $builder->generateOutput('ListParts', $output, $comments));
    }

    public static function exampleProvider(): array
    {
        $provider = ApiProvider::defaultProvider();
        return [
            // strings in input
            [
                new Service($provider->resolve($provider, 'api', 'sqs', 'latest'), $provider),
                'GetQueueUrl',
                [
                    'QueueName' => 'MyQueue',
                    'QueueOwnerAWSAccountId' => '12345678910',
                ],
                <<<'EOCS'
$result = $client->getQueueUrl([
    'QueueName' => 'MyQueue',
    'QueueOwnerAWSAccountId' => '12345678910',
]);
EOCS
            ],
            // strings in output
            [
                new Service($provider->resolve($provider, 'api', 'sqs', 'latest'), $provider),
                'GetQueueUrl',
                ["QueueUrl" => "https://queue.amazonaws.com/123456789101112/MyQueue"],
                <<<'EOCS'
[
    'QueueUrl' => 'https://queue.amazonaws.com/123456789101112/MyQueue',
]
EOCS
                , false,
            ],
            // Dates and numbers in input
            [
                new Service($provider->resolve($provider, 'api', 'autoscaling', 'latest'), $provider),
                'DescribeScheduledActions',
                [
                    'EndTime' => 1449799223,
                    'MaxRecords' => 10,
                    'StartTime' => 1449798223,
                ],
                <<<'EOCS'
$result = $client->describeScheduledActions([
    'EndTime' => <DateTimeInterface>,
    'MaxRecords' => 10,
    'StartTime' => <DateTimeInterface>,
]);
EOCS
            ],
            // Dates, numbers, and lists in output
            [
                new Service($provider->resolve($provider, 'api', 'autoscaling', 'latest'), $provider),
                'DescribeScheduledActions',
                [
                    'NextToken' => 'Next',
                    'ScheduledUpdateGroupActions' => [
                        [
                            'AutoScalingGroupName' => 'my-autoscaling-group',
                            'DesiredCapacity' => 4,
                            'EndTime' => 1449799223,
                            'MaxSize' => 5,
                            'MinSize' => 3,
                            'Recurrence' => 'daily',
                            'ScheduledActionARN' => 'arn:aws:iam::123456789012:user/David',
                            'ScheduledActionName' => 'David',
                            'StartTime' => 1449798223,
                            'Time' => 1449798223,
                        ],
                    ],
                ],
                <<<'EOCS'
[
    'NextToken' => 'Next',
    'ScheduledUpdateGroupActions' => [
        [
            'AutoScalingGroupName' => 'my-autoscaling-group',
            'DesiredCapacity' => 4,
            'EndTime' => <DateTimeInterface>,
            'MaxSize' => 5,
            'MinSize' => 3,
            'Recurrence' => 'daily',
            'ScheduledActionARN' => 'arn:aws:iam::123456789012:user/David',
            'ScheduledActionName' => 'David',
            'StartTime' => <DateTimeInterface>,
            'Time' => <DateTimeInterface>,
        ],
    ],
]
EOCS
                , false,
            ],
            // Blobs and maps in input
            [
                new Service($provider->resolve($provider, 'api', 'dynamodb', 'latest'), $provider),
                'PutItem',
                [
                    'Item' => [
                        'Key' => [
                            'B' => "3q2+7w==",
                        ],
                    ],
                ],
                <<<'EOCS'
$result = $client->putItem([
    'Item' => [
        'Key' => [
            'B' => &lt;BLOB&gt;,
        ],
    ],
]);
EOCS
            ]
        ];
    }
}
