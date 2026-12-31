<?php
namespace Aws\Test;

use Aws\Command;
use Aws\CommandPool;
use Aws\Exception\AwsException;
use Aws\Result;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(CommandPool::class)]
class CommandPoolTest extends TestCase
{
    use UsesServiceTrait;

    public function testEnsuresEachIsCommand(): void
    {
        $this->expectExceptionMessage("Each value yielded by the iterator must be an Aws\CommandInterface");
        $this->expectException(\InvalidArgumentException::class);
        $client = $this->getTestClient('s3');
        $iter = ['a'];
        $pool = new CommandPool($client, $iter);
        $pool->promise()->wait();
    }

    public function testEnsuresBeforeIsCallable(): void
    {
        $this->expectExceptionMessage("before must be callable");
        $this->expectException(\InvalidArgumentException::class);
        $client = $this->getTestClient('s3');
        new CommandPool($client, [], ['before' => 'foo']);
    }

    public function testInvokesBefore(): void
    {
        $client = $this->getTestClient('s3');
        $this->addMockResults($client, [new Result(), new Result()]);
        $iter = [
            $client->getCommand('HeadBucket', ['Bucket' => 'Foo']),
            $client->getCommand('HeadBucket', ['Bucket' => 'Foo'])
        ];
        $pool = new CommandPool($client, $iter, [
            'before' => function ($command, $key) use (&$called): void {
                $called[$key] = $command;
            }
        ]);
        $pool->promise()->wait();
        $this->assertSame($iter, $called);
    }

    public function testInvokesFulfilled(): void
    {
        $results = [new Result(), new Result()];
        $client = $this->getTestClient('s3');
        $this->addMockResults($client, $results);
        $iter = [
            $client->getCommand('HeadBucket', ['Bucket' => 'Foo']),
            $client->getCommand('HeadBucket', ['Bucket' => 'Foo'])
        ];
        $pool = new CommandPool($client, $iter, [
            'fulfilled' => function ($result) use (&$called): void {
                $called[] = $result;
            }
        ]);
        $pool->promise()->wait();
        $this->assertSame($results, $called);
    }

    public function testInvokesFulfilledIgnoreKeys(): void
    {
        $results = [new Result(), new Result()];
        $client = $this->getTestClient('s3');
        $this->addMockResults($client, $results);
        $iter = [
            'A' => $client->getCommand('HeadBucket', ['Bucket' => 'Foo']),
            'B' => $client->getCommand('HeadBucket', ['Bucket' => 'Foo'])
        ];
        $pool = new CommandPool($client, $iter, [
            'fulfilled' => function ($result, $key) use (&$called): void {
                $called[$key] = $result;
            },
            'preserve_iterator_keys' => false,
        ]);
        $pool->promise()->wait();
        $this->assertSame($results, $called);
    }

    public function testInvokesFulfilledKeys(): void
    {
        $results = ['A' => new Result(), 'B' => new Result()];
        $client = $this->getTestClient('s3');
        $this->addMockResults($client, $results);
        $iter = [
            'A' => $client->getCommand('HeadBucket', ['Bucket' => 'Foo']),
            'B' => $client->getCommand('HeadBucket', ['Bucket' => 'Foo'])
        ];
        $pool = new CommandPool($client, $iter, [
            'fulfilled' => function ($result, $key) use (&$called): void {
                $called[$key] = $result;
            },
            'preserve_iterator_keys' => true,
        ]);
        $pool->promise()->wait();
        $this->assertSame($results, $called);
    }

    public function testInvokesRejected(): void
    {
        $client = $this->getTestClient('s3');
        $results = [
            new AwsException('Error', new Command('foo')),
            new Result()
        ];
        $this->addMockResults($client, $results);
        $commands = [
            $client->getCommand('HeadBucket', ['Bucket' => 'Foo']),
            $client->getCommand('HeadBucket', ['Bucket' => 'Foo'])
        ];
        $fulfilled = $rejected = [];
        $pool = new CommandPool($client, $commands, [
            'fulfilled' => function ($result) use (&$fulfilled): void {
                $fulfilled[] = $result;
            },
            'rejected' => function ($result) use (&$rejected): void {
                $rejected[] = $result;
            }
        ]);
        $pool->promise()->wait();
        $this->assertCount(1, $fulfilled);
        $this->assertCount(1, $rejected);
        $this->assertSame($results[0], $rejected[0]);
        $this->assertSame($results[1], $fulfilled[0]);
    }

    public function testCanBatchResults(): void
    {
        $client = $this->getTestClient('s3');
        $resultQueue = [new Result(), new Result()];
        $this->addMockResults($client, $resultQueue);
        $iter = [
            $client->getCommand('HeadBucket', ['Bucket' => 'Foo']),
            $client->getCommand('HeadBucket', ['Bucket' => 'Foo'])
        ];
        $results = CommandPool::batch($client, $iter);
        $this->assertSame($resultQueue, $results);
    }

    public function testCanComposeBatchCallbacks(): void
    {
        $client = $this->getTestClient('s3');
        $resultQueue = [new Result(), new Result()];
        $fulfilled = [];
        $this->addMockResults($client, $resultQueue);
        $iter = [
            $client->getCommand('HeadBucket', ['Bucket' => 'Foo']),
            $client->getCommand('HeadBucket', ['Bucket' => 'Foo'])
        ];
        $results = CommandPool::batch($client, $iter, [
            'fulfilled' => function ($result) use (&$fulfilled): void {
                $fulfilled[] = $result;
            }
        ]);
        $this->assertSame($resultQueue, $results);
        $this->assertSame($resultQueue, $fulfilled);
    }
}
