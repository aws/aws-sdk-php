<?php
namespace Aws\Test;

use Aws;
use Aws\MockHandler;
use Aws\Result;
use Aws\S3\S3Client;
use PHPUnit\Framework\Attributes\CoversFunction;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

#[CoversFunction('Aws\recursive_dir_iterator')]
#[CoversFunction('Aws\or_chain')]
#[CoversFunction('Aws\load_compiled_json')]
#[CoversFunction('Aws\constantly')]
#[CoversFunction('Aws\filter')]
#[CoversFunction('Aws\map')]
#[CoversFunction('Aws\flatmap')]
#[CoversFunction('Aws\partition')]
#[CoversFunction('Aws\describe_type')]
#[CoversFunction('Aws\dir_iterator')]
#[CoversFunction('Aws\default_http_handler')]
#[CoversFunction('Aws\serialize')]
#[CoversFunction('Aws\manifest')]
#[CoversFunction('Aws\is_valid_hostname')]
#[CoversFunction('Aws\is_valid_hostlabel')]
#[CoversFunction('Aws\parse_ini_file')]
#[CoversFunction('Aws\parse_ini_section_with_subsections')]
#[CoversFunction('Aws\is_associative')]
#[CoversFunction('Aws\detach_on_close_stream')]
class FunctionsTest extends TestCase
{
    public function testCreatesRecursiveDirIterator(): void
    {
        $iter = Aws\recursive_dir_iterator(__DIR__);
        $this->assertInstanceOf('Iterator', $iter);
        $files = array_map(realpath(...), iterator_to_array($iter));
        $this->assertContains(realpath(__FILE__), $files);
    }

    public function testCreatesNonRecursiveDirIterator(): void
    {
        $iter = Aws\dir_iterator(__DIR__);
        $this->assertInstanceOf('Iterator', $iter);
        $files = iterator_to_array($iter);
        $this->assertContains('FunctionsTest.php', $files);
    }

    public function testComposesOrFunctions(): void
    {
        $a = function ($a, $b): null { return null;};
        $b = function ($a, $b): string { return $a . $b; };
        $c = function ($a, $b): string { return 'C'; };
        $comp = Aws\or_chain($a, $b, $c);
        $this->assertSame('+-', $comp('+', '-'));
    }

    public function testReturnsNullWhenNonResolve(): void
    {
        $called = [];
        $a = function () use (&$called): void { $called[] = 'a'; };
        $b = function () use (&$called): void { $called[] = 'b'; };
        $c = function () use (&$called): void { $called[] = 'c'; };
        $comp = Aws\or_chain($a, $b, $c);
        $this->assertNull($comp());
        $this->assertEquals(['a', 'b', 'c'], $called);
    }

    public function testCreatesConstantlyFunctions(): void
    {
        $fn = Aws\constantly('foo');
        $this->assertSame('foo', $fn());
    }

    public function testUsesJsonCompiler(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Aws\load_compiled_json('/path/to/not/here.json');
    }

    public function testUsesPhpCompilationOfJsonIfPossible(): void
    {
        $soughtData = ['foo' => 'bar'];
        $jsonPath = sys_get_temp_dir() . '/some-file-name-' . time() . '.json';

        file_put_contents($jsonPath, json_encode($soughtData), LOCK_EX);

        $this->assertSame($soughtData, Aws\load_compiled_json($jsonPath));

        file_put_contents($jsonPath, 'INVALID JSON', LOCK_EX);

        file_put_contents(
            "$jsonPath.php",
            '<?php return ' . var_export($soughtData, true) . ';',
            LOCK_EX
        );

        $this->assertSame($soughtData, Aws\load_compiled_json($jsonPath));
    }

    public function testOnlyLoadsCompiledJsonOnce(): void
    {
        $soughtData = ['foo' => 'bar'];
        $jsonPath = sys_get_temp_dir() . '/some-file-name-' . uniqid('', true) . '.json';
        $compiledPath = "{$jsonPath}.php";

        file_put_contents($jsonPath, json_encode($soughtData), LOCK_EX);

        $this->assertSame($soughtData, Aws\load_compiled_json($jsonPath));

        file_put_contents($jsonPath, 'INVALID JSON', LOCK_EX);
        file_put_contents(
            $compiledPath,
            '<?php return ' . var_export($soughtData, true) . ';',
            LOCK_EX
        );

        $this->assertSame($soughtData, Aws\load_compiled_json($jsonPath));

        unlink($jsonPath);
        unlink($compiledPath);

        $this->assertSame($soughtData, Aws\load_compiled_json($jsonPath));
    }

    public function testFilter(): void
    {
        $data = [0, 1, 2, 3, 4];
        $func = function ($v): int { return $v % 2; };
        $result = \Aws\filter($data, $func);
        $this->assertEquals([1, 3], iterator_to_array($result));
    }

    public function testMap(): void
    {
        $data = [0, 1, 2, 3, 4];
        $result = \Aws\map($data, function ($v): int|float { return $v + 1; });
        $this->assertEquals([1, 2, 3, 4, 5], iterator_to_array($result));
    }

    public function testFlatMap(): void
    {
        $data = ['Hello', 'World'];
        $xf = function ($value): array { return str_split($value); };
        $result = \Aws\flatmap($data, $xf);
        $this->assertEquals(
            ['H', 'e', 'l', 'l', 'o', 'W', 'o', 'r', 'l', 'd'],
            iterator_to_array($result)
        );
    }

    public function testPartition(): void
    {
        $data = [1, 2, 3, 4, 5];
        $result = \Aws\partition($data, 2);
        $this->assertEquals([[1, 2], [3, 4], [5]], iterator_to_array($result));
    }

    public function testDescribeObject(): void
    {
        $obj = new \stdClass();
        $this->assertSame('object(stdClass)', Aws\describe_type($obj));
    }

    public function testDescribeArray(): void
    {
        $arr = [0, 1, 2];
        $this->assertSame('array(3)', Aws\describe_type($arr));
    }

    public function testDescribeDoubleToFloat(): void
    {
        if (PHP_VERSION_ID >= 80500) {
            $this->markTestSkipped(
                'Non-canonical casts are deprecated in version 8.5 and up'
            );
        }

        $double = (double) 1.3;
        $this->assertSame('float(1.3)', Aws\describe_type($double));
    }

    public function testDescribeType(): void
    {
        $this->assertSame('int(1)', Aws\describe_type(1));
        $this->assertSame('string(4) "test"', Aws\describe_type("test"));
    }

    public function testGuzzleHttpHandler(): void
    {
        if (!class_exists('GuzzleHttp\Handler\StreamHandler')) {
            $this->markTestSkipped();
        }
        $this->assertInstanceOf(
            Aws\Handler\Guzzle\GuzzleHandler::class,
            Aws\default_http_handler()
        );
    }

    public function testGuzzleHttpHandlerWithTransportSharing(): void
    {
        if (!class_exists('GuzzleHttp\Handler\StreamHandler')) {
            $this->markTestSkipped();
        }
        $this->assertInstanceOf(
            Aws\Handler\Guzzle\GuzzleHandler::class,
            Aws\default_http_handler('none')
        );
        $this->assertInstanceOf(
            Aws\Handler\Guzzle\GuzzleHandler::class,
            Aws\default_http_handler('persistent_prefer')
        );
    }

    public function testSerializesHttpRequests(): void
    {
        $mock = new MockHandler([new Result([])]);
        $conf = [
            'region'  => 'us-east-1',
            'version' => 'latest',
            'credentials' => [
                'key'    => 'foo',
                'secret' => 'bar'
            ],
            'handler' => $mock,
            'signature_version' => 'v4',
        ];

        $client = new S3Client($conf);
        $command = $client->getCommand('PutObject', [
            'Bucket' => 'foo',
            'Key'    => 'bar',
            'Body'   => '123'
        ]);
        $request = \Aws\serialize($command);
        $this->assertSame('/bar', $request->getRequestTarget());
        $this->assertSame('PUT', $request->getMethod());
        $this->assertSame('foo.s3.amazonaws.com', $request->getHeaderLine('Host'));
        $this->assertTrue($request->hasHeader('Authorization'));
        $this->assertTrue($request->hasHeader('X-Amz-Content-Sha256'));
        $this->assertTrue($request->hasHeader('X-Amz-Date'));
        $this->assertSame('123', (string) $request->getBody());
    }

    public function testLoadsManifest(): void
    {
        $this->assertNotNull(Aws\manifest());
    }

    public function testServiceManifest(): void
    {
        $manifest = Aws\manifest('s3');
        $data = [
            'namespace' => 'S3',
            'versions'  => [
                'latest'     => '2006-03-01',
                '2006-03-01' => '2006-03-01'
            ],
            'endpoint'  => 's3',
            'serviceIdentifier' => 's3'
        ];
        $this->assertEquals($data, $manifest);
    }

    public function testAliasManifest(): void
    {
        $manifest = Aws\manifest('iotdataplane');
        $data = [
            'namespace' => 'IotDataPlane',
            'versions'  => [
                'latest'     => '2015-05-28',
                '2015-05-28' => '2015-05-28'
            ],
            'endpoint'  => 'data.iot',
            'serviceIdentifier' => 'iot_data_plane'
        ];
        $this->assertEquals($data, $manifest);
    }

    public function testInvalidManifest(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Aws\manifest('notarealservicename');
    }

    #[DataProvider('getHostnameTestCases')]
    public function testValidatesHostnames($hostname, $expected): void
    {
        $this->assertEquals($expected, Aws\is_valid_hostname($hostname));
    }

    public static function getHostnameTestCases(): array
    {
        return [
            ['a', true],
            ['a.', true],
            ['0', true],
            ['1.2.3.4', true],
            ['a.b', true],
            ['a.b.c.d.e', true],
            ['a.b.c.d.e.', true],
            ['a-b.c-d', true],
            ['a--b.c--d', true],
            ['a b', false],
            ['a..b', false],
            ['a.b ', false],
            ['a-.b', false],
            ['-a.b', false],
            ['.a.b', false],
            ['<a', false],
            ['(a', false],
            ['a>', false],
            ['a)', false],
            ['.', false],
            [' ', false],
            ['-', false],
            ['', false],
            [str_repeat('a', 63), true],
            [str_repeat('a', 64), false],
            [
                str_repeat('a', 63) . '.' . str_repeat('a', 63) . '.'
                    . str_repeat('a', 63) . '.' . str_repeat('a', 61),
                true
            ],
            [
                str_repeat('a', 63) . '.' . str_repeat('a', 63) . '.'
                    . str_repeat('a', 63) . '.' . str_repeat('a', 62),
                false
            ],
        ];
    }

    /**
     * @param string $label
     * @param bool $expected
     */
    #[DataProvider('getHostlabelTestCases')]
    public function testValidatesHostlabels($label, $expected): void
    {
        $this->assertEquals($expected, Aws\is_valid_hostlabel($label));
    }

    public static function getHostlabelTestCases(): array
    {
        return [
            ['us-west-2', true],
            ['a', true],
            ['a.b', false],
            ['2-us-west', true],
            ['1-us-west-2', true],
            ['42', true],
            ['us_west_2', false],
            ['-west-2', false],
            ['@uncoolwebsite.com', false],
            ['a-b.c-d', false],
            ['a--b', true],
            ['a b', false],
            ['<a', false],
            ['a>', false],
            [' ', false],
            ['-', false],
            ['', false],
            [str_repeat('a', 63), true],
            [str_repeat('a', 64), false],
            ['us-west-2-certainly-this-label-must-be-longer-than-63-characters-by-now', false],
        ];
    }

    #[DataProvider('getIniFileTestCases')]
    public function testParsesIniFile($ini, $expected): void
    {
        $tmpFile = sys_get_temp_dir() . '/test.ini';
        file_put_contents($tmpFile, $ini);
        $this->assertEquals(
            $expected,
            Aws\parse_ini_file($tmpFile, true, INI_SCANNER_RAW)
        );
        unlink($tmpFile);
    }

    public static function getIniFileWithEqualsTestCases(): array
    {
        $credentialProcess = 'ada credentials print'
            . ' --account=123456789 --role=Admin';
        $endpointUrl = 'https://example.com?foo=bar&baz=qux';

        return [
            [
                INI_SCANNER_NORMAL,
                [
                    'credential_process' => $credentialProcess,
                    'endpoint_url' => $endpointUrl,
                    'use_fips_endpoint' => '',
                    'max_attempts' => '3',
                    'quoted' => 'a=b',
                    'commented_bool' => '',
                ],
            ],
            [
                INI_SCANNER_RAW,
                [
                    'credential_process' => $credentialProcess,
                    'endpoint_url' => $endpointUrl,
                    'use_fips_endpoint' => 'false',
                    'max_attempts' => '3',
                    'quoted' => "'a=b'",
                    'commented_bool' => 'false',
                ],
            ],
            [
                INI_SCANNER_TYPED,
                [
                    'credential_process' => $credentialProcess,
                    'endpoint_url' => $endpointUrl,
                    'use_fips_endpoint' => false,
                    'max_attempts' => 3,
                    'quoted' => 'a=b',
                    'commented_bool' => false,
                ],
            ],
        ];
    }

    #[DataProvider('getIniFileWithEqualsTestCases')]
    public function testParsesIniFileValuesContainingEquals(
        int $scannerMode,
        array $expected
    ): void
    {
        $tmpFile = sys_get_temp_dir() . '/test.ini';
        $ini = <<<EOT
[default]
credential_process = ada credentials print --account=123456789 --role=Admin
endpoint_url = https://example.com?foo=bar&baz=qux
use_fips_endpoint = false
max_attempts = 3
quoted = 'a=b'
commented_bool = false; comment=value
EOT;
        file_put_contents($tmpFile, $ini);

        $result = Aws\parse_ini_file($tmpFile, true, $scannerMode);

        $this->assertSame(['default' => $expected], $result);
        unlink($tmpFile);
    }

    public static function getQuotedIniFileTestCases(): array
    {
        return [
            [INI_SCANNER_NORMAL],
            [INI_SCANNER_TYPED],
        ];
    }

    #[DataProvider('getQuotedIniFileTestCases')]
    public function testPreservesQuotedIniValuesContainingEquals(
        int $scannerMode
    ): void
    {
        $environmentVariable = 'AWS_SDK_PHP_INI_TEST_HOST';
        $originalValue = getenv($environmentVariable);
        putenv($environmentVariable . '=example.com');
        $tmpFile = tempnam(sys_get_temp_dir(), 'test.ini');
        $ini = <<<'EOT'
[default]
paths["a=b"] = /tmp/ca.pem
unquoted_paths[a=b] = /tmp/unquoted-ca.pem
ca_bundle = C:\certs\"bundle.pem"
credential_process = ada credentials print --account=123456789 --role=Admin
interpolated = "https://${AWS_SDK_PHP_INI_TEST_HOST}/?foo=bar"
escaped = "a=\"b=c\""
single_quoted_path = 'C:\certs\'
    ; note = "not a real value
multiline = "foo=bar
x=y=z
baz"
prefixed_multiline = prefix "first
x=y=z
last"
escaped_multiline = prefix\"first
x=y=z
last"
quoted_process = "/opt/credential helper" --account=123456789
escaped_double_quote = helper --label=foo\"bar --account=123456789
escaped_single_quote = helper --label=O\'Reilly --account=123456789
escaped_backslashes = helper --label=foo\\"bar" --account=123456789
windows_command = C:\tools\"credential helper.exe" --account=123456789
url = https://example.com/?name=O'Reilly
separate_quoted_arguments = '/opt/credential helper' --account=123 --role='Admin'
EOT;
        file_put_contents($tmpFile, $ini);

        try {
            $result = Aws\parse_ini_file($tmpFile, true, $scannerMode);

            $this->assertSame(
                [
                    'default' => [
                        'paths' => [
                            'a=b' => '/tmp/ca.pem',
                        ],
                        'unquoted_paths' => [
                            'a=b' => '/tmp/unquoted-ca.pem',
                        ],
                        'ca_bundle' => "C:\\certs\\bundle.pem",
                        'credential_process' => 'ada credentials print'
                            . ' --account=123456789 --role=Admin',
                        'interpolated' => 'https://example.com/?foo=bar',
                        'escaped' => 'a="b=c"',
                        'single_quoted_path' => "C:\\certs\\",
                        'multiline' => implode(
                            PHP_EOL,
                            ['foo=bar', 'x=y=z', 'baz']
                        ),
                        'prefixed_multiline' => implode(
                            PHP_EOL,
                            ['prefixfirst', 'x=y=z', 'last']
                        ),
                        'escaped_multiline' => implode(
                            PHP_EOL,
                            ["prefix\\first", 'x=y=z', 'last']
                        ),
                        'quoted_process' => '"/opt/credential helper"'
                            . ' --account=123456789',
                        'escaped_double_quote' => "helper --label=foo\\\"bar"
                            . ' --account=123456789',
                        'escaped_single_quote' => "helper --label=O\\'Reilly"
                            . ' --account=123456789',
                        'escaped_backslashes' => 'helper --label=foo\\\\"bar"'
                            . ' --account=123456789',
                        'windows_command' => "C:\\tools\\\"credential helper.exe\""
                            . ' --account=123456789',
                        'url' => "https://example.com/?name=O'Reilly",
                        'separate_quoted_arguments' => "'/opt/credential helper'"
                            . " --account=123 --role='Admin'",
                    ],
                ],
                $result
            );
        } finally {
            unlink($tmpFile);
            putenv(
                $originalValue === false
                    ? $environmentVariable
                    : $environmentVariable . '=' . $originalValue
            );
        }
    }

    public static function getIniFileTestCases(): array
    {
        return [
            [
                <<<EOT
[default]
foo_key = bar
baz_key = qux
[custom]
foo_key = bar-custom
baz_key = qux-custom
EOT
                ,
                [
                    'default' => [
                        'foo_key' => 'bar',
                        'baz_key' => 'qux',
                    ],
                    'custom' => [
                        'foo_key' => 'bar-custom',
                        'baz_key' => 'qux-custom',
                    ]
                ]
            ],
            [
                <<<EOT
[default]
;Full-line comment = ignored
#Full-line comment = ignored
foo_key = bar;Inline comment = ignored
baz_key = qux
*star_key = not_ignored
EOT
                ,
                [
                    'default' => [
                        'foo_key' => 'bar',
                        'baz_key' => 'qux',
                        '*star_key' => 'not_ignored'
                    ],
                ],
            ],
        ];
    }

    #[DataProvider('getIniFileServiceTestCases')]
    public function testParsesIniSectionsWithSubsections($ini, $expected): void
    {
        $tmpFile = sys_get_temp_dir() . '/test.ini';
        file_put_contents($tmpFile, $ini);
        $this->assertEquals(
            $expected,
            Aws\parse_ini_section_with_subsections($tmpFile, 'services my-services')
        );
        unlink($tmpFile);
    }

    public static function getIniFileServiceTestCases(): array
    {
        return [
            [
                <<<EOT
[services my-services]
s3 =
  endpoint_url = https://exmaple.com
elastic_beanstalk =
  endpoint_url = https://exmaple.com
[default]
foo_key = bar
baz_key = qux
[custom]
foo_key = bar-custom
baz_key = qux-custom
EOT
                ,
                [
                    's3' => [
                        'endpoint_url' => 'https://exmaple.com'
                    ],
                    'elastic_beanstalk' => [
                        'endpoint_url' => 'https://exmaple.com',
                    ]
                ]
            ],
            'optional whitespace around equals sign' => [
                <<<EOT
[services my-services]
s3=
  endpoint_url=http://localhost:4567
dynamodb =
  endpoint_url =http://localhost:8000
sqs =
  endpoint_url= http://localhost:9324/?foo=bar
[default]
foo_key = bar
EOT
                ,
                [
                    's3' => [
                        'endpoint_url' => 'http://localhost:4567'
                    ],
                    'dynamodb' => [
                        'endpoint_url' => 'http://localhost:8000'
                    ],
                    'sqs' => [
                        'endpoint_url' => 'http://localhost:9324/?foo=bar'
                    ]
                ]
            ],
            'empty indented property is a setting, not a subsection' => [
                <<<EOT
[services my-services]
s3 =
  endpoint_url = https://exmaple.com
  use_fips_endpoint =
  region = us-west-2
dynamodb =
  endpoint_url=http://localhost:8000
  endpoint_url_empty=
	tab_indented =
  use_fips_endpoint =
[default]
foo_key = bar
EOT
                ,
                [
                    's3' => [
                        'endpoint_url' => 'https://exmaple.com',
                        'use_fips_endpoint' => '',
                        'region' => 'us-west-2',
                    ],
                    'dynamodb' => [
                        'endpoint_url' => 'http://localhost:8000',
                        'endpoint_url_empty' => '',
                        'tab_indented' => '',
                        'use_fips_endpoint' => '',
                    ]
                ]
            ]
        ];
    }

    #[DataProvider('isAssociativeProvider')]
    public function testIsAssociative($array, $expected): void
    {
        $result = Aws\is_associative($array);
        $this->assertEquals($expected, $result);
    }

    public static function isAssociativeProvider(): array
    {
        return [
           [[], false],
            [['foo' => 'bar'], true],
            [[1, 2, 3, 5], false],
            [['foo', 'bar', 'baz'], false],
            [['1' => 1, '2' => 2, '3'], true],
            [['0' => 0, '1' => 2], false],
            [[0 => 1, 1 => 2], false],
            [[1 => 0, 2 => 2], true],
        ];
    }

    public function testDetachOnCloseStreamLeavesResourceOpenAfterClose(): void
    {
        $fp = fopen('php://memory', 'r+');
        $stream = \GuzzleHttp\Psr7\Utils::streamFor($fp);

        $decorated = Aws\detach_on_close_stream($stream);
        $decorated->close();

        $this->assertTrue(is_resource($fp));
        fclose($fp);
    }

    public function testDetachOnCloseStreamLeavesResourceOpenAfterDestruct(): void
    {
        $fp = fopen('php://memory', 'r+');
        $stream = \GuzzleHttp\Psr7\Utils::streamFor($fp);

        $decorated = Aws\detach_on_close_stream($stream);
        unset($decorated, $stream);
        gc_collect_cycles();

        $this->assertTrue(is_resource($fp));
        fclose($fp);
    }

    public function testDetachOnCloseStreamPassesThroughReads(): void
    {
        $fp = fopen('php://memory', 'r+');
        fwrite($fp, 'hello');
        fseek($fp, 0);

        $stream = \GuzzleHttp\Psr7\Utils::streamFor($fp);
        $decorated = Aws\detach_on_close_stream($stream);

        $this->assertSame('hello', (string) $decorated);

        $decorated->close();
        fclose($fp);
    }
}
