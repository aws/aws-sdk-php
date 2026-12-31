<?php
namespace Aws\Test\DynamoDb;

use Aws\CommandInterface;
use Aws\DynamoDb\Exception\DynamoDbException;
use Aws\DynamoDb\StandardSessionConnection;
use Aws\Middleware;
use Aws\Result;
use Aws\Test\UsesServiceTrait;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(StandardSessionConnection::class)]
class StandardSessionConnectionTest extends TestCase
{
    use UsesServiceTrait;

    public function testStandardConfig(): void
    {
        $client = $this->getTestSdk()->createDynamoDb();
        $scc = new StandardSessionConnection($client);
        $this->assertSame('sessions', $scc->getTableName());
        $this->assertSame('id', $scc->getHashKey());
        $this->assertSame('data', $scc->getDataAttribute());
        $this->assertSame('string', $scc->getDataAttributeType());
        $this->assertSame((int) ini_get('session.gc_maxlifetime'), $scc->getSessionLifetime());
        $this->assertSame('expires', $scc->getSessionLifetimeAttribute());
        $this->assertTrue($scc->isConsistentRead());
        $this->assertFalse($scc->isLocking());
        $this->assertSame(10, $scc->getMaxLockWaitTime());
        $this->assertSame(10000, $scc->getMinLockRetryMicrotime());
        $this->assertSame(50000, $scc->getMaxLockRetryMicrotime());
    }

    public function testCustomConfig(): void
    {
        $client = $this->getTestSdk()->createDynamoDb();
        $config = [
            'table_name'                    => 'sessions_custom',
            'hash_key'                      => 'id_custom',
            'data_attribute'                => 'data_custom',
            'data_attribute_type'           => 'binary',
            'session_lifetime'              => 2019,
            'session_lifetime_attribute'    => 'expires_custom',
            'consistent_read'               => false,
            'batch_config'                  => ['hello' => 'hello'],
            'locking'                       => true,
            'max_lock_wait_time'            => 2019,
            'min_lock_retry_microtime'      => 2019,
            'max_lock_retry_microtime'      => 2019
        ];
        $scc = new StandardSessionConnection($client, $config);
        $this->assertSame('sessions_custom', $scc->getTableName());
        $this->assertSame('id_custom', $scc->getHashKey());
        $this->assertSame('data_custom', $scc->getDataAttribute());
        $this->assertSame('binary', $scc->getDataAttributeType());
        $this->assertSame(2019, $scc->getSessionLifetime());
        $this->assertSame('expires_custom', $scc->getSessionLifetimeAttribute());
        $this->assertFalse($scc->isConsistentRead());
        $this->assertTrue($scc->isLocking());
        $this->assertSame(2019, $scc->getMaxLockWaitTime());
        $this->assertSame(2019, $scc->getMinLockRetryMicrotime());
        $this->assertSame(2019, $scc->getMaxLockRetryMicrotime());
    }

    public function testReadRetrievesItemData(): void
    {
        $client = $this->getTestSdk()->createDynamoDb();
        $this->addMockResults($client, [
            new Result(['Item' => [
                'sessionid' => ['S' => 'session1'],
                'otherkey'  => ['S' => 'foo'],
                'binarykey' => ['B' => 'bar']
            ]]),
        ]);
        
        $client->getHandlerList()->appendBuild(Middleware::tap(function ($command): void {
            $this->assertEquals(
                ['sessionid' => ['S' => 'session1']],
                $command['Key']
            );
        }));
        
        $connection = new StandardSessionConnection($client, [
            'hash_key' => 'sessionid',
        ]);
        $data = $connection->read('session1');

        $this->assertEquals(
            ['sessionid' => 'session1', 'otherkey' => 'foo', 'binarykey' => 'bar'],
            $data
        );
    }

    public function testReadReturnsEmptyArrayIfNoItem(): void
    {
        $client = $this->getTestSdk()->createDynamoDb();
        $this->addMockResults($client, [
            $this->createMockAwsException('ERROR', DynamoDbException::class)
        ]);
        $connection = new StandardSessionConnection($client);
        $data = $connection->read('session1');

        $this->assertEquals([], $data);
    }

    public function testWriteUpdatesItemData(): void
    {
        $client = $this->getTestSdk()->createDynamoDb();
        $this->addMockResults($client, [new Result([])]);
        $client->getHandlerList()->appendBuild(Middleware::tap(function ($command): void {
            $updates = $command['AttributeUpdates'];
            $this->assertArrayHasKey('expires', $updates);
            $this->assertArrayHasKey('lock', $updates);
            $this->assertArrayHasKey('data', $updates);
            $this->assertArrayHasKey('S', $updates['data']['Value']);
        }));
        $connection = new StandardSessionConnection($client);
        $return = $connection->write('s1', serialize(['foo' => 'bar']), true);
        $this->assertTrue($return);
    }

    public function testWriteUpdatesItemDataAsBinary(): void
    {
        $client = $this->getTestSdk()->createDynamoDb();
        $this->addMockResults($client, [new Result([])]);
        $client->getHandlerList()->appendBuild(Middleware::tap(function ($command): void {
            $updates = $command['AttributeUpdates'];
            $this->assertArrayHasKey('data', $updates);
            $this->assertArrayHasKey('B', $updates['data']['Value']);
        }));
        $connection = new StandardSessionConnection($client, [
            'data_attribute_type' => 'binary',
        ]);
        $return = $connection->write('s1', serialize(['foo' => 'bar']), true);
        $this->assertTrue($return);
    }

    public function testWriteReturnsFalseOnFailure(): void
    {
        $client = $this->getTestSdk()->createDynamoDb();
        $this->addMockResults($client, [
            $this->createMockAwsException('ERROR', DynamoDbException::class)
        ]);
        $client->getHandlerList()->appendBuild(Middleware::tap(function ($command): void {
            $this->assertEquals(
                ['Action' => 'DELETE'],
                $command['AttributeUpdates']['data']
            );
        }));
        $connection = new StandardSessionConnection($client);
        $return = @$connection->write('s1', '', true);

        $this->assertFalse($return);
    }

    public function testWriteTriggersWarningOnFailure(): void
    {
        $this->expectException(\RuntimeException::class);
        set_error_handler(function ($errno, $errstr): void {
            throw new \RuntimeException($errstr, $errno);
        });
        try {
            $client = $this->getTestSdk()->createDynamoDb();
            $this->addMockResults($client, [
                $this->createMockAwsException('ERROR', DynamoDbException::class)
            ]);
            $client->getHandlerList()->appendBuild(Middleware::tap(function ($command): void {
                $this->assertEquals(
                    ['Action' => 'DELETE'],
                    $command['AttributeUpdates']['data']
                );
            }));
            $connection = new StandardSessionConnection($client);
            $connection->write('s1', '', true);
        } finally {
            restore_error_handler();
        }
    }

    public function testWriteWarningOmitsSessionId(): void
    {
        $message = $this->captureWarning(function ($connection) {
            $connection->write('secret-session-id', '', true);
        }, [$this->createMockAwsException('ERROR', DynamoDbException::class)]);

        $this->assertStringStartsWith('Error writing session:', $message);
        $this->assertStringNotContainsString('secret-session-id', $message);
    }

    public function testDeleteWarningOmitsSessionId(): void
    {
        $message = $this->captureWarning(function ($connection) {
            $connection->delete('secret-session-id');
        }, [$this->createMockAwsException('ERROR', DynamoDbException::class)]);

        $this->assertStringStartsWith('Error deleting session:', $message);
        $this->assertStringNotContainsString('secret-session-id', $message);
    }

    private function captureWarning(callable $action, array $results): string
    {
        $message = '';
        set_error_handler(function ($errno, $errstr) use (&$message) {
            $message = $errstr;
            return true;
        });
        try {
            $client = $this->getTestSdk()->createDynamoDb();
            $this->addMockResults($client, $results);
            $action(new StandardSessionConnection($client));
        } finally {
            restore_error_handler();
        }

        return $message;
    }

    public function testDeleteReturnsBoolBasedOnSuccess(): void
    {
        $client = $this->getTestSdk()->createDynamoDb();
        $this->addMockResults($client, [
             new Result([]),
             $this->createMockAwsException('ERROR', DynamoDbException::class)
        ]);

        $connection = new StandardSessionConnection($client);

        $return = $connection->delete('s1');
        $this->assertTrue($return);

        $return = @$connection->delete('s1');
        $this->assertFalse($return);
    }

    public function testDeleteTriggersWarningOnFailure(): void
    {
        $this->expectException(\RuntimeException::class);
        set_error_handler(function ($errno, $errstr): void {
            throw new \RuntimeException($errstr, $errno);
        });
        try {
            $client = $this->getTestSdk()->createDynamoDb();
            $this->addMockResults($client, [
                new Result([]),
                $this->createMockAwsException('ERROR', DynamoDbException::class)
            ]);

            $connection = new StandardSessionConnection($client);

            $return = $connection->delete('s1');
            $this->assertTrue($return);

            $connection->delete('s1');
        } finally {
            restore_error_handler();
        }
    }

    public function testDeleteExpiredReturnsBoolBasedOnSuccess(): void
    {
        $client = $this->getTestSdk()->createDynamoDb();
        $this->addMockResults($client, [
            new Result(['LastEvaluatedKey' => ['foo' => ['S' => 'bar']]]),
            new Result(['Items' => [
                ['id' => ['S' => 'foo']],
                ['id' => ['S' => 'bar']],
                ['id' => ['S' => 'baz']],
            ]]),
            new Result(),
        ]);

        $commands = [];
        $client->getHandlerList()->appendBuild(Middleware::tap(
            function (CommandInterface $command) use (&$commands): void {
                $commands[] = $command->getName();
            })
        );

        (new StandardSessionConnection($client))->deleteExpired();

        $this->assertEquals(['Scan', 'Scan', 'BatchWriteItem'], $commands);
    }
}
