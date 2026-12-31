<?php
namespace Aws\Test\S3;

use Aws\Credentials\Credentials;
use Aws\S3\PostObjectV4;
use Aws\S3\S3Client;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use Aws\Test\UsesServiceTrait;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\CoversClass;

require_once __DIR__ . '/sig_hack.php';

#[CoversClass(PostObjectV4::class)]
class PostObjectV4Test extends TestCase
{
    use UsesServiceTrait;

    /** @var S3Client */
    protected $client;

    public function set_up()
    {
        $this->client = new S3Client([
            'version' => 'latest',
            'region' => 'us-east-1',
            'credentials' => [
                'key' => 'AKIAIOSFODNN7EXAMPLE',
                'secret' => 'wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY',
            ],
        ]);
    }

    public function tear_down()
    {
        parent::tear_down();

        unset($_SERVER['aws_time']);
    }

    /**
     * Executes the SigV4 POST example from the S3 documentation.
     *
     * @link http://docs.aws.amazon.com/AmazonS3/latest/API/sigv4-post-example.html
     */
    public function testSignsPostPolicy(): void
    {
        $_SERVER['aws_time'] = '20151229T0000Z';
        $options = [
            ["bucket" => 'sigv4examplebucket'],
            ["starts-with", '$key', "user/user1/"],
            ["acl" => "public-read"],
            ["success_action_redirect" =>
                "http://sigv4examplebucket.s3.amazonaws.com/successful_upload.html"],
            ["starts-with", '$Content-Type', "image/"],
            ["x-amz-meta-uuid" => "14365123651274"],
            ["x-amz-server-side-encryption" => "AES256"],
            ["starts-with", '$x-amz-meta-tag', ""],
        ];
        $inputs = [
            "bucket" => 'sigv4examplebucket',
            "key" => "user/user1/",
            "acl" => "public-read",
            "success_action_redirect" =>
                "http://sigv4examplebucket.s3.amazonaws.com/successful_upload.html",
            "Content-Type" => "image/",
            "x-amz-meta-uuid" => "14365123651274",
            "x-amz-server-side-encryption" => "AES256",
            "x-amz-meta-tag" => "",
        ];

        $p = new PostObjectV4(
            $this->client,
            'sigv4examplebucket',
            $inputs,
            $options,
            "2015-12-29T01:00:00Z"
        );
        $a = $p->getFormInputs();

        $policy = 'eyJleHBpcmF0aW9uIjoiMjAxNS0xMi0yOVQwMTowMDowMFoiLCJ'
        . 'jb25kaXRpb25zIjpbeyJidWNrZXQiOiJzaWd2NGV4YW1wbGVidWNrZXQifS'
        . 'xbInN0YXJ0cy13aXRoIiwiJGtleSIsInVzZXJcL3VzZXIxXC8iXSx7ImFjb'
        . 'CI6InB1YmxpYy1yZWFkIn0seyJzdWNjZXNzX2FjdGlvbl9yZWRpcmVjdCI6'
        . 'Imh0dHA6XC9cL3NpZ3Y0ZXhhbXBsZWJ1Y2tldC5zMy5hbWF6b25hd3MuY29'
        . 'tXC9zdWNjZXNzZnVsX3VwbG9hZC5odG1sIn0sWyJzdGFydHMtd2l0aCIsIi'
        . 'RDb250ZW50LVR5cGUiLCJpbWFnZVwvIl0seyJ4LWFtei1tZXRhLXV1aWQiO'
        . 'iIxNDM2NTEyMzY1MTI3NCJ9LHsieC1hbXotc2VydmVyLXNpZGUtZW5jcnlw'
        . 'dGlvbiI6IkFFUzI1NiJ9LFsic3RhcnRzLXdpdGgiLCIkeC1hbXotbWV0YS1'
        . '0YWciLCIiXSx7IlgtQW16LURhdGUiOiIyMDE1MTIyOVQwMDAwWiJ9LHsiWC'
        . '1BbXotQ3JlZGVudGlhbCI6IkFLSUFJT1NGT0ROTjdFWEFNUExFXC8yMDE1M'
        . 'TIyOVwvdXMtZWFzdC0xXC9zM1wvYXdzNF9yZXF1ZXN0In0seyJYLUFtei1B'
        . 'bGdvcml0aG0iOiJBV1M0LUhNQUMtU0hBMjU2In1dfQ==';
        $this->assertSame($policy, $a['Policy']);

        $this->assertSame(
            '683963a1575bb197c642490ac60f3f08cda08233cd3a163ad31b554e9327a3ff',
            $a['X-Amz-Signature']
        );

        $this->assertArrayNotHasKey('X-Amz-Signature-Token', $a);
    }

    public function testSignsPostPolicyWithFalseSecurityToken(): void
    {
        $client = new S3Client([
            'version' => 'latest',
            'region' => 'us-east-1',
            'credentials' => [
                'key' => 'AKIAIOSFODNN7EXAMPLE',
                'secret' => 'wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY',
                'token' => false
            ],
        ]);
        $p = new PostObjectV4(
            $client,
            'sigv4examplebucket',
            [],
            [],
            "2015-12-29T01:00:00Z"
        );
        $a = $p->getFormInputs();
        $this->assertArrayNotHasKey('X-Amz-Security-Token', $a);
    }

    public function testSignsPostPolicyWithNullSecurityToken(): void
    {
        $client = new S3Client([
            'version' => 'latest',
            'region' => 'us-east-1',
            'credentials' => [
                'key' => 'AKIAIOSFODNN7EXAMPLE',
                'secret' => 'wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY',
                'token' => NULL
            ],
        ]);
        $p = new PostObjectV4(
            $client,
            'sigv4examplebucket',
            [],
            [],
            "2015-12-29T01:00:00Z"
        );
        $a = $p->getFormInputs();
        $this->assertArrayNotHasKey('X-Amz-Security-Token', $a);
    }

    /**
     * Executes the SigV4 POST example from the S3 documentation.
     *
     * @link http://docs.aws.amazon.com/AmazonS3/latest/API/sigv4-post-example.html
     */
    public function testSignsPostPolicyWithSecurityToken(): void
    {
        $_SERVER['aws_time'] = '20151229T0000Z';
        $options = [
            ["bucket" => 'sigv4examplebucket'],
            ["starts-with", '$key', "user/user1/"],
            ["acl" => "public-read"],
            ["success_action_redirect" =>
                "http://sigv4examplebucket.s3.amazonaws.com/successful_upload.html"],
            ["starts-with", '$Content-Type', "image/"],
            ["x-amz-meta-uuid" => "14365123651274"],
            ["x-amz-server-side-encryption" => "AES256"],
            ["starts-with", '$x-amz-meta-tag', ""],
        ];
        $inputs = [
            "bucket" => 'sigv4examplebucket',
            "key" => "user/user1/",
            "acl" => "public-read",
            "success_action_redirect" =>
                "http://sigv4examplebucket.s3.amazonaws.com/successful_upload.html",
            "Content-Type" => "image/",
            "x-amz-meta-uuid" => "14365123651274",
            "x-amz-server-side-encryption" => "AES256",
            "x-amz-meta-tag" => "",
        ];

        $client = new S3Client([
            'version' => 'latest',
            'region' => 'us-east-1',
            'credentials' => [
                'key'    => 'AKIAIOSFODNN7EXAMPLE',
                'secret' => 'wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY',
                'token'  => 'abJe44dFgDEXAMPLE'
            ],
        ]);

        $p = new PostObjectV4(
            $client,
            'sigv4examplebucket',
            $inputs,
            $options,
            "2015-12-29T01:00:00Z"
        );
        $a = $p->getFormInputs();

        $policy = 'eyJleHBpcmF0aW9uIjoiMjAxNS0xMi0yOVQwMTowMDowMFoiLCJ'
            . 'jb25kaXRpb25zIjpbeyJidWNrZXQiOiJzaWd2NGV4YW1wbGVidWNrZXQifSx'
            . 'bInN0YXJ0cy13aXRoIiwiJGtleSIsInVzZXJcL3VzZXIxXC8iXSx7ImFjbCI6'
            . 'InB1YmxpYy1yZWFkIn0seyJzdWNjZXNzX2FjdGlvbl9yZWRpcmVjdCI6Imh0d'
            . 'HA6XC9cL3NpZ3Y0ZXhhbXBsZWJ1Y2tldC5zMy5hbWF6b25hd3MuY29tXC9zdW'
            . 'NjZXNzZnVsX3VwbG9hZC5odG1sIn0sWyJzdGFydHMtd2l0aCIsIiRDb250ZW5'
            . '0LVR5cGUiLCJpbWFnZVwvIl0seyJ4LWFtei1tZXRhLXV1aWQiOiIxNDM2NTEy'
            . 'MzY1MTI3NCJ9LHsieC1hbXotc2VydmVyLXNpZGUtZW5jcnlwdGlvbiI6IkFFU'
            . 'zI1NiJ9LFsic3RhcnRzLXdpdGgiLCIkeC1hbXotbWV0YS10YWciLCIiXSx7In'
            . 'gtYW16LXNlY3VyaXR5LXRva2VuIjoiYWJKZTQ0ZEZnREVYQU1QTEUifSx7Ilg'
            . 'tQW16LURhdGUiOiIyMDE1MTIyOVQwMDAwWiJ9LHsiWC1BbXotQ3JlZGVudGlh'
            . 'bCI6IkFLSUFJT1NGT0ROTjdFWEFNUExFXC8yMDE1MTIyOVwvdXMtZWFzdC0xX'
            . 'C9zM1wvYXdzNF9yZXF1ZXN0In0seyJYLUFtei1BbGdvcml0aG0iOiJBV1M0LU'
            . 'hNQUMtU0hBMjU2In1dfQ==';

        $this->assertSame($policy, $a['Policy']);

        $this->assertSame(
            'ca86530c5c799e8fd3bf2013aaccc581bc34646d676c4b195d996b6723e2bb91',
            $a['X-Amz-Signature']
        );

        $this->assertSame(
            'abJe44dFgDEXAMPLE',
            $a['X-Amz-Security-Token']
        );
    }

    public function testDefaultExpirationHasWholeSeconds(): void
    {
        $before = time();
        $policy = $this->decodePolicy(
            new PostObjectV4($this->client, 'foo', [])
        );
        $after = time();

        $this->assertMatchesRegularExpression(
            '/^\d{4}-\d\d-\d\dT\d\d:\d\d:\d\dZ$/',
            $policy['expiration']
        );
        $expires = strtotime($policy['expiration']);
        $this->assertGreaterThanOrEqual($before + 3600, $expires);
        $this->assertLessThanOrEqual($after + 3600, $expires);
    }

    #[DataProvider('expirationProvider')]
    public function testWritesExpirationInWholeSeconds($expiration, $expected): void
    {
        $policy = $this->decodePolicy(
            new PostObjectV4($this->client, 'foo', [], [], $expiration)
        );

        $this->assertSame($expected, $policy['expiration']);
    }

    public static function expirationProvider(): array
    {
        return [
            'int timestamp' => [1893553445, '2030-01-02T03:04:05Z'],
            'float timestamp' => [1893553445.678901, '2030-01-02T03:04:05Z'],
            'date string' => ['2030-01-02T03:04:05Z', '2030-01-02T03:04:05Z'],
            'date string with fraction' => [
                '2030-01-02T03:04:05.678901Z',
                '2030-01-02T03:04:05Z',
            ],
            'DateTimeImmutable with microseconds' => [
                new \DateTimeImmutable('2030-01-02 03:04:05.678901 UTC'),
                '2030-01-02T03:04:05Z',
            ],
            'DateTime in another time zone' => [
                new \DateTime('2030-01-02 04:04:05.5 +01:00'),
                '2030-01-02T03:04:05Z',
            ],
            'invalid string' => ['not a date', '1970-01-01T00:00:00Z'],
        ];
    }

    public function testWritesRelativeExpirationInWholeSeconds(): void
    {
        $before = time();
        $policy = $this->decodePolicy(
            new PostObjectV4($this->client, 'foo', [], [], '+20 seconds')
        );
        $after = time();

        $this->assertMatchesRegularExpression(
            '/^\d{4}-\d\d-\d\dT\d\d:\d\d:\d\dZ$/',
            $policy['expiration']
        );
        $expires = strtotime($policy['expiration']);
        $this->assertGreaterThanOrEqual($before + 20, $expires);
        $this->assertLessThanOrEqual($after + 20, $expires);
    }

    public function testRejectsUnsupportedExpirationType(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new PostObjectV4($this->client, 'foo', [], [], []);
    }

    private function decodePolicy(PostObjectV4 $postObject): array
    {
        return json_decode(
            base64_decode($postObject->getFormInputs()['Policy']),
            true
        );
    }

    public function testClientAndBucketGetters(): void
    {
        $postObject = new PostObjectV4($this->client, 'foo', []);
        $this->assertSame($this->client, $postObject->getClient());
        $this->assertSame('foo', $postObject->getBucket());
        $postObject->setFormInput('a', 'b');
        $this->assertSame('b', $postObject->getFormInputs()['a']);
        $postObject->setFormAttribute('c', 'd');
        $this->assertSame('d', $postObject->getFormAttributes()['c']);
    }

    public function testCanHandleDomainsWithDots(): void
    {
        $postObject = new PostObjectV4($this->client, 'foo.bar', []);
        $formAttrs = $postObject->getFormAttributes();
        $this->assertSame(
            'https://s3.amazonaws.com/foo.bar',
            $formAttrs['action']
        );
    }

    #[DataProvider('virtualStyleProvider')]
    public function testCanHandleVirtualStyleEndpoint($endpoint, $bucket, $expected): void
    {
        $s3 = new S3Client([
            'version' => 'latest',
            'region' => 'us-east-1',
            'credentials' => [
                'key' => 'akid',
                'secret' => 'secret',
            ],
            'endpoint' => $endpoint,
            'bucket_endpoint' => true,
        ]);
        $postObject = new PostObjectV4($s3, $bucket, []);
        $formAttrs = $postObject->getFormAttributes();
        $this->assertSame($expected, $formAttrs['action']);
    }

    public static function virtualStyleProvider(): array
    {
        return [
            ['http://foo.s3.amazonaws.com', 'foo', 'http://foo.s3.amazonaws.com'],
            ['http://foo.s3.amazonaws.com', 'bar', 'http://bar.foo.s3.amazonaws.com'],
            ['http://s3.amazonaws.com', 'amazonaws', 'http://amazonaws.s3.amazonaws.com'],
            ['http://foo.bar.s3.amazonaws.com', 'foo.bar', 'http://foo.bar.s3.amazonaws.com'],
            ['http://foo.com', 'foo.com', 'http://foo.com.foo.com'],
        ];
    }

    #[DataProvider('pathStyleProvider')]
    public function testCanHandleForcedPathStyleEndpoint($endpoint, $bucket, $expected): void
    {
        $s3 = new S3Client([
            'version' => 'latest',
            'region' => 'us-east-1',
            'credentials' => [
                'key' => 'akid',
                'secret' => 'secret',
            ],
            'endpoint' => $endpoint,
            'use_path_style_endpoint' => true,
        ]);
        $postObject = new PostObjectV4($s3, $bucket, []);
        $formAttrs = $postObject->getFormAttributes();
        $this->assertSame($expected, $formAttrs['action']);
    }

    public static function pathStyleProvider(): array
    {
        return [
            ['http://s3.amazonaws.com', 'foo', 'http://s3.amazonaws.com/foo'],
            ['http://s3.amazonaws.com', 'foo.bar', 'http://s3.amazonaws.com/foo.bar'],
            ['http://foo.com', 'foo.com', 'http://foo.com/foo.com'],
        ];
    }
}
