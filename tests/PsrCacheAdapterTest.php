<?php
namespace Aws\Test;

use Aws\PsrCacheAdapter;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Cache\CacheItemInterface;
use Psr\Cache\CacheItemPoolInterface;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;

#[CoversClass(PsrCacheAdapter::class)]
class PsrCacheAdapterTest extends TestCase
{

    /** @var CacheItemPoolInterface|\PHPUnit_Framework_MockObject_MockObject $wrappedCache */
    private ?MockObject $wrapped = null;
    private ?PsrCacheAdapter $instance = null;

    public function set_up()
    {
        $this->wrapped = $this->createMock(CacheItemPoolInterface::class);
        $this->instance = new PsrCacheAdapter($this->wrapped);
    }

    /**
     * @param string $key
     * @param mixed $value
     */
    #[DataProvider('cacheDataProvider')]
    public function testProxiesGetCallsToPsrCache($key, $value)
    {
        $item = $this->createMock(CacheItemInterface::class);
        $item->expects($this->once())
            ->method('isHit')
            ->willReturn(true);
        $item->expects($this->once())
            ->method('get')
            ->willReturn($value);

        $this->wrapped->expects($this->once())
            ->method('getItem')
            ->with($key)
            ->willReturn($item);

        $this->assertSame($value, $this->instance->get($key));
    }

    /**
     * @param string $key
     * @param mixed $value
     * @param int|\DateInterval $ttl
     */
    #[DataProvider('cacheDataProvider')]
    public function testProxiesSetCallsToPsrCache($key, $value, $ttl)
    {
        $item = $this->createMock(CacheItemInterface::class);
        $item->expects($this->once())
            ->method('set')
            ->with($value)
            ->willReturnSelf();
        $item->expects($this->once())
            ->method('expiresAfter')
            ->with($ttl)
            ->willReturnSelf();

        $this->wrapped->expects($this->once())
            ->method('getItem')
            ->with($key)
            ->willReturn($item);
        $this->wrapped->expects($this->once())
            ->method('save')
            ->with($item)
            ->willReturn(true);

        $this->instance->set($key, $value, $ttl);
    }

    /**
     * @param string $key
     */
    #[DataProvider('cacheDataProvider')]
    public function testProxiesRemoveCallsToPsrCache($key)
    {
        $this->wrapped->expects($this->once())
            ->method('deleteItem')
            ->with($key)
            ->willReturn(true);

        $this->instance->remove($key);
    }

    /**
     * @return array<array<mixed>>
     */
    public static function cacheDataProvider(): array
    {
        return [
            ['foo', 'bar', 300],
        ];
    }
}
