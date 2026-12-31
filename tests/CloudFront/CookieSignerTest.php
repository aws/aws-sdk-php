<?php
namespace Aws\Test\CloudFront;

use Aws\CloudFront\CookieSigner;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(CookieSigner::class)]
class CookieSignerTest extends TestCase
{
    protected $key;
    protected $kp;

    public function setUp(): void
    {
        openssl_pkey_export(openssl_pkey_new(),$this->key);
        $this->kp  = 'test';
    }

    public function testEnsuresUriSchemeIsPresent(): void
    {
        $this->expectExceptionMessage("Invalid or missing URI scheme");
        $this->expectException(\InvalidArgumentException::class);
        $s = new CookieSigner('a', $this->key);
        $s->getSignedCookie('bar.com');
    }

    public function testEnsuresUriSchemeIsValid(): void
    {
        $this->expectExceptionMessage("Invalid or missing URI scheme");
        $this->expectException(\InvalidArgumentException::class);
        $s = new CookieSigner('a', $this->key);
        $s->getSignedCookie('foo://bar.com', strtotime('+10 minutes'));
    }

    public function testAllowsHttpScheme(): void
    {
        $s = new CookieSigner('a', $this->key);
        $cookie = $s->getSignedCookie('http://bar.com', strtotime('+10 minutes'));

        $this->assertNotEmpty($cookie);
    }

    public function testAllowsHttpsScheme(): void
    {
        $s = new CookieSigner('a', $this->key);
        $cookie = $s->getSignedCookie('https://bar.com', strtotime('+10 minutes'));

        $this->assertNotEmpty($cookie);
    }

    public function testAllowsWildcardScheme(): void
    {
        $s = new CookieSigner('a', $this->key);
        $cookie = $s->getSignedCookie(
            'http*://bar.com/*',
            null,
            '{"Statement":[{"Resource":"http*://bar.com/*","Condition":{"DateLessThan":{"AWS:EpochTime":'. strtotime('+10 minutes') . '}}}]}'
        );

        $this->assertNotEmpty($cookie);
    }

    public function testReturnsHashWithCookieParameterNamesForCannedPolicy(): void
    {
        $s = new CookieSigner('a', $this->key);
        $cookie = $s->getSignedCookie('https://bar.com', strtotime('+10 minutes'));

        $this->assertArrayHasKey('CloudFront-Signature', $cookie);
        $this->assertArrayHasKey('CloudFront-Key-Pair-Id', $cookie);
        $this->assertArrayHasKey('CloudFront-Expires', $cookie);
        $this->assertArrayNotHasKey('CloudFront-Policy', $cookie);
    }

    public function testSha256CookieIncludesHashAlgorithmAttribute(): void
    {
        $s = new CookieSigner('a', $this->key, 'SHA256');
        $cookie = $s->getSignedCookie('https://bar.com', strtotime('+10 minutes'));

        $this->assertArrayHasKey('CloudFront-Hash-Algorithm', $cookie);
        $this->assertSame('SHA256', $cookie['CloudFront-Hash-Algorithm']);
    }

    public function testSha256ConstantCookieIncludesHashAlgorithmAttribute(): void
    {
        $s = new CookieSigner('a', $this->key, OPENSSL_ALGO_SHA256);
        $cookie = $s->getSignedCookie('https://bar.com', strtotime('+10 minutes'));

        $this->assertArrayHasKey('CloudFront-Hash-Algorithm', $cookie);
        $this->assertSame('SHA256', $cookie['CloudFront-Hash-Algorithm']);
    }

    public function testSha1CookieOmitsHashAlgorithmAttribute(): void
    {
        $s = new CookieSigner('a', $this->key);
        $cookie = $s->getSignedCookie('https://bar.com', strtotime('+10 minutes'));

        $this->assertArrayNotHasKey('CloudFront-Hash-Algorithm', $cookie);
    }

    public function testReturnsHashWithCookieParameterNamesForCustomPolicy(): void
    {
        $s = new CookieSigner('a', $this->key);
        $cookie = $s->getSignedCookie(
            'http*://bar.com/*',
            null,
            '{"Statement":[{"Resource":"http*://bar.com/*","Condition":{"DateLessThan":{"AWS:EpochTime":'. strtotime('+10 minutes') . '}}}]}'
        );

        $this->assertArrayHasKey('CloudFront-Signature', $cookie);
        $this->assertArrayHasKey('CloudFront-Key-Pair-Id', $cookie);
        $this->assertArrayNotHasKey('CloudFront-Expires', $cookie);
        $this->assertArrayHasKey('CloudFront-Policy', $cookie);
    }
}
