<?php
namespace Aws\Test;

use Aws\Command;
use Aws\CommandInterface;
use Aws\HandlerList;
use Aws\Middleware;
use GuzzleHttp\Psr7\Request;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;
use PHPUnit\Framework\TestCase;

#[CoversClass(HandlerList::class)]
class HandlerListTest extends TestCase
{
    public function testEnsuresHandlerIsSet(): void
    {
        $this->expectException(\LogicException::class);
        $list = new HandlerList();
        $this->assertFalse($list->hasHandler());
        $list->resolve();
    }

    public function testHandlerCanBeSetInCtor(): void
    {
        $handler = function (): void {};
        $list = new HandlerList($handler);
        $this->assertTrue($list->hasHandler());
        $this->assertSame($handler, $list->resolve());
    }

    public function testHandlerCanBeSetInSetter(): void
    {
        $handler = function (): void {};
        $list = new HandlerList();
        $list->setHandler($handler);
        $this->assertTrue($list->hasHandler());
        $this->assertSame($handler, $list->resolve());
    }

    public function testCanPrependWithName(): void
    {
        $list = new HandlerList();
        $list->prependInit(function (): void {}, 'foo');
        $this->assertCount(1, $list);
    }

    public function testCanRemoveByInstance(): void
    {
        $handler = function (): void {};
        $list = new HandlerList($handler);
        $middleware = function (): \Closure { return function (): void {}; };
        $list->appendInit($middleware);
        $this->assertCount(1, $list);
        $this->assertNotSame($handler, $list->resolve());
        $list->remove($middleware);
        $this->assertCount(0, $list);
        $this->assertSame($handler, $list->resolve());
    }

    #[DoesNotPerformAssertions]
    public function testIgnoreWhenNameNotFound(): void
    {
        $list = new HandlerList();
        $list->remove('foo');
    }

    public function testCanRemoveByName(): void
    {
        $handler = function (): void {};
        $list = new HandlerList($handler);
        $middleware = function (): \Closure { return function (): void {}; };
        $list->appendInit($middleware, 'foo');
        $this->assertCount(1, $list);
        $this->assertNotSame($handler, $list->resolve());
        $list->remove('foo');
        $this->assertCount(0, $list);
        $this->assertSame($handler, $list->resolve());
    }

    private function createMiddleware(array &$history, $name)
    {
        return function (callable $next) use (&$history, $name) {
            return function (CommandInterface $cmd, $request = null) use ($next, &$history, $name) {
                $history[] = $name;
                return $next($cmd, $request);
            };
        };
    }

    public function testWrapsInStepOrderWithAppend(): void
    {
        $handler = function (CommandInterface $cmd, $request = null): string {
            return 'baz';
        };
        $list = new HandlerList($handler);
        $h = [];
        $steps = ['Init', 'Validate', 'Build', 'Sign', 'Attempt'];
        foreach ($steps as $step) {
            $m = $this->createMiddleware($h, $step);
            $list->{'append' . $step}($m);
        }
        $built = $list->resolve();
        $cmd = new Command('foo');
        $this->assertSame('baz', $built($cmd));
        $this->assertEquals($steps, $h);
    }

    public function testWrapsInStepOrderWithPrepend(): void
    {
        $handler = function (CommandInterface $cmd, $request = null): string {
            return 'baz';
        };
        $list = new HandlerList($handler);
        $h = [];
        $steps = ['Init', 'Validate', 'Build', 'Sign', 'Attempt'];
        foreach ($steps as $step) {
            $m = $this->createMiddleware($h, $step);
            $list->{'prepend' . $step}($m);
        }
        $built = $list->resolve();
        $cmd = new Command('foo');
        $this->assertSame('baz', $built($cmd));
        $this->assertEquals($steps, $h);
    }

    public function testCanPrintStack(): void
    {
        $list = new HandlerList();
        $list->appendInit(function (): void {}, 'foo');
        $list->appendInit([$this, 'bar'], 'bar');
        $list->appendValidate(__CLASS__ . '::foo');
        $list->appendSign([Middleware::class, 'tap'], 'baz');
        $list->setHandler(function (): void {});
        $lines = explode("\n", (string) $list);
        $this->assertCount(6, $lines);
        $this->assertMatchesRegularExpression('/^0\) Step: init, Name: foo, Function: callable\(\d+\)$/', $lines[0]);
        $this->assertSame("1) Step: init, Name: bar, Function: callable(['" . HandlerListTest::class . "', 'bar'])", $lines[1]);
        $this->assertSame('2) Step: validate, Function: callable(' . HandlerListTest::class . '::foo)', $lines[2]);
        $this->assertSame("3) Step: sign, Name: baz, Function: callable(['" . Middleware::class . "', 'tap'])", $lines[3]);
        $this->assertMatchesRegularExpression('/^4\) Handler: callable\(\d+\)$/', $lines[4]);
    }

    public static function foo() {}
    public function bar() {}

    public function testCanAddBefore(): void
    {
        $list = new HandlerList();
        $list->appendInit(function (): void {});
        $list->appendBuild(function (): void {}, 'test');
        $list->before('test', 'a', function (): void {});
        $lines = explode("\n", (string) $list);
        $this->assertStringContainsString("1) Step: build, Name: a", $lines[1]);
        $this->assertStringContainsString("2) Step: build, Name: test", $lines[2]);
    }

    public function testCanAddAfter(): void
    {
        $list = new HandlerList();
        $list->appendBuild(function (): void {}, 'test');
        $list->appendBuild(function (): void {}, 'after_test');
        $list->appendInit(function (): void {});
        $list->after('test', 'a', function (): void {});
        $lines = explode("\n", (string) $list);
        $this->assertStringContainsString("1) Step: build, Name: test", $lines[1]);
        $this->assertStringContainsString("2) Step: build, Name: a", $lines[2]);
        $this->assertStringContainsString("3) Step: build, Name: after_test", $lines[3]);
    }

    public function testMustExistByNameToPrependOrAppend(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $list = new HandlerList();
        $list->before('foo', '', function (): void {});
    }

    public function testCanInterposeMiddleware(): void
    {
        $list = new HandlerList(function (): void {});
        $list->appendInit(Middleware::tap(function (): void {}), 'a');
        $list->appendValidate(Middleware::tap(function (): void {}), 'b');
        $list->appendBuild(Middleware::tap(function (): void {}), 'c');
        $list->appendSign(Middleware::tap(function (): void {}), 'd');
        $list->appendAttempt(Middleware::tap(function (): void{}), 'e');

        $list->interpose(function ($step, $name) use (&$res) {
            return function (callable $h) use ($step, $name, &$res) {
                return function ($c, $r) use ($h, $step, $name, &$res) {
                    $res[] = "$step:$name";
                    return $h($c, $r);
                };
            };
        });

        $handler = $list->resolve();
        $handler(new Command('foo'), new Request('GET', 'http://foo.com'));
        $this->assertEquals(['init:a', 'validate:b', 'build:c', 'sign:d', 'attempt:e'], $res);
    }
}
