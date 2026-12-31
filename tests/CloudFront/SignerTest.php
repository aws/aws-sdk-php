<?php
namespace Aws\Test\CloudFront;

use Aws\CloudFront\Signer;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

#[CoversClass(Signer::class)]
class SignerTest extends TestCase
{
    /** @var Signer */
    private $instance;
    private $testKeyFile;

    const PASSPHRASE = "1234";

    public function set_up()
    {
        $this->testKeyFile =__DIR__ . '/fixtures/test.pem';
        $this->instance = new Signer(
            "test",
            $this->testKeyFile,
            self::PASSPHRASE
        );
    }

    /**
     * Assert that the key variable contents are parsed during construction
     */
    public function testBadPrivateKeyContents(): void {
        $this->expectExceptionMessageMatches("/PK .*Not a real private key/");
        $this->expectException(\InvalidArgumentException::class);
        $privateKey = "Not a real private key";
        new Signer(
            "not a real keypair id",
            $privateKey
        );
    }

    /**
     * Assert that the key file is parsed during construction
     */
    public function testBadPrivateKeyPath(): void {
        $this->expectException(\InvalidArgumentException::class);
        $filename = tempnam(sys_get_temp_dir(), 'cloudfront-fake-key');
        file_put_contents($filename, "-----BEGIN PRIVATE KEY-----\nInvalidKeyContent\n-----END PRIVATE KEY-----");
        try {
            $s = new Signer(
                "not a real keypair id",
                $filename
            );
        } finally {
            unlink($filename);
        }
    }

    public function testEnsuresPkFileExists(): void
    {
        $this->expectExceptionMessage("PK file not found");
        $this->expectException(\InvalidArgumentException::class);
        new Signer('a', 'b');
    }

    public function testEnsuresExpiresIsSetWhenUsingCannedPolicy(): void
    {
        $this->expectExceptionMessage("Either a policy or a resource and an expiration time must be provided.");
        $this->expectException(\InvalidArgumentException::class);
        $s = new Signer('a', $this->testKeyFile, self::PASSPHRASE);
        $s->getSignature('http://foo/bar');
    }

    public function testReturnsSignatureAndKeyPairId(): void
    {
        $signature = $this->instance->getSignature('test.mp4', time() + 1000);

        $this->assertArrayHasKey('Signature', $signature);
        $this->assertArrayHasKey('Key-Pair-Id', $signature);
    }

    public function testSignsWithAlternativeAlgorithm(): void
    {
        $sha256Signer = new Signer(
            'test',
            $this->testKeyFile,
            self::PASSPHRASE,
            OPENSSL_ALGO_SHA256
        );

        $policy = '{"Statement":[{"Resource":"test.mp4","Condition":{"DateLessThan":{"AWS:EpochTime":1470000000}}}]}';
        $signature = $sha256Signer->getSignature(null, null, $policy);

        $this->assertArrayHasKey('Signature', $signature);
        $this->assertArrayHasKey('Key-Pair-Id', $signature);
        $this->assertArrayHasKey('Hash-Algorithm', $signature);
        $this->assertSame('SHA256', $signature['Hash-Algorithm']);

        // Verify the signature using the public key
        $pubKey = openssl_pkey_get_details(
            openssl_pkey_get_private("file://{$this->testKeyFile}", self::PASSPHRASE)
        )['key'];

        $decodedSignature = base64_decode(strtr($signature['Signature'], '-_~', '+=/'));

        $this->assertSame(1, openssl_verify($policy, $decodedSignature, $pubKey, OPENSSL_ALGO_SHA256));
        $this->assertSame(
            'FYeSxAa0dBVIgRRYx3MIZqLByin2vkrE1hNHa-tNuWkGYWVGjDowyx7RT6C5sbb3tOori74BJhoAYmG8QgmXKb6Gia69kOmgmVv4CkSvXsjb4AcRalDheZXVt7xaAQKSMk27uhleAiompseAhZY~GPlJe818JIIoq8BJpjvj1py8yX8p5Py~qDM1vbEkGCXz7sayzwQ8cLLfXa087aQW2PsUt6tUpdb~CAaJMjodlaTDAZg~3DtM4AHoYnf0~zuhbJDzmTgDjX19cejjU35WWyxBcyOloYgM8WCkl2DP4BX-wBLUxEDeH5hOlTMuqiCH4lBt2aBi~OD6yj20toQZiQ__',
            $signature['Signature']
        );
    }

    public function testSignsWithUnsupportedAlgorithmThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Unsupported signature algorithm: SHA512');

        new Signer('test', $this->testKeyFile, self::PASSPHRASE, 'sha512');
    }

    public function testSha1SignatureOmitsHashAlgorithmParam(): void
    {
        $signature = $this->instance->getSignature('test.mp4', time() + 1000);

        $this->assertArrayNotHasKey('Hash-Algorithm', $signature);
    }

    public function testAcceptsEcdsaP256Key(): void
    {
        $key = openssl_pkey_new([
            'private_key_type' => OPENSSL_KEYTYPE_EC,
            'curve_name'       => 'prime256v1',
        ]);
        if ($key === false) {
            $this->markTestSkipped('OpenSSL build does not support prime256v1 EC keys');
        }
        openssl_pkey_export($key, $pem);

        // ECDSA + SHA-256 is the mandatory CloudFront combo per the SEP.
        $signer = new Signer('kp', $pem, '', OPENSSL_ALGO_SHA256);

        $resource = 'https://example.com/video.mp4';
        $expires  = time() + 600;
        $sig      = $signer->getSignature($resource, $expires);

        $this->assertArrayHasKey('Signature', $sig);
        $this->assertSame('SHA256', $sig['Hash-Algorithm']);

        // ECDSA signatures are non-deterministic, so cryptographically verify
        // against the public key rather than assert a fixed expected value.
        $pubPem  = openssl_pkey_get_details($key)['key'];
        $decoded = base64_decode(strtr($sig['Signature'], '-_~', '+=/'));
        $policy  = '{"Statement":[{"Resource":"' . $resource
            . '","Condition":{"DateLessThan":{"AWS:EpochTime":' . $sig['Expires'] . '}}}]}';

        $this->assertSame(1, openssl_verify($policy, $decoded, $pubPem, OPENSSL_ALGO_SHA256));
    }

    public function testRejectsEcdsaKeyOnNonP256Curve(): void
    {
        $key = @openssl_pkey_new([
            'private_key_type' => OPENSSL_KEYTYPE_EC,
            'curve_name'       => 'secp384r1',
        ]);
        if ($key === false) {
            $this->markTestSkipped('OpenSSL build does not support secp384r1 EC keys');
        }
        openssl_pkey_export($key, $pem);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessageMatches("/ECDSA on curve 'secp384r1'.*P-256/s");
        new Signer('kp', $pem);
    }

    public function testRejectsDsaKey(): void
    {
        $key = @openssl_pkey_new([
            'private_key_type' => OPENSSL_KEYTYPE_DSA,
            'private_key_bits' => 1024,
        ]);
        if ($key === false) {
            $this->markTestSkipped('OpenSSL build does not support DSA key generation');
        }
        openssl_pkey_export($key, $pem);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessageMatches('/RSA or ECDSA P-256/');
        new Signer('kp', $pem);
    }


    /**
     * @return array<array<int|string>>
     */
    public static function getExpiresCases(): array
    {
        return [
            [
                time() + 1000
            ],
            [
                (string) (time() + 1000)
            ]
        ];
    }

    #[DataProvider('getExpiresCases')]
    public function testReturnsExpiresForCannedPolicies($expires): void
    {
        $signature = $this->instance->getSignature('test.mp4', $expires);

        $this->assertArrayHasKey('Expires', $signature);
        $this->assertIsInt($signature['Expires']);
    }

    public function testReturnsPolicyForCustomPolicies(): void
    {
        $signature = $this->instance
            ->getSignature(null, null, $this->getCustomPolicy());

        $this->assertArrayHasKey('Policy', $signature);
    }

    public function testNormalizesCustomPolicies(): void
    {
        $normalizedPolicy = $this->getCustomPolicy();
        $policy = json_encode(json_decode($normalizedPolicy), JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT);
        $signature = $this->instance->getSignature(null, null, $policy);

        $policyAsSigned = base64_decode(strtr($signature['Policy'], [
            '-' => '+',
            '_' => '=',
            '~' => '/',
        ]));

        $this->assertNotSame($policy, $policyAsSigned);
        $this->assertSame($normalizedPolicy, $policyAsSigned);
    }

    public function testSignatureContainsNoForbiddenCharacters(): void
    {
        $signature = $this->instance->getSignature('test.mp4', time() + 1000);

        $this->assertDoesNotMatchRegularExpression('/[\+\=\/]/', $signature['Signature']);
    }

    public function testPolicyContainsNoForbiddenCharacters(): void
    {
        $signature = $this->instance
            ->getSignature(null, null, $this->getCustomPolicy());

        $this->assertDoesNotMatchRegularExpression('/[\+\=\/]/', $signature['Policy']);
    }

    #[DataProvider('cannedPolicyParameterProvider')]
    public function testCreatesCannedPolicies($resource, $ts): void
    {
        $m = new \ReflectionMethod(Signer::class, 'createCannedPolicy');
        $result = $m->invoke($this->instance, $resource, $ts);
        $this->assertSame(
            '{"Statement":[{"Resource":"' . $resource
            . '","Condition":{"DateLessThan":{"AWS:EpochTime":'
            . $ts . '}}}]}',
            $result
        );
    }

    /**
     * @return array<array<string|int>>
     */
    public static function cannedPolicyParameterProvider(): array
    {
        return [
            [
                'test.mp4',
                time() + 1000,
            ],
            [
                'videos/test.mp4',
                time() + 1000,
            ],
            [
                'https://aws.amazon.com/foo.bar?baz=quux',
                time() + 1000,
            ]
        ];
    }

    #[DataProvider('invalidResourceUrlProvider')]
    public function testValidatesCustomPolicy(string $resourceUrl): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('URL contains invalid characters: ", \\, or control characters');
        $policy = json_encode([
            'Statement' => [
                ['Resource' => $resourceUrl]
            ]
        ], JSON_UNESCAPED_SLASHES);
        $this->instance->getSignature(null, null, $policy);
    }

    #[DataProvider('invalidResourceUrlProvider')]
    public function testValidatesInvalidURLs(string $resourceUrl): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('URL contains invalid characters: ", \\, or control characters');

        $expires = time() + 3600;
        $this->instance->getSignature($resourceUrl, $expires);
    }

    public static function invalidResourceUrlProvider(): array
    {
        return [
            'json_injection' => ["https://example.com/file\",\"Resource\":\"*\",\"x\":\""],
            'double_quote' => ['test"invalid.mp4'],
            'backslash' => ['test\\invalid.mp4'],
            'newline' => ["test\ninvalid.mp4"],
            'carriage_return' => ["test\rinvalid.mp4"],
            'null_byte' => ["test\x00invalid.mp4"],
            'tab' => ["test\tinvalid.mp4"],
        ];
    }

    private function getCustomPolicy()
    {
        return json_encode([
            'Statement' => [
                [
                    'Resource' => 'videos/protected.mp4',
                    'Condition' => [
                        ['DateLessThan' => ['AWS:EpochTime' => time() + 1800]],
                        ['DateGreaterThan' => ['AWS:EpochTime' => time()]],
                        ['IpAddress' => ['AWS:SourceIp' => '127.0.0.1/32']],
                    ]
                ],
            ],
        ], JSON_UNESCAPED_SLASHES);
    }
}
