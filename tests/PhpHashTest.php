<?php
namespace Aws\Test;

use Aws\PhpHash;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(PhpHash::class)]
class PhpHashTest extends TestCase
{
    public function testHashesData(): void
    {
        $hash = new PhpHash('md5');
        $hash->update('foo');
        $hash->update('bar');
        $result = $hash->complete();
        $this->assertSame(md5('foobar', true), $result);
    }

    public function testHashesDataAndBase64Encodes(): void
    {
        $hash = new PhpHash('md5', ['base64' => true]);
        $hash->update('foo');
        $hash->update('bar');
        $result = $hash->complete();
        $this->assertSame(base64_encode(md5('foobar', true)), $result);
    }

    public function testCreatesNewHash(): void
    {
        $hash = new PhpHash('md5', ['base64' => true]);
        $hash->update('foo');
        $hash->complete();
        $hash->update('foo');
        $hash->update('bar');
        $result = $hash->complete();
        $this->assertSame(base64_encode(md5('foobar', true)), $result);
        $this->assertSame($result, $hash->complete());
    }

    public function testCanResetHash(): void
    {
        $hash = new PhpHash('md5');
        $hash->update('foo');
        $hash->reset();
        $hash->update('bar');
        $this->assertSame(md5('bar'), bin2hex($hash->complete()));
    }
}
