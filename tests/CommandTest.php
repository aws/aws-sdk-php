<?php
namespace Aws\Test;

use Aws\Command;
use Aws\HandlerList;
use Aws\MetricsBuilder;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Command::class)]
class CommandTest extends TestCase
{
    public function testHasName(): void
    {
        $c = new Command('foo');
        $this->assertSame('foo', $c->getName());
    }

    public function testProvidesConciseDebugInformation(): void
    {
        $command = new Command('foo', ['bar' => 'baz']);

        $this->assertSame(
            [
                'name' => 'foo',
                'data' => [
                    'bar' => 'baz',
                    '@http' => [],
                    '@context' => [],
                ],
            ],
            $command->__debugInfo()
        );

        ob_start();
        var_dump($command);
        $varDump = ob_get_clean();
        $printOutput = print_r($command, true);

        $this->assertIsString($varDump);
        $this->assertIsString($printOutput);
        foreach ([$varDump, $printOutput] as $debugOutput) {
            $this->assertStringContainsString('name', $debugOutput);
            $this->assertStringContainsString('data', $debugOutput);
            $this->assertStringNotContainsString('handlerList', $debugOutput);
            $this->assertStringNotContainsString('authSchemes', $debugOutput);
            $this->assertStringNotContainsString('metricsBuilder', $debugOutput);
        }
    }

    public function testHasParam(): void
    {
        $c = new Command('foo', ['bar' => null, 'baz' => 'bam']);
        $this->assertTrue($c->hasParam('bar'));
        $this->assertTrue($c->hasParam('baz'));
    }

    public function testHasDefaultHandlerList(): void
    {
        $c = new Command('foo');
        $this->assertInstanceOf(HandlerList::class, $c->getHandlerList());
    }

    public function testHasSpecifricHandlerList(): void
    {
        $list = new HandlerList();
        $c = new Command('foo', [], $list);
        $this->assertSame($list, $c->getHandlerList());
    }

    public function testHasGetMethod(): void
    {
        $c = new Command('foo', ['bar' => 'baz']);
        $this->assertSame('baz', $c->get('bar'));
    }

    public function testIsIterable(): void
    {
        $command = new Command('foo', ['bar' => 'baz', 'qux' => 'boo']);
        $data = iterator_to_array($command);
        $this->assertEquals([
                'bar' => 'baz',
                'qux' => 'boo',
                '@http' => [],
                '@context' => []
            ],
            $data
        );
    }

    public function testConvertToArray(): void
    {
        $command = new Command('foo', ['bar' => 'baz', 'qux' => 'boo']);
        $this->assertEquals([
            'bar' => 'baz',
            'qux' => 'boo',
            '@http' => [],
            '@context' => []
        ],
            $command->toArray()
        );
    }

    public function testCanCount(): void
    {
        $c = new Command('foo', ['bar' => 'baz', 'qux' => 'boo']);
        $this->assertCount(4, $c);
    }

    public function testCanAccessLikeArray(): void
    {
        $c = new Command('foo', ['bar' => 'baz', 'qux' => 'boo']);
        $this->assertSame('baz', $c['bar']);
        $this->assertNull($c['boo']);
        $this->assertSame('boo', $c['qux']);
        $this->assertArrayHasKey('qux', $c);
        $this->assertArrayNotHasKey('boo', $c);

        $c['boo'] = 'hi!';
        $this->assertArrayHasKey('boo', $c);
        $this->assertSame('hi!', $c['boo']);

        unset($c['boo']);
        $this->assertArrayNotHasKey('boo', $c);
        $this->assertNull($c['boo']);
    }

    public function testGetAuthSchemesEmitsWarning(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage(
            'Aws\Command::getAuthSchemes is deprecated.  Auth schemes resolved using the service'
        .' `auth` trait or via endpoint resolution can now be found in the command `@context` property.'
        );
        set_error_handler(function ($errno, $errstr): void {
            throw new \RuntimeException($errstr, $errno);
        });
        try {
            $c = new Command('foo', ['bar' => 'baz', 'qux' => 'boo']);
            $c->getAuthSchemes();
        } finally {
            restore_error_handler();
        }
    }

    public function testSetAuthSchemesEmitsWarning(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage(
            'Aws\Command::setAuthSchemes is deprecated.  Auth schemes resolved using the service'
            .' `auth` trait or via endpoint resolution are now set in the command `@context` property.'
        );

        set_error_handler(function ($errno, $errstr): void {
            throw new \RuntimeException($errstr, $errno);
        });
        try {
            $c = new Command('foo', ['bar' => 'baz', 'qux' => 'boo']);
            $c->setAuthSchemes([]);
        } finally {
            restore_error_handler();
        }
    }

    public function testInitializeMetricsBuilderObject(): void
    {
        $command = new Command('Foo', []);
        $metricsBuilder = MetricsBuilder::fromCommand($command);
        $this->assertInstanceOf(MetricsBuilder::class, $metricsBuilder);
    }
}
