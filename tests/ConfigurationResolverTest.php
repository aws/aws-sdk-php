<?php
namespace Aws\Test;

use Aws\Configuration\ConfigurationResolver;
use Yoast\PHPUnitPolyfills\TestCases\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

#[CoversClass(ConfigurationResolver::class)]
class ConfigurationResolverTest extends TestCase
{
    private static $configurationKey = 'foo_configuration_option';
    private static $originalEnv;

    private $boolIniFile = <<<EOT
[custom]
foo_configuration_option = false
[default]
foo_configuration_option = true
EOT;

    private $intIniFile = <<<EOT
[custom]
foo_configuration_option = 25
[default]
foo_configuration_option = 15
EOT;

    private $stringIniFile = <<<EOT
[custom]
foo_configuration_option = experimental
[default]
foo_configuration_option = standard
EOT;

    private $servicesIniFile = <<<EOT
[default]
foo_configuration_option = standard
services = my-services

[services my-services]
s3 = 
  endpoint_url = https://exmaple.com
EOT;

    public static function set_up_before_class()
    {
        self::$originalEnv = [
            'foo_configuration_option' => getenv(
                ConfigurationResolver::$envPrefix . strtoupper(self::$configurationKey)
            ) ?: '',
            'home' => getenv('HOME') ?: '',
            'profile' => getenv(ConfigurationResolver::ENV_PROFILE) ?: '',
            'config_file' => getenv(ConfigurationResolver::ENV_CONFIG_FILE) ?: '',
        ];
    }

    private function clearEnv()
    {
        putenv(
            ConfigurationResolver::$envPrefix . strtoupper(self::$configurationKey) . '='
        );
        putenv(ConfigurationResolver::ENV_PROFILE . '=');
        putenv(ConfigurationResolver::ENV_CONFIG_FILE . '=');

        $dir = sys_get_temp_dir() . '/.aws';

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        return $dir;
    }

    public static function tear_down_after_class()
    {
        putenv(ConfigurationResolver::$envPrefix . strtoupper(self::$configurationKey) . '=' .
            self::$originalEnv['foo_configuration_option']);
        putenv('HOME=' . self::$originalEnv['home']);
        putenv(ConfigurationResolver::ENV_PROFILE . '=' .
            self::$originalEnv['profile']);
        putenv(ConfigurationResolver::ENV_CONFIG_FILE . '=' .
            self::$originalEnv['config_file']);
    }

    public static function getEnvValues(): array
    {
        return [
            ['true', 'bool', true],
            ['false', 'bool', false],
            ['25', 'int', 25],
            ['some value', 'string', 'some value']
        ];
    }

    #[DataProvider('getEnvValues')]
    public function testRetrievesAndConvertsEnvironmentVariables($envValue, $type, $expected): void
    {
        $this->clearEnv();
        putenv(
            ConfigurationResolver::$envPrefix
            . strtoupper(self::$configurationKey)
            . '='
            . $envValue
        );
        $result = ConfigurationResolver::env(self::$configurationKey, $type);
        $this->assertSame($expected, $result);
    }

    public function testNoEnvReturnsNull(): void
    {
        $this->clearEnv();
        putenv(ConfigurationResolver::$envPrefix . strtoupper(self::$configurationKey));
        $result = ConfigurationResolver::env(self::$configurationKey, 'string');
        $this->assertNull($result);
    }

    public function testResolvesDefaultFromFallback(): void
    {
        $this->clearEnv();
        $result = ConfigurationResolver::resolve(
            self::$configurationKey,
            false,
            'bool'
        );
        $this->assertFalse($result);
    }

    public static function iniFileProvider(): array
    {
        $boolIniFile = <<<EOT
[custom]
foo_configuration_option = false
[default]
foo_configuration_option = true
EOT;

        $intIniFile = <<<EOT
[custom]
foo_configuration_option = 25
[default]
foo_configuration_option = 15
EOT;

        $stringIniFile = <<<EOT
[custom]
foo_configuration_option = experimental
[default]
foo_configuration_option = standard
EOT;

        return [
            [$boolIniFile, 'bool', true],
            [$intIniFile, 'int', 15],
            [$stringIniFile, 'string', 'standard'],
        ];
    }

    #[DataProvider('iniFileProvider')]
    public function testResolvesFromIniFileWithDefaultProfile($iniFile, $type, $expected): void
    {
        $dir = $this->clearEnv();
        file_put_contents($dir . '/config', $iniFile);
        putenv('HOME=' . dirname($dir));
        $result = ConfigurationResolver::ini(self::$configurationKey, $type);
        $this->assertSame($expected, $result);
        unlink($dir . '/config');
    }

    #[DataProvider('iniFileProvider')]
    public function testCreatesFromIniFileWithDifferentDefaultFilename($iniFile, $type, $expected): void
    {
        $dir = $this->clearEnv();
        putenv(ConfigurationResolver::ENV_CONFIG_FILE . '=' . $dir . "/alt_config");
        file_put_contents($dir . '/config', $iniFile);
        file_put_contents($dir . '/alt_config', $iniFile);
        putenv('HOME=' . dirname($dir));
        /** @var ConfigurationInterface $result */
        $result = $result = ConfigurationResolver::ini(self::$configurationKey, $type);
        $this->assertSame($expected, $result);
        unlink($dir . '/config');
        unlink($dir . '/alt_config');
    }

    public static function iniFileWithAltProfileProvider(): array
    {
        $boolIniFile = <<<EOT
[custom]
foo_configuration_option = false
[default]
foo_configuration_option = true
EOT;

        $intIniFile = <<<EOT
[custom]
foo_configuration_option = 25
[default]
foo_configuration_option = 15
EOT;

        $stringIniFile = <<<EOT
[custom]
foo_configuration_option = experimental
[default]
foo_configuration_option = standard
EOT;

        return [
            [$boolIniFile, 'bool', false],
            [$intIniFile, 'int', 25],
            [$stringIniFile, 'string', 'experimental'],
        ];
    }

    #[DataProvider('iniFileWithAltProfileProvider')]
    public function testCreatesFromIniFileWithSpecifiedProfile($iniFile, $type, $expected): void
    {
        $dir = $this->clearEnv();
        file_put_contents($dir . '/config', $iniFile);
        putenv('HOME=' . dirname($dir));
        putenv(ConfigurationResolver::ENV_PROFILE . '=custom');
        $result = ConfigurationResolver::ini(self::$configurationKey, $type);
        $this->assertEquals($expected, $result);
        unlink($dir . '/config');
    }

    public static function iniFileWithPrefixedProfileProvider(): array
    {
        $boolIniFile = <<<EOT
[profile custom]
foo_configuration_option = false
[default]
foo_configuration_option = true
EOT;

        $intIniFile = <<<EOT
[profile custom]
foo_configuration_option = 25
[default]
foo_configuration_option = 15
EOT;

        $stringIniFile = <<<EOT
[profile custom]
foo_configuration_option = experimental
[default]
foo_configuration_option = standard
EOT;

        return [
            [$boolIniFile, 'bool', false],
            [$intIniFile, 'int', 25],
            [$stringIniFile, 'string', 'experimental'],
        ];
    }

    /**
     * A non-default profile is written as [profile <name>] in the config file.
     * The old resolver looked up the bare section name and returned null for
     * these, which is the bug this covers. assertSame also locks in the
     * INI_SCANNER_TYPED coercion (bool/int stay typed, string stays string).
     */
    #[DataProvider('iniFileWithPrefixedProfileProvider')]
    public function testResolvesFromIniFileWithPrefixedProfile($iniFile, $type, $expected): void
    {
        $dir = $this->clearEnv();
        file_put_contents($dir . '/config', $iniFile);
        putenv('HOME=' . dirname($dir));
        putenv(ConfigurationResolver::ENV_PROFILE . '=custom');
        $result = ConfigurationResolver::ini(self::$configurationKey, $type);
        $this->assertSame($expected, $result);
        unlink($dir . '/config');
    }

    /**
     * When both the canonical [profile custom] and a bare [custom] section
     * exist, the prefixed section wins; the bare form is only a lenient
     * fallback for hand-written files.
     */
    public function testPrefixedProfileTakesPrecedenceOverBareSection(): void
    {
        $dir = $this->clearEnv();
        $ini = <<<EOT
[profile custom]
foo_configuration_option = prefixed
[custom]
foo_configuration_option = bare
EOT;
        file_put_contents($dir . '/config', $ini);
        putenv('HOME=' . dirname($dir));
        putenv(ConfigurationResolver::ENV_PROFILE . '=custom');
        $result = ConfigurationResolver::ini(self::$configurationKey, 'string');
        $this->assertSame('prefixed', $result);
        unlink($dir . '/config');
    }

    public function testEnsuresIniFileExists(): void
    {
        $this->clearEnv();
        putenv('HOME=/does/not/exist');
        $result = ConfigurationResolver::ini(self::$configurationKey, 'bool');
        $this->assertNull($result);
    }

    public function testReturnsNullIfProfileDoesNotExist(): void
    {
        $dir = $this->clearEnv();
        $ini = "[foo]";
        file_put_contents($dir . '/config', $ini);
        putenv('HOME=' . dirname($dir));
        $result = ConfigurationResolver::ini(self::$configurationKey, 'bool');
        $this->assertNull($result);
    }

    public function testReturnsNullIfIniFileIsEmpty(): void
    {
        $dir = $this->clearEnv();
        file_put_contents($dir . '/config', '');
        putenv('HOME=' . dirname($dir));
        $result = ConfigurationResolver::ini(self::$configurationKey, 'bool');
        $this->assertNull($result);
    }

    public function testEnsuresIniFileIsValid(): void
    {
        $dir = $this->clearEnv();
        file_put_contents($dir . '/config', "wef \n=\nwef");
        putenv('HOME=' . dirname($dir));
        $result = ConfigurationResolver::ini(self::$configurationKey, 'bool');
        $this->assertNull($result);
    }

    public function testReadsIniFileOnEveryCallOutsideCacheScope(): void
    {
        $dir = $this->clearEnv();
        putenv('HOME=' . dirname($dir));

        file_put_contents($dir . '/config', $this->stringIniFile);
        $this->assertSame(
            'standard',
            ConfigurationResolver::ini(self::$configurationKey, 'string')
        );

        file_put_contents($dir . '/config', $this->intIniFile);
        $this->assertSame(
            15,
            ConfigurationResolver::ini(self::$configurationKey, 'int')
        );
        unlink($dir . '/config');
    }

    public function testReusesParsedIniFileWithinCacheScope(): void
    {
        $dir = $this->clearEnv();
        putenv('HOME=' . dirname($dir));
        file_put_contents($dir . '/config', $this->stringIniFile);

        $results = ConfigurationResolver::withIniCache(function () use ($dir): array {
            $first = ConfigurationResolver::ini(self::$configurationKey, 'string');
            unlink($dir . '/config');
            $second = ConfigurationResolver::ini(self::$configurationKey, 'string');

            return [$first, $second];
        });

        $this->assertSame(['standard', 'standard'], $results);
        $this->assertNull(
            ConfigurationResolver::ini(self::$configurationKey, 'string')
        );
    }

    public function testCacheScopeKeepsFilesSeparate(): void
    {
        $dir = $this->clearEnv();
        file_put_contents($dir . '/string_config', $this->stringIniFile);
        file_put_contents($dir . '/int_config', $this->intIniFile);

        $results = ConfigurationResolver::withIniCache(function () use ($dir): array {
            return [
                ConfigurationResolver::ini(
                    self::$configurationKey,
                    'string',
                    null,
                    $dir . '/string_config'
                ),
                ConfigurationResolver::ini(
                    self::$configurationKey,
                    'int',
                    null,
                    $dir . '/int_config'
                ),
            ];
        });

        $this->assertSame(['standard', 15], $results);
        unlink($dir . '/string_config');
        unlink($dir . '/int_config');
    }

    public function testNestedCacheScopesKeepCacheUntilOutermostReturns(): void
    {
        $dir = $this->clearEnv();
        putenv('HOME=' . dirname($dir));
        file_put_contents($dir . '/config', $this->stringIniFile);

        $result = ConfigurationResolver::withIniCache(function () use ($dir) {
            ConfigurationResolver::withIniCache(function () {
                return ConfigurationResolver::ini(self::$configurationKey, 'string');
            });
            unlink($dir . '/config');

            return ConfigurationResolver::ini(self::$configurationKey, 'string');
        });

        $this->assertSame('standard', $result);
        $this->assertNull(
            ConfigurationResolver::ini(self::$configurationKey, 'string')
        );
    }

    public function testDiscardsCacheWhenCallableThrows(): void
    {
        $dir = $this->clearEnv();
        putenv('HOME=' . dirname($dir));
        file_put_contents($dir . '/config', $this->stringIniFile);

        try {
            ConfigurationResolver::withIniCache(function (): void {
                ConfigurationResolver::ini(self::$configurationKey, 'string');
                throw new \RuntimeException('boom');
            });
            $this->fail('Expected the exception to propagate.');
        } catch (\RuntimeException $e) {
            $this->assertSame('boom', $e->getMessage());
        }

        ConfigurationResolver::withIniCache(function () {
            return ConfigurationResolver::ini(self::$configurationKey, 'string');
        });
        file_put_contents($dir . '/config', $this->intIniFile);

        $this->assertSame(
            15,
            ConfigurationResolver::ini(self::$configurationKey, 'int')
        );
        unlink($dir . '/config');
    }

    public function testGetsHomeDirectoryForWindowsUsers(): void
    {
        putenv('HOME=');
        putenv('HOMEDRIVE=C:');
        putenv('HOMEPATH=\\Sean\\Home');
        $ref = new \ReflectionClass(ConfigurationResolver::class);
        $meth = $ref->getMethod('getHomeDir');
        $this->assertSame('C:\\Sean\\Home', $meth->invoke(null));
    }

    public function testSelectsEnvironmentOverIniConfiguration(): void
    {
        $dir = $this->clearEnv();
        putenv(
            ConfigurationResolver::$envPrefix
            . strtoupper(self::$configurationKey)
            . '=true'
        );
        file_put_contents($dir . '/config', $this->boolIniFile);
        putenv('HOME=' . dirname($dir));
        putenv(ConfigurationResolver::ENV_PROFILE . '=custom');
        $result = ConfigurationResolver::resolve(
            self::$configurationKey,
            false,
            'bool'
        );
        $this->assertTrue($result);
        unlink($dir . '/config');
    }

    public function testUsesIniWithUseAwsConfigFileTrue(): void
    {
        $dir = $this->clearEnv();
        file_put_contents($dir . '/config', $this->boolIniFile);
        putenv('HOME=' . dirname($dir));
        $result = ConfigurationResolver::resolve(
            self::$configurationKey,
            false,
            'bool',
            ['use_aws_shared_config_files' => true]
        );
        $this->assertTrue($result);
        unlink($dir . '/config');
    }

    public function testIgnoresIniWithUseAwsConfigFileFalse(): void
    {
        $dir = $this->clearEnv();
        file_put_contents($dir . '/config', $this->boolIniFile);
        putenv('HOME=' . dirname($dir));
        $result = ConfigurationResolver::resolve(
            self::$configurationKey,
            false,
            'bool',
            ['use_aws_shared_config_files' => false]
        );
        $this->assertFalse($result);
        unlink($dir . '/config');
    }

    public function testResolvesServiceEnv(): void
    {
        $dir = $this->clearEnv();
        putenv(
            ConfigurationResolver::$envPrefix
            . 'ENDPOINT_URL_S3'
            . '='
            . 'https://test.com'
        );
        file_put_contents($dir . '/config', $this->servicesIniFile);
        putenv('HOME=' . dirname($dir));
        $result = ConfigurationResolver::resolve(
            'endpoint_url_s3',
            '',
            'string',
            [
                'config_resolver_options' => [
                    'service' => 's3',
                    'key' => 'endpoint_url'
                ]
            ]
        );
        $this->assertSame('https://test.com', $result);
        putenv(
            ConfigurationResolver::$envPrefix
            . 'ENDPOINT_URL_S3'
            . '='
        );
    }

    public function testResolvesServiceIni(): void
    {
        $dir = $this->clearEnv();
        putenv(
            ConfigurationResolver::$envPrefix
            . 'ENDPOINT_URL'
            . '='
            . 'https://test.com'
        );
        file_put_contents($dir . '/config', $this->servicesIniFile);
        putenv('HOME=' . dirname($dir));
        $result = ConfigurationResolver::resolve(
            'endpoint_url_s3',
            '',
            'string',
            [
                'ini_resolver_options' => [
                    'section' => 'services',
                    'subsection' => 's3',
                    'key' => 'endpoint_url'
                ]
            ]
        );
        $this->assertSame('https://exmaple.com', $result);
        putenv(
            ConfigurationResolver::$envPrefix
            . 'ENDPOINT_URL'
            . '='
        );
    }

    /**
     * Same subsection resolution as testResolvesServiceIni, but the profile
     * that references the services section is a non-default [profile custom].
     * The old resolver read $data[$profile] without the prefix, so this path
     * was never exercised for a named profile.
     */
    public function testResolvesServiceIniForPrefixedProfile(): void
    {
        $dir = $this->clearEnv();
        $ini = <<<EOT
[profile custom]
services = my-services

[services my-services]
s3 = 
  endpoint_url = https://exmaple.com
EOT;
        file_put_contents($dir . '/config', $ini);
        putenv('HOME=' . dirname($dir));
        putenv(ConfigurationResolver::ENV_PROFILE . '=custom');
        $result = ConfigurationResolver::resolve(
            'endpoint_url_s3',
            '',
            'string',
            [
                'ini_resolver_options' => [
                    'section' => 'services',
                    'subsection' => 's3',
                    'key' => 'endpoint_url'
                ]
            ]
        );
        $this->assertSame('https://exmaple.com', $result);
        unlink($dir . '/config');
    }

    #[DataProvider('duplicateIniFileProvider')]
    public function testResolvesServiceIniWithDuplicateSections($ini): void
    {
        $dir = $this->clearEnv();
        putenv(
            ConfigurationResolver::$envPrefix
            . 'ENDPOINT_URL'
            . '='
            . 'https://test.com'
        );
        file_put_contents($dir . '/config', $ini);
        putenv('HOME=' . dirname($dir));
        $result = ConfigurationResolver::resolve(
            'endpoint_url_s3',
            '',
            'string',
            [
                'ini_resolver_options' => [
                    'section' => 'services',
                    'subsection' => 's3',
                    'key' => 'endpoint_url'
                ]
            ]
        );
        $this->assertSame('https://exmaple.com', $result);
        putenv(
            ConfigurationResolver::$envPrefix
            . 'ENDPOINT_URL'
            . '='
        );
    }

    public static function duplicateIniFileProvider(): array
    {
        return [
            [
                <<<EOT
[default]
foo_configuration_option = standard
services = my-services

[services my-services]
s3 = 
  endpoint_url = https://foo.com
foo = 
  bar_option = baz   

[services my-services]
s3 = 
  endpoint_url = https://exmaple.com
foo = 
  bar_option = foo  
EOT
            ],
            [
                <<<EOT
[default]
foo_configuration_option = standard
services = my-services

[services my-services]
s3 = 
  endpoint_url = https://foo.com
foo = 
  bar_option = baz   

[profile foo]
endpoint_url = https://bar.com

[services my-services]
s3 = 
  endpoint_url = https://exmaple.com
foo = 
  bar_option = foo  
EOT
            ]
        ];
    }
}
