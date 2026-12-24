<?php
namespace Aws\Test\Signature;

use Aws\Credentials\Credentials;
use Aws\Signature\SignatureV4;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use GuzzleHttp\Psr7;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\NoSeekStream;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\CoversClass;

require_once __DIR__ . '/sig_hack.php';

#[CoversClass(SignatureV4::class)]
class SignatureV4Test extends TestCase
{
    const DEFAULT_KEY = 'AKIDEXAMPLE';
    const DEFAULT_SECRET = 'wJalrXUtnFEMI/K7MDENG+bPxRfiCYEXAMPLEKEY';
    const DEFAULT_DATETIME = 'Mon, 09 Sep 2011 23:36:00 GMT';

    public function set_up()
    {
        $_SERVER['aws_time'] = strtotime('December 5, 2013 00:00:00 UTC');
    }

    public function tear_down()
    {
        parent::tear_down();

        unset($_SERVER['aws_time']);
    }

    public function testReturnsRegionAndService()
    {
        $s = new SignatureV4('foo', 'bar');
        $this->assertSame('foo', $this->getPropertyValue($s, 'service'));
        $this->assertSame('bar', $this->getPropertyValue($s, 'region'));
    }

    public function testAddsSecurityTokenIfPresent()
    {
        $s = new SignatureV4('foo', 'bar');
        $c = new Credentials('a', 'b', 'AddMe!');
        $r = new Request('GET', 'http://httpbin.org');
        $signed = $s->signRequest($r, $c);
        $this->assertSame('AddMe!', $signed->getHeaderLine('X-Amz-Security-Token'));
    }

    public function testSignsRequestsWithMultiValuedHeaders()
    {
        $s = new SignatureV4('foo', 'bar');
        $r = new Request('GET', 'http://httpbin.org', ['X-amz-Foo' => ['baz', '  bar ']]);
        $methA = new \ReflectionMethod($s, 'parseRequest');
        $reqArray = $methA->invoke($s, $r);
        $methB = new \ReflectionMethod($s, 'createContext');
        $result = $methB->invoke($s, $reqArray, '123');
        $this->assertSame('host;x-amz-foo', $result['headers']);
        $this->assertSame("GET\n/\n\nhost:httpbin.org\nx-amz-foo:bar,baz\n\nhost;x-amz-foo\n123", $result['creq']);
    }

    public function testUsesExistingSha256HashIfPresent()
    {
        $sig = new SignatureV4('foo', 'bar');
        $req = new Request('PUT', 'http://foo.com', [
            'x-amz-content-sha256' => '123'
        ]);
        $method = new \ReflectionMethod($sig, 'getPayload');
        $this->assertSame('123', $method->invoke($sig, $req));
    }

    public function testMaintainsCappedCache()
    {
        $sig = new SignatureV4('foo', 'bar');
        // Hack the class so that it thinks it needs 3 more entries to be full
        $p = new \ReflectionProperty($sig, 'cacheSize');
        $p->setValue($sig, 47);

        $request = new Request('GET', 'http://www.example.com');
        $credentials = new Credentials('fizz', 'buzz');
        $sig->signRequest($request, $credentials);
        $this->assertCount(1, $this->getPropertyValue($sig, 'cache'));

        $credentials = new Credentials('fizz', 'baz');
        $sig->signRequest($request, $credentials);
        $this->assertCount(2, $this->getPropertyValue($sig, 'cache'));

        $credentials = new Credentials('fizz', 'paz');
        $sig->signRequest($request, $credentials);
        $this->assertCount(3, $this->getPropertyValue($sig, 'cache'));

        $credentials = new Credentials('fizz', 'foobar');
        $sig->signRequest($request, $credentials);
        $this->assertCount(1, $this->getPropertyValue($sig, 'cache'));
    }

    private function getFixtures()
    {
        $request = new Request('GET', 'http://foo.com');
        $credentials = new Credentials('foo', 'bar');
        $signature = new SignatureV4('service', 'region');

        return [$request, $credentials, $signature];
    }

    private function decodeQueryPairs(string $query): array
    {
        if ($query === '') {
            return [];
        }

        $pairs = [];
        foreach (explode('&', $query) as $pair) {
            $parts = explode('=', $pair, 2);
            $pairs[] = array_map(rawurldecode(...), $parts + ['', '']);
        }

        return $pairs;
    }

    public static function getExpiresDateTimeInterfaceInputs(): array
    {
        return [
            [
                new \DateTime('December 11, 2013 00:00:00 UTC')
            ],
            [
                new \DateTimeImmutable('December 11, 2013 00:00:00 UTC')
            ]
        ];
    }

    #[DataProvider('getExpiresDateTimeInterfaceInputs')]
    public function testCreatesPresignedDatesFromDateTime($dateTime)
    {
        $_SERVER['override_v4_time'] = true;
        [$request, $credentials, $signature] = $this->getFixtures();
        $credentials = new Credentials('foo', 'bar', '123');
        $url = (string) $signature->presign(
            $request,
            $credentials,
            $dateTime
        )->getUri();
        $this->assertStringContainsString('X-Amz-Expires=518400',$url);

    }

    public function testCreatesPresignedDatesFromUnixTimestamp()
    {
        $_SERVER['override_v4_time'] = true;
        [$request, $credentials, $signature] = $this->getFixtures();
        $credentials = new Credentials('foo', 'bar', '123');
        $url = (string) $signature->presign($request,$credentials,1386720000)->getUri();
        $this->assertStringContainsString('X-Amz-Expires=518400',$url);
    }

    public function testCreatesPresignedDateFromStrtotime()
    {
        $_SERVER['override_v4_time'] = true;
        [$request, $credentials, $signature] = $this->getFixtures();
        $credentials = new Credentials('foo', 'bar', '123');
        $url = (string) $signature->presign(
            $request,
            $credentials,
            'December 11, 2013 00:00:00 UTC'
        )->getUri();
        $this->assertStringContainsString('X-Amz-Expires=518400',$url);
    }

    public function testAddsSecurityTokenIfPresentInPresigned()
    {
        $_SERVER['override_v4_time'] = true;
        [$request, $credentials, $signature] = $this->getFixtures();
        $credentials = new Credentials('foo', 'bar', '123');
        $request = $signature->presign($request, $credentials, 1386720000);
        $this->assertEmpty($request->getHeader('X-Amz-Security-Token'));
        $url = (string) $request->getUri();
        $this->assertStringContainsString('X-Amz-Security-Token=123', $url);
        $this->assertStringContainsString('X-Amz-Expires=518400', $url);
    }

    public static function getStartDateTimeInterfaceInputs(): array
    {
        return [
            [
                new \DateTime('December 5, 2013 00:00:00 UTC')
            ],
            [
                new \DateTimeImmutable('December 5, 2013 00:00:00 UTC')
            ]
        ];
    }

    #[DataProvider('getStartDateTimeInterfaceInputs')]
    public function testUsesStartDateFromDateTimeIfPresent($dateTime)
    {
        $options = ['start_time' => $dateTime];
        unset($_SERVER['aws_time']);

        [$request, $credentials, $signature] = $this->getFixtures();
        $credentials = new Credentials('foo', 'bar', '123');
        $url = (string) $signature->presign($request, $credentials, 1386720000, $options)->getUri();
        $this->assertStringContainsString('X-Amz-Date=20131205T000000Z', $url);
        $this->assertStringContainsString('X-Amz-Expires=518400', $url);
    }

    public function testUsesStartDateFromUnixTimestampIfPresent()
    {
        $options = ['start_time' => strtotime('December 5, 2013 00:00:00 UTC')];
        unset($_SERVER['aws_time']);

        [$request, $credentials, $signature] = $this->getFixtures();
        $credentials = new Credentials('foo', 'bar', '123');
        $url = (string) $signature->presign($request, $credentials, 1386720000, $options)->getUri();
        $this->assertStringContainsString('X-Amz-Date=20131205T000000Z', $url);
        $this->assertStringContainsString('X-Amz-Expires=518400', $url);
    }

    public function testUsesStartDateFromStrtotimeIfPresent()
    {
        $options = ['start_time' => 'December 5, 2013 00:00:00 UTC'];
        unset($_SERVER['aws_time']);

        [$request, $credentials, $signature] = $this->getFixtures();
        $credentials = new Credentials('foo', 'bar', '123');
        $url = (string) $signature->presign($request, $credentials, 1386720000, $options)->getUri();
        $this->assertStringContainsString('X-Amz-Date=20131205T000000Z', $url);
        $this->assertStringContainsString('X-Amz-Expires=518400', $url);
    }

    public static function getRelativeExpiresAcrossDstChange(): array
    {
        return [
            // Europe/Berlin falls back at 2026-10-25 03:00 CEST (01:00 UTC).
            'Europe/Berlin, 01:45 CEST, +15 minutes' => ['Europe/Berlin', '2026-10-24T23:45:00Z', '+15 minutes', 900],
            'Europe/Berlin, 02:59 CEST, +15 minutes' => ['Europe/Berlin', '2026-10-25T00:59:00Z', '+15 minutes', 900],
            'Europe/Berlin, 02:30 CEST, +1 hour' => ['Europe/Berlin', '2026-10-25T00:30:00Z', '+1 hour', 3600],
            // America/New_York falls back at 2026-11-01 02:00 EDT (06:00 UTC).
            'America/New_York, 01:50 EDT, +20 minutes' => ['America/New_York', '2026-11-01T05:50:00Z', '+20 minutes', 1200],
            // Spring forward, short span: not affected, but must stay correct.
            'Europe/Berlin, 01:50 CET, +15 minutes' => ['Europe/Berlin', '2027-03-28T00:50:00Z', '+15 minutes', 900],
            // Spring forward, span crosses the gap at 02:00 CET: wall-clock addition gives 1800.
            'Europe/Berlin, 01:30 CET, +90 minutes' => ['Europe/Berlin', '2027-03-28T00:30:00Z', '+90 minutes', 5400],
        ];
    }

    #[DataProvider('getRelativeExpiresAcrossDstChange')]
    public function testRelativeExpiresIsElapsedTimeAcrossDstChange(
        string $timezone,
        string $startTime,
        string $expires,
        int $expectedSeconds
    ) {
        $defaultTimezone = date_default_timezone_get();
        date_default_timezone_set($timezone);
        unset($_SERVER['aws_time']);

        try {
            [$request, $credentials, $signature] = $this->getFixtures();
            $url = (string) $signature->presign(
                $request,
                $credentials,
                $expires,
                ['start_time' => strtotime($startTime)]
            )->getUri();
        } finally {
            date_default_timezone_set($defaultTimezone);
        }

        $this->assertStringContainsString("X-Amz-Expires={$expectedSeconds}", $url);
    }

    public function testRelativeExpiresWithSubSecondUnitKeepsStrtotimeResult()
    {
        unset($_SERVER['aws_time']);

        [$request, $credentials, $signature] = $this->getFixtures();
        $url = (string) $signature->presign(
            $request,
            $credentials,
            '+15 minutes -3000000 usec',
            ['start_time' => strtotime('December 5, 2013 00:00:00 UTC')]
        )->getUri();

        $this->assertStringContainsString('X-Amz-Expires=897', $url);
    }

    public function testRelativeExpiresInDaysKeepsLocalTime()
    {
        $defaultTimezone = date_default_timezone_get();
        date_default_timezone_set('Europe/Berlin');
        unset($_SERVER['aws_time']);

        try {
            [$request, $credentials, $signature] = $this->getFixtures();
            $url = (string) $signature->presign(
                $request,
                $credentials,
                '+1 day',
                ['start_time' => strtotime('2026-10-24T12:00:00Z')]
            )->getUri();
        } finally {
            date_default_timezone_set($defaultTimezone);
        }

        // Same local time on the next day: the day has 25 hours.
        $this->assertStringContainsString('X-Amz-Expires=90000', $url);
    }

    public function testEnsuresSigV4DurationIsLessThanOneWeek()
    {
        $this->expectException(\InvalidArgumentException::class);
        $_SERVER['override_v4_time'] = true;
        [$request, $credentials, $signature] = $this->getFixtures();
        $signature->presign($request, $credentials, 'December 31, 2013 00:00:00 UTC');
    }

    public function testPresignerDowncasesSignedHeaderNames()
    {
        $_SERVER['override_v4_time'] = true;
        [$request, $credentials, $signature] = $this->getFixtures();
        $credentials = new Credentials('foo', 'bar', '123');
        $query = Psr7\Query::parse(
            $signature->presign($request, $credentials, 1386720000)
                ->getUri()
                ->getQuery()
        );
        $this->assertArrayHasKey('X-Amz-SignedHeaders', $query);
        $this->assertSame(
            strtolower($query['X-Amz-SignedHeaders']),
            $query['X-Amz-SignedHeaders']
        );
    }

    public function testConvertsPostToGet()
    {
        $request = new Request(
            'POST',
            'http://foo.com',
            ['Content-Type' => 'application/x-www-form-urlencoded'],
            'foo=bar&baz=bam'
        );
        $request = SignatureV4::convertPostToGet($request);
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame('foo=bar&baz=bam', $request->getUri()->getQuery());
    }

    public function testEnsuresMethodIsPost()
    {
        $this->expectException(\InvalidArgumentException::class);
        $request = new Request('PUT', 'http://foo.com');
        SignatureV4::convertPostToGet($request);
    }

    public function testSignSpecificHeaders()
    {
        $sig = new SignatureV4('foo', 'bar');
        $creds = new Credentials('a', 'b');
        $req = new Request('PUT', 'http://foo.com', [
            'x-amz-date' => 'today',
            'host' => 'foo.com',
            'x-amz-foo' => '123',
            'content-md5' => 'bogus'
        ]);
        $signed = $sig->signRequest($req, $creds);
        $this->assertStringContainsString('content-md5;host;x-amz-date;x-amz-foo', $signed->getHeaderLine('Authorization'));
    }

    public function testPresignSpecificHeaders()
    {
        $sig = new SignatureV4('foo', 'bar');
        $creds = new Credentials('a', 'b');
        $req = new Request('PUT', 'http://foo.com', [
            'x-amz-date' => 'today',
            'host' => 'foo.com',
            'x-amz-foo' => '123',
            'content-md5' => 'bogus',
            'x-amz-meta-foo' => 'bar',
            'x-amz-content-sha256' => 'abc',
        ]);
        $presigned = $sig->presign($req, $creds, '+5 minutes');
        $this->assertStringContainsString(urlencode('content-md5;host;x-amz-foo;x-amz-meta-foo'), (string)$presigned->getUri());
    }

    public function testPresignBlacklistedHeaders()
    {
        $sig = new SignatureV4('foo', 'bar');
        $creds = new Credentials('a', 'b');
        $req = new Request('PUT', 'http://foo.com', [
            'user-agent' => 'curl',
            'content-length' => '1000',
            'Content-Type' => 'text/html',
        ]);
        $presigned = $sig->presign($req, $creds, '+5 minutes');
        $this->assertStringNotContainsString('user-agent', (string)$presigned->getUri());
        $this->assertStringNotContainsString('X-Amz-User-Agent', (string)$presigned->getUri());
        $this->assertStringNotContainsString('content-length', (string)$presigned->getUri());
        $this->assertStringNotContainsString('Content-Type', (string)$presigned->getUri());
    }

    /**
     * Regression test for github.com/aws/aws-sdk-php/issues/3283.
     *
     * `content-type` should be included in SignedHeaders when present on a
     * request that is signed (not presigned). Other AWS SDKs (botocore,
     * Java, JS) sign `content-type` by default, so excluding it from the
     * PHP SDK breaks cross-SDK signature verification.
     */
    public function testSignsContentTypeHeader()
    {
        $sig = new SignatureV4('foo', 'bar');
        $creds = new Credentials('a', 'b');
        $req = new Request('POST', 'http://foo.com', [
            'host' => 'foo.com',
            'Content-Type' => 'application/json',
        ]);
        $signed = $sig->signRequest($req, $creds);
        $this->assertStringContainsString(
            'content-type',
            $signed->getHeaderLine('Authorization')
        );
    }

    /**
     * Regression test for github.com/aws/aws-sdk-php/issues/3274.
     *
     * `x-amz-user-agent` should be included in SignedHeaders when present
     * on a request that is signed (not presigned). It is an `x-amz-*`
     * header and AWS services require all such headers to be signed.
     */
    public function testSignsXAmzUserAgentHeader()
    {
        $sig = new SignatureV4('foo', 'bar');
        $creds = new Credentials('a', 'b');
        $req = new Request('POST', 'http://foo.com', [
            'host' => 'foo.com',
            'X-Amz-User-Agent' => 'aws-sdk-php/3.x',
        ]);
        $signed = $sig->signRequest($req, $creds);
        $this->assertStringContainsString(
            'x-amz-user-agent',
            $signed->getHeaderLine('Authorization')
        );
    }

    /**
     * `content-type` and `x-amz-user-agent` must NOT be included in
     * presigned URL SignedHeaders, since the consumer of the URL cannot
     * be expected to reproduce these header values when invoking the URL.
     */
    public function testPresignExcludesContentTypeAndUserAgent()
    {
        $sig = new SignatureV4('foo', 'bar');
        $creds = new Credentials('a', 'b');
        $req = new Request('PUT', 'http://foo.com', [
            'host' => 'foo.com',
            'Content-Type' => 'application/json',
            'X-Amz-User-Agent' => 'aws-sdk-php/3.x',
            'x-amz-meta-foo' => 'bar',
        ]);
        $presigned = $sig->presign($req, $creds, '+5 minutes');
        $uri = (string)$presigned->getUri();
        $this->assertStringNotContainsString('content-type', $uri);
        $this->assertStringNotContainsString('Content-Type', $uri);
        $this->assertStringNotContainsString('user-agent', $uri);
        $this->assertStringNotContainsString('User-Agent', $uri);
        // x-amz-meta-foo is a normal x-amz-* header that should still be
        // moved to query and signed.
        $this->assertStringContainsString('x-amz-meta-foo', $uri);
    }

    public function testPresignKeepsSseCustomerKeyHeadersOutOfQuery()
    {
        $sig = new SignatureV4('s3', 'us-east-1');
        $creds = new Credentials('a', 'b');
        $key = base64_encode(str_repeat('k', 32));
        $md5 = base64_encode(md5(str_repeat('k', 32), true));
        $req = new Request('GET', 'http://foo.com/bar', [
            'host' => 'foo.com',
            'X-Amz-Server-Side-Encryption-Customer-Algorithm' => 'AES256',
            'X-Amz-Server-Side-Encryption-Customer-Key' => $key,
            'X-Amz-Server-Side-Encryption-Customer-Key-MD5' => $md5,
            'x-amz-copy-source-server-side-encryption-customer-key' => $key,
            'x-amz-meta-foo' => 'bar',
        ]);
        $presigned = $sig->presign($req, $creds, '+5 minutes');
        $uri = (string) $presigned->getUri();
        $query = array_change_key_case(
            Psr7\Query::parse($presigned->getUri()->getQuery()),
            CASE_LOWER
        );

        foreach ([
            'x-amz-server-side-encryption-customer-algorithm',
            'x-amz-server-side-encryption-customer-key',
            'x-amz-server-side-encryption-customer-key-md5',
            'x-amz-copy-source-server-side-encryption-customer-key',
        ] as $name) {
            $this->assertArrayNotHasKey($name, $query);
        }
        $this->assertStringNotContainsString($key, $uri);
        $this->assertStringNotContainsString(rawurlencode($key), $uri);
        $this->assertSame('bar', $query['x-amz-meta-foo']);
        $this->assertStringContainsString(
            'x-amz-server-side-encryption-customer-key',
            $query['x-amz-signedheaders']
        );
        $this->assertSame(
            $key,
            $presigned->getHeaderLine('x-amz-server-side-encryption-customer-key')
        );
        $this->assertSame(
            $md5,
            $presigned->getHeaderLine('x-amz-server-side-encryption-customer-key-md5')
        );
    }

    public function testPresignRemovesSseCustomerKeyAlreadyInQuery()
    {
        $sig = new SignatureV4('s3', 'us-east-1');
        $creds = new Credentials('a', 'b');
        $req = new Request(
            'GET',
            'http://foo.com/bar?X-Amz-Server-Side-Encryption-Customer-Key=abc&other=1',
            ['host' => 'foo.com']
        );
        $presigned = $sig->presign($req, $creds, '+5 minutes');
        $query = array_change_key_case(
            Psr7\Query::parse($presigned->getUri()->getQuery()),
            CASE_LOWER
        );

        $this->assertArrayNotHasKey(
            'x-amz-server-side-encryption-customer-key',
            $query
        );
        $this->assertSame('1', $query['other']);
    }


    public function testCanonicalQuerySortingOccursAfterEncoding()
    {
        $_SERVER['aws_time'] = '20110909T233600Z';

        $signature = new SignatureV4('service', 'region');
        $credentials = new Credentials(self::DEFAULT_KEY, self::DEFAULT_SECRET);
        $query = 'param[0]=1111&param[1]=1111&param[10]=1111&param[2]=1111&param[3]=1111&param[4]=1111&param[5]=1111&param[6]=1111&param[7]=1111&param[8]=1111&param[9]=1111';
        $request = new Request('GET', 'https://example.com/service?' . $query);

        $parseRequest = new \ReflectionMethod($signature, 'parseRequest');
        $parsedRequest = $parseRequest->invoke($signature, $request);

        $getPayload = new \ReflectionMethod($signature, 'getPayload');
        $payload = $getPayload->invoke($signature, $request);

        $createContext = new \ReflectionMethod($signature, 'createContext');
        $context = $createContext->invoke($signature, $parsedRequest, $payload);

        $canonicalQuery = explode("\n", $context['creq'])[2];
        $expectedPairs = [
            ['param[0]', '1111'],
            ['param[1]', '1111'],
            ['param[10]', '1111'],
            ['param[2]', '1111'],
            ['param[3]', '1111'],
            ['param[4]', '1111'],
            ['param[5]', '1111'],
            ['param[6]', '1111'],
            ['param[7]', '1111'],
            ['param[8]', '1111'],
            ['param[9]', '1111'],
        ];

        $this->assertSame($expectedPairs, $this->decodeQueryPairs($canonicalQuery));

        $expectedCanonical = "GET\n/service\n" . $canonicalQuery . "\nhost:example.com\n\nhost\n" . $payload;
        $this->assertSame($expectedCanonical, $context['creq']);

        $signed = $signature->signRequest($request, $credentials);
        $this->assertSame($expectedPairs, $this->decodeQueryPairs($signed->getUri()->getQuery()));

        $expectedSigned = "GET /service?param%5B0%5D=1111&param%5B1%5D=1111&param%5B10%5D=1111&param%5B2%5D=1111&param%5B3%5D=1111&param%5B4%5D=1111&param%5B5%5D=1111&param%5B6%5D=1111&param%5B7%5D=1111&param%5B8%5D=1111&param%5B9%5D=1111 HTTP/1.1\r\n"
            . "Host: example.com\r\n"
            . "X-Amz-Date: 20110909T233600Z\r\n"
            . "Authorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/region/service/aws4_request, SignedHeaders=host;x-amz-date, Signature=db59e82a5b69e8d4a0fb1a6ceff6a0ff7beca86ac5531b8c69fa93ea0028634b\r\n\r\n";
        $this->assertSame($expectedSigned, Psr7\Message::toString($signed));
    }

    public function testCanonicalizedQuerySortingParameterMultiOccurrenceNumericValues(): void
    {
        $signature = new SignatureV4('service', 'region');

        $canonicalizedQuery = new \ReflectionMethod($signature, 'getCanonicalizedQuery');
        $parameters = [
            'parameter1' => ['100', '50'],
            'parameter2' => 'value',
        ];

        $query = $canonicalizedQuery->invoke($signature, $parameters);
        $this->assertSame('parameter1=100&parameter1=50&parameter2=value', $query);
    }

    public function testCanonicalizedQuerySortsMultiOccurrenceValuesAfterEncoding(): void
    {
        $signature = new SignatureV4('service', 'region');

        $canonicalizedQuery = new \ReflectionMethod($signature, 'getCanonicalizedQuery');
        // ":" sorts after "-", but its encoded form "%3A" sorts before it.
        $parameters = ['tag keys' => ['team-name', 'team:name', 'cost center']];

        $query = $canonicalizedQuery->invoke($signature, $parameters);
        $this->assertSame(
            'tag%20keys=cost%20center&tag%20keys=team%3Aname&tag%20keys=team-name',
            $query
        );
    }

    public function testEnsuresContentSha256CanBeCalculated()
    {
        $this->expectException(\Aws\Exception\CouldNotCreateChecksumException::class);
        [$request, $credentials, $signature] = $this->getFixtures();
        $request = $request->withBody(new NoSeekStream(Psr7\Utils::streamFor('foo')));
        $signature->signRequest($request, $credentials);
    }

    public function testEnsuresContentSha256CanBeCalculatedWhenSeekFails()
    {
        $this->expectException(\Aws\Exception\CouldNotCreateChecksumException::class);
        [$request, $credentials, $signature] = $this->getFixtures();
        $stream = Psr7\FnStream::decorate(Psr7\Utils::streamFor('foo'), [
            'seek' => function (): void {
                throw new \Exception('Could not seek');
            }
        ]);
        $request = $request->withBody($stream);
        $signature->signRequest($request, $credentials);
    }

    public static function unsignedPayloadProvider(): array
    {
        return [
            // POST headers should be signed.
            [
                "POST / HTTP/1.1\r\nHost: host.foo.com:443\r\nx-AMZ-date: 20110909T233600Z\r\nZOO:zoobar\r\n\r\n",
                "POST / HTTP/1.1\r\nHost: host.foo.com:443\r\nZOO: zoobar\r\nX-Amz-Date: 20110909T233600Z\r\nX-Amz-Content-Sha256: UNSIGNED-PAYLOAD\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;x-amz-content-sha256;x-amz-date;zoo, Signature=f5f8f9ffcc24625e0f508aa60328a1531729e015438ef86cc43642520716f733\r\n\r\n",
                "POST\n/\n\nhost:host.foo.com:443\nzoo:zoobar\n\nhost;zoo\nUNSIGNED-PAYLOAD"
            ],
            // Changing the method should change the signature.
            [
                "GET / HTTP/1.1\r\nHost: host.foo.com:443\r\nx-AMZ-date: 20110909T233600Z\r\nZOO:zoobar\r\n\r\n",
                "GET / HTTP/1.1\r\nHost: host.foo.com:443\r\nZOO: zoobar\r\nX-Amz-Date: 20110909T233600Z\r\nX-Amz-Content-Sha256: UNSIGNED-PAYLOAD\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;x-amz-content-sha256;x-amz-date;zoo, Signature=da900f49d8d0ea83c7ff694efa09f2f4ed5cae26099f3a543d8e983cf98ec572\r\n\r\n",
                "GET\n/\n\nhost:host.foo.com:443\nzoo:zoobar\n\nhost;zoo\nUNSIGNED-PAYLOAD"
            ],
            // Duplicate header values must be sorted.
            [
                "POST / HTTP/1.1\r\nHost: host.foo.com:443\r\nx-AMZ-date: 20110909T233600Z\r\np: z\r\np: a\r\np: p\r\np: a\r\n\r\n",
                "POST / HTTP/1.1\r\nHost: host.foo.com:443\r\np: z, a, p, a\r\nX-Amz-Date: 20110909T233600Z\r\nX-Amz-Content-Sha256: UNSIGNED-PAYLOAD\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;p;x-amz-content-sha256;x-amz-date, Signature=d01baaefcb6a096a6e2fff11b91b39d75d5a76476c9267a8fd829e4a9935e561\r\n\r\n",
                "POST\n/\n\nhost:host.foo.com:443\np:a,a,p,z\n\nhost;p\nUNSIGNED-PAYLOAD"
            ],
            // Request with space.
            [
                "GET /%20/foo HTTP/1.1\r\nHost: host.foo.com:443\r\n\r\n",
                "GET /%20/foo HTTP/1.1\r\nHost: host.foo.com:443\r\nX-Amz-Date: 20110909T233600Z\r\nX-Amz-Content-Sha256: UNSIGNED-PAYLOAD\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;x-amz-content-sha256;x-amz-date, Signature=e43eacc9e320d1abd651bed28bc397f3db9f5484b0efbc9ff114dc633a4459cc\r\n\r\n",
                "GET\n/%2520/foo\n\nhost:host.foo.com:443\n\nhost\nUNSIGNED-PAYLOAD"
            ],
            // Query order key case.
            [
                "GET /?foo=Zoo&foo=aha HTTP/1.1\r\nHost: host.foo.com:443\r\n\r\n",
                "GET /?foo=Zoo&foo=aha HTTP/1.1\r\nHost: host.foo.com:443\r\nX-Amz-Date: 20110909T233600Z\r\nX-Amz-Content-Sha256: UNSIGNED-PAYLOAD\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;x-amz-content-sha256;x-amz-date, Signature=d43e7b70856e56888b9efa86b626063d3fc32e30b10ce2ca499124fbce3730f8\r\n\r\n",
                "GET\n/\nfoo=Zoo&foo=aha\nhost:host.foo.com:443\n\nhost\nUNSIGNED-PAYLOAD"
            ],
            // Query order key
            [
                "GET /?a=foo&b=foo HTTP/1.1\r\nHost: host.foo.com:443\r\n\r\n",
                "GET /?a=foo&b=foo HTTP/1.1\r\nHost: host.foo.com:443\r\nX-Amz-Date: 20110909T233600Z\r\nX-Amz-Content-Sha256: UNSIGNED-PAYLOAD\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;x-amz-content-sha256;x-amz-date, Signature=109f9094e4153c3ec9a69419ca2091ab83036c764cc44f8b8c55c6aec8e51fe7\r\n\r\n",
                "GET\n/\na=foo&b=foo\nhost:host.foo.com:443\n\nhost\nUNSIGNED-PAYLOAD"
            ],
            // Query order value
            [
                "GET /?foo=b&foo=a HTTP/1.1\r\nHost: host.foo.com:443\r\n\r\n",
                "GET /?foo=b&foo=a HTTP/1.1\r\nHost: host.foo.com:443\r\nX-Amz-Date: 20110909T233600Z\r\nX-Amz-Content-Sha256: UNSIGNED-PAYLOAD\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;x-amz-content-sha256;x-amz-date, Signature=a336a0eabd4123e8533df68aec97437b1d81ae10a58fab899da3faa39fb7601a\r\n\r\n",
                "GET\n/\nfoo=a&foo=b\nhost:host.foo.com:443\n\nhost\nUNSIGNED-PAYLOAD"
            ],
            // POST with body
            [
                "POST / HTTP/1.1\r\nHost: host.foo.com:443\r\nContent-Length: 4\r\n\r\nTest",
                "POST / HTTP/1.1\r\nHost: host.foo.com:443\r\nContent-Length: 4\r\nX-Amz-Date: 20110909T233600Z\r\nX-Amz-Content-Sha256: UNSIGNED-PAYLOAD\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;x-amz-content-sha256;x-amz-date, Signature=3d70e028ea9971127d18727e392e5f1eab6c71ec293eff0b512aa3a1e52ee940\r\n\r\nTest",
                "POST\n/\n\nhost:host.foo.com:443\n\nhost\nUNSIGNED-PAYLOAD"
            ],
        ];
    }

    #[DataProvider('unsignedPayloadProvider')]
    public function testSignRequestUnsignedPayload($req, $sreq, $creq)
    {
        $_SERVER['aws_time'] = '20110909T233600Z';
        $credentials = new Credentials(self::DEFAULT_KEY, self::DEFAULT_SECRET);
        $signature = new SignatureV4('host', 'us-east-1', ['unsigned-body' => 'true']);
        $request = Psr7\Message::parseRequest($req);
        $contextFn = new \ReflectionMethod($signature, 'createContext');
        $parseFn = new \ReflectionMethod($signature, 'parseRequest');
        $parsed = $parseFn->invoke($signature, $request);
        $payloadFn = new \ReflectionMethod($signature, 'getPayload');
        $payload = $payloadFn->invoke($signature, $request);
        $this->assertSame('UNSIGNED-PAYLOAD',$payload);
        $ctx = $contextFn->invoke($signature, $parsed, $payload);
        $this->assertEquals($creq, $ctx['creq']);
        $this->assertSame($sreq, Psr7\Message::toString($signature->signRequest($request, $credentials)));
    }

    public static function provider(): array
    {
        return [
            // POST headers should be signed.
            [
                "POST / HTTP/1.1\r\nHost: host.foo.com\r\nx-AMZ-date: 20110909T233600Z\r\nZOO:zoobar\r\n\r\n",
                "POST / HTTP/1.1\r\nHost: host.foo.com\r\nZOO: zoobar\r\nX-Amz-Date: 20110909T233600Z\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;x-amz-date;zoo, Signature=b28a4d452e58edf8ff150a9518b6f4135c9960e4724dc3daab4d7ccc26e90b9b\r\n\r\n",
                "POST\n/\n\nhost:host.foo.com\nzoo:zoobar\n\nhost;zoo\ne3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855"
            ],
            // Changing the method should change the signature.
            [
                "GET / HTTP/1.1\r\nHost: host.foo.com\r\nx-AMZ-date: 20110909T233600Z\r\nZOO:zoobar\r\n\r\n",
                "GET / HTTP/1.1\r\nHost: host.foo.com\r\nZOO: zoobar\r\nX-Amz-Date: 20110909T233600Z\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;x-amz-date;zoo, Signature=287deb2c1249c9c415cb4b3ef74404629fcab56a8e9ec568bff88cf093196e8e\r\n\r\n",
                "GET\n/\n\nhost:host.foo.com\nzoo:zoobar\n\nhost;zoo\ne3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855"
            ],
            // Duplicate header values must be sorted.
            [
                "POST / HTTP/1.1\r\nHost: host.foo.com\r\nx-AMZ-date: 20110909T233600Z\r\np: z\r\np: a\r\np: p\r\np: a\r\n\r\n",
                "POST / HTTP/1.1\r\nHost: host.foo.com\r\np: z, a, p, a\r\nX-Amz-Date: 20110909T233600Z\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;p;x-amz-date, Signature=faca06aa6ae71c0a24116c9a61b01346e6d9d621001bac49d38a6fdb285649ec\r\n\r\n",
                "POST\n/\n\nhost:host.foo.com\np:a,a,p,z\n\nhost;p\ne3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855"
            ],
            // Request with space.
            [
                "GET /%20/foo HTTP/1.1\r\nHost: host.foo.com\r\n\r\n",
                "GET /%20/foo HTTP/1.1\r\nHost: host.foo.com\r\nX-Amz-Date: 20110909T233600Z\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;x-amz-date, Signature=948b2292a8bcb4510013741d64c5667f75d46dd6c4896ead5d669eb8264ebe1f\r\n\r\n",
                "GET\n/%2520/foo\n\nhost:host.foo.com\n\nhost\ne3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855"
            ],
            // Query order key case.
            [
                "GET /?foo=Zoo&foo=aha HTTP/1.1\r\nHost: host.foo.com\r\n\r\n",
                "GET /?foo=Zoo&foo=aha HTTP/1.1\r\nHost: host.foo.com\r\nX-Amz-Date: 20110909T233600Z\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;x-amz-date, Signature=f08b61bce9cc3d3e070423ae098d56d0242c77142c9d5fa5613f350cec4d1925\r\n\r\n",
                "GET\n/\nfoo=Zoo&foo=aha\nhost:host.foo.com\n\nhost\ne3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855"
            ],
            // Query order key
            [
                "GET /?a=foo&b=foo HTTP/1.1\r\nHost: host.foo.com\r\n\r\n",
                "GET /?a=foo&b=foo HTTP/1.1\r\nHost: host.foo.com\r\nX-Amz-Date: 20110909T233600Z\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;x-amz-date, Signature=1cfa3132ddd1b16d824aacef668c131d9096fe52e6d5718e20e43a7e47f616c6\r\n\r\n",
                "GET\n/\na=foo&b=foo\nhost:host.foo.com\n\nhost\ne3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855"
            ],
            // Query order value
            [
                "GET /?foo=b&foo=a HTTP/1.1\r\nHost: host.foo.com\r\n\r\n",
                "GET /?foo=b&foo=a HTTP/1.1\r\nHost: host.foo.com\r\nX-Amz-Date: 20110909T233600Z\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;x-amz-date, Signature=425abc77cf8f0539e6ce3bc0a593813b1a10d71adc9067ea2d8d61db38adf11e\r\n\r\n",
                "GET\n/\nfoo=a&foo=b\nhost:host.foo.com\n\nhost\ne3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855"
            ],
            // POST with body
            [
                "POST / HTTP/1.1\r\nHost: host.foo.com\r\nContent-Length: 4\r\n\r\nTest",
                "POST / HTTP/1.1\r\nHost: host.foo.com\r\nContent-Length: 4\r\nX-Amz-Date: 20110909T233600Z\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;x-amz-date, Signature=277a7dcbb942ea6290173548feee1df1a7550354dc83e22daf5ffea86a44e0db\r\n\r\nTest",
                "POST\n/\n\nhost:host.foo.com\n\nhost\n532eaabd9574880dbf76b9b8cc00832c20a6ec113d682299550d7a6e0f345e25"
            ],
            // HTTPS POST headers should be signed.
            [
                "POST / HTTP/1.1\r\nHost: host.foo.com:443\r\nx-AMZ-date: 20110909T233600Z\r\nZOO:zoobar\r\n\r\n",
                "POST / HTTP/1.1\r\nHost: host.foo.com:443\r\nZOO: zoobar\r\nX-Amz-Date: 20110909T233600Z\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;x-amz-date;zoo, Signature=d02686375a2514d5bcdc0c4609fdeb80a149f559f7bde45c790c23f3bed62c15\r\n\r\n",
                "POST\n/\n\nhost:host.foo.com:443\nzoo:zoobar\n\nhost;zoo\ne3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855"
            ],
            // HTTPS Changing the method should change the signature.
            [
                "GET / HTTP/1.1\r\nHost: host.foo.com:443\r\nx-AMZ-date: 20110909T233600Z\r\nZOO:zoobar\r\n\r\n",
                "GET / HTTP/1.1\r\nHost: host.foo.com:443\r\nZOO: zoobar\r\nX-Amz-Date: 20110909T233600Z\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;x-amz-date;zoo, Signature=69c57723eee136a804b6d4b1fd1b4d45ba059e1f758900a6b1301111e1e8c77e\r\n\r\n",
                "GET\n/\n\nhost:host.foo.com:443\nzoo:zoobar\n\nhost;zoo\ne3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855"
            ],
            // HTTPS Duplicate header values must be sorted.
            [
                "POST / HTTP/1.1\r\nHost: host.foo.com:443\r\nx-AMZ-date: 20110909T233600Z\r\np: z\r\np: a\r\np: p\r\np: a\r\n\r\n",
                "POST / HTTP/1.1\r\nHost: host.foo.com:443\r\np: z, a, p, a\r\nX-Amz-Date: 20110909T233600Z\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;p;x-amz-date, Signature=cec423fa9e930519918d3c05982c14ae60b7c5aedd296f2a1322b5831bbaf4ea\r\n\r\n",
                "POST\n/\n\nhost:host.foo.com:443\np:a,a,p,z\n\nhost;p\ne3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855"
            ],
            // HTTPS Request with space.
            [
                "GET /%20/foo HTTP/1.1\r\nHost: host.foo.com:443\r\n\r\n",
                "GET /%20/foo HTTP/1.1\r\nHost: host.foo.com:443\r\nX-Amz-Date: 20110909T233600Z\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;x-amz-date, Signature=5a55c5e2f146b167c3026dd5586bb1d85d530b1dd4a9dfe7cf7966eee3e92d2c\r\n\r\n",
                "GET\n/%2520/foo\n\nhost:host.foo.com:443\n\nhost\ne3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855"
            ],
            // HTTPS Query order key case.
            [
                "GET /?foo=Zoo&foo=aha HTTP/1.1\r\nHost: host.foo.com:443\r\n\r\n",
                "GET /?foo=Zoo&foo=aha HTTP/1.1\r\nHost: host.foo.com:443\r\nX-Amz-Date: 20110909T233600Z\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;x-amz-date, Signature=595fc623e7282a19d4fce8abe4b02c3dc7f98d8b98eac1cb3a8b5b1acbd26169\r\n\r\n",
                "GET\n/\nfoo=Zoo&foo=aha\nhost:host.foo.com:443\n\nhost\ne3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855"
            ],
            // HTTPS Query order key
            [
                "GET /?a=foo&b=foo HTTP/1.1\r\nHost: host.foo.com:443\r\n\r\n",
                "GET /?a=foo&b=foo HTTP/1.1\r\nHost: host.foo.com:443\r\nX-Amz-Date: 20110909T233600Z\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;x-amz-date, Signature=1c3274381ae12d8817336268d7da17672bd57e7348e39b7b9c567280f73742af\r\n\r\n",
                "GET\n/\na=foo&b=foo\nhost:host.foo.com:443\n\nhost\ne3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855"
            ],
            // HTTPS Query order value
            [
                "GET /?foo=b&foo=a HTTP/1.1\r\nHost: host.foo.com:443\r\n\r\n",
                "GET /?foo=b&foo=a HTTP/1.1\r\nHost: host.foo.com:443\r\nX-Amz-Date: 20110909T233600Z\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;x-amz-date, Signature=bad10ce675779d934f5e4fcc96c6197bdb6b4e218dafa8672c68f47d784da26d\r\n\r\n",
                "GET\n/\nfoo=a&foo=b\nhost:host.foo.com:443\n\nhost\ne3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855"
            ],
            // HTTPS POST with body
            [
                "POST / HTTP/1.1\r\nHost: host.foo.com:443\r\nContent-Length: 4\r\n\r\nTest",
                "POST / HTTP/1.1\r\nHost: host.foo.com:443\r\nContent-Length: 4\r\nX-Amz-Date: 20110909T233600Z\r\nAuthorization: AWS4-HMAC-SHA256 Credential=AKIDEXAMPLE/20110909/us-east-1/host/aws4_request, SignedHeaders=host;x-amz-date, Signature=e971be49c79358595ef6214f683ac9c0489d397a5d5d13b361291e751deeca03\r\n\r\nTest",
                "POST\n/\n\nhost:host.foo.com:443\n\nhost\n532eaabd9574880dbf76b9b8cc00832c20a6ec113d682299550d7a6e0f345e25"
            ],
        ];
    }

    #[DataProvider('provider')]
    public function testSignsRequests($req, $sreq, $creq)
    {
        $_SERVER['aws_time'] = '20110909T233600Z';
        $credentials = new Credentials(self::DEFAULT_KEY, self::DEFAULT_SECRET);
        $signature = new SignatureV4('host', 'us-east-1');
        $request = Psr7\Message::parseRequest($req);
        $contextFn = new \ReflectionMethod($signature, 'createContext');
        $parseFn = new \ReflectionMethod($signature, 'parseRequest');
        $parsed = $parseFn->invoke($signature, $request);
        $payloadFn = new \ReflectionMethod($signature, 'getPayload');
        $payload = $payloadFn->invoke($signature, $request);
        $ctx = $contextFn->invoke($signature, $parsed, $payload);
        $this->assertEquals($creq, $ctx['creq']);
        $this->assertSame($sreq, Psr7\Message::toString($signature->signRequest($request, $credentials)));
    }

    public function testRemovesIllegalV4aHeadersBeforeSigning()
    {
        if (!extension_loaded('awscrt')) {
            $this->markTestSkipped();
        }

        static $headers = [
            'X-Amz-Content-Sha256' => 'blah',
            'amz-sdk-invocation-id' => '1',
            'amz-sdk-request' => 'foo',
            'transfer-encoding' => 'chunked'
        ];
        $sig = new SignatureV4('foo', 'bar', ['use_v4a' => true]);
        $creds = new Credentials('a', 'b');
        $req = new Request('PUT', 'http://foo.com', $headers);
        $signed = $sig->signRequest($req, $creds, 'foo');
        $signedHeaders = $signed->getHeaderLine('Authorization');

        foreach ($headers as $key => $value) {
            $this->assertStringNotContainsString($key, $signedHeaders);
            $this->assertTrue($req->hasHeader($key));
            $this->assertEquals($value, $req->getHeaderLine($key));
        }
    }

    public function testSortHeadersAlphabetically()
    {
        $signature = new SignatureV4('foo', 'bar');
        $credentials = new Credentials('a', 'b');
        $headers = [
            'z-header-1' => 'foo',
            'x-header-2' => 'bar',
            'b-header-3' => 'baz',
            'a-header-3' => 'baz',
            'r-header-4' => 'bar',
        ];
        $req = new Request('PUT', 'http://foo.com', $headers);
        $presigned = $signature->presign($req, $credentials, '+5 minutes');
        $this->assertStringContainsString(
            urlencode('a-header-3;b-header-3;host;r-header-4;x-header-2;z-header-1'),
            (string)$presigned->getUri()
        );
    }
}
