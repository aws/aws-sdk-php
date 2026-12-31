<?php
namespace Aws\Test\Endpoint;

use Aws\Endpoint\EndpointProvider;
use Aws\Endpoint\PartitionEndpointProvider;
use Aws\Endpoint\PatternEndpointProvider;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(EndpointProvider::class)]
class EndpointProviderTest extends TestCase
{
    public function testThrowsWhenUnresolved(): void
    {
        $this->expectException(\Aws\Exception\UnresolvedEndpointException::class);
        EndpointProvider::resolve(function(): void {}, []);
    }

    public function testThrowsWhenNotArray(): void
    {
        $this->expectException(\Aws\Exception\UnresolvedEndpointException::class);
        EndpointProvider::resolve(function(): string { return 'foo'; }, []);
    }

    public function testCreatesDefaultProvider(): void
    {
        $p = EndpointProvider::defaultProvider();
        $this->assertInstanceOf(PartitionEndpointProvider::class, $p);
    }

    public function testCreatesProviderFromPatterns(): void
    {
        $p = EndpointProvider::patterns([
            '*/*' => ['endpoint' => 'foo.com']
        ]);
        $this->assertInstanceOf(PatternEndpointProvider::class, $p);
        $result = EndpointProvider::resolve($p, []);
        $this->assertSame('https://foo.com', $result['endpoint']);
    }
}
