<?php

namespace Aws\Test;

use Aws\AbstractConfigurationProvider;
use Aws\LruArrayCache;
use Aws\Result;
use Aws\ResultInterface;
use GuzzleHttp\Promise;
use PHPUnit\Framework\MockObject\MockObject;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use GuzzleHttp\Promise\PromiseInterface;

#[CoversClass(AbstractConfigurationProvider::class)]
class AbstractConfigurationProviderTest extends TestCase
{
    /** @var MockObject */
    private $provider;

    protected function setUp(): void
    {
        $this->provider = $this->getMockForAbstractClass(
            '\Aws\AbstractConfigurationProvider'
        );
    }

    public function testGetsHomeDirectoryForWindowsUsers(): void
    {
        putenv('HOME=');
        putenv('HOMEDRIVE=C:');
        putenv('HOMEPATH=\\My\\Home');
        $ref = new \ReflectionClass('\Aws\AbstractConfigurationProvider');
        $meth = $ref->getMethod('getHomeDir');
        $this->assertSame('C:\\My\\Home', $meth->invoke(null));
    }

    public function testMemoizes(): void
    {
        $called = 0;
        $expected = ['expected', 'value'];
        $f = function () use (&$called, $expected): PromiseInterface {
            $called++;
            return Promise\Create::promiseFor($expected);
        };
        $p = call_user_func([$this->provider, 'memoize'], $f);
        $this->assertSame($expected, $p()->wait());
        $this->assertSame(1, $called);
        $this->assertSame($expected, $p()->wait());
        $this->assertSame(1, $called);
    }

    public function testChainsConfiguration(): void
    {
        $expected = ['expected', 'value'];
        $a = function (): PromiseInterface {
            return Promise\Create::rejectionFor(new \Exception('Failure'));
        };
        $b = function () use ($expected): PromiseInterface {
            return Promise\Create::promiseFor($expected);
        };
        $c = function (): void {
            $this->fail('Should not have called');
        };
        $chained = call_user_func([$this->provider, 'chain'], $a, $b, $c);
        $result = $chained()->wait();
        $this->assertSame($expected, $result);
    }

    public function testChainThrowsExceptionOnEmptyArgs(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        call_user_func([$this->provider, 'chain']);
    }

    public function testsPersistsToCache(): void
    {
        $cache = new LruArrayCache();
        $expected = new Result(['expected_key' => 'expected_value']);

        // Set interfaceClass property that's normally set by child class
        $ref = new \ReflectionClass('\Aws\AbstractConfigurationProvider');
        $property = $ref->getProperty('interfaceClass');
        $property->setValue(null,'\Aws\ResultInterface');

        $timesCalled = 0;
        $volatileProvider = function () use ($expected, &$timesCalled): PromiseInterface {
            if (0 === $timesCalled) {
                ++$timesCalled;
                return Promise\Create::promiseFor($expected);
            }

            throw new \BadFunctionCallException('I was called too many times!');
        };

        for ($i = 0; $i < 10; $i++) {
            /** @var ResultInterface $result */
            $result = call_user_func(
                call_user_func([$this->provider, 'cache'], $volatileProvider, $cache)
            )->wait();
        }

        $this->assertSame(1, $timesCalled);
        $this->assertCount(1, $cache);
        $this->assertSame($expected->toArray(), $result->toArray());
    }
}
