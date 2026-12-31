<?php
namespace Aws\Test\Api\Serializer;

use Aws\Api\Serializer\QuerySerializer;
use Aws\Api\Service;
use Aws\Command;
use Aws\EndpointV2\EndpointDefinitionProvider;
use Aws\EndpointV2\EndpointProviderV2;
use Aws\EndpointV2\Ruleset\RulesetEndpoint;
use Aws\Test\UsesServiceTrait;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(QuerySerializer::class)]
class QuerySerializerTest extends TestCase
{
    use UsesServiceTrait;

    public function testSerializesEmptyLists(): void
    {
        $service = new Service(
            [
                'metadata'=> [
                    'protocol'   => 'query',
                    'apiVersion' => '1'
                ],
                'operations' => [
                    'foo' => [
                        'http' => ['httpMethod' => 'POST'],
                        'input' => [
                            'type' => 'structure',
                            'members' => [
                                'baz' => [
                                    'type' => 'list',
                                    'member' => ['type' => 'string']
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            function (): void {}
        );

        $q = new QuerySerializer($service, 'http://foo.com');
        $cmd = new Command('foo', ['baz' => []]);
        $request = $q($cmd);
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('http://foo.com/', (string) $request->getUri());
        $this->assertSame(['25'], $request->getHeader('Content-Length'));
        $this->assertSame('Action=foo&Version=1&baz=', (string) $request->getBody());
    }

    public function testDoesNotOverrideScheme(): void
    {
        $service = new Service(
            [
                'metadata'=> [
                    'protocol'   => 'query',
                    'apiVersion' => '1',
                    'serviceIdentifier' => 'foo'
                ],
                'operations' => [
                    'foo' => [
                        'http' => ['httpMethod' => 'POST'],
                        'input' => [
                            'type' => 'structure',
                            'members' => [
                                'baz' => [
                                    'type' => 'list',
                                    'member' => ['type' => 'string']
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            function (): void {}
        );

        $q = new QuerySerializer($service, 'http://foo.com');
        $cmd = new Command('foo', ['baz' => []]);
        $endpoint = new RulesetEndpoint('https://foo.com');
        $request = $q($cmd, $endpoint);
        $this->assertSame('http://foo.com/', (string) $request->getUri());
    }

    public function testPreservesSubSecondTimestampPrecision(): void
    {
        $service = new Service(
            [
                'metadata'=> [
                    'protocol'   => 'query',
                    'apiVersion' => '1'
                ],
                'operations' => [
                    'foo' => [
                        'http' => ['httpMethod' => 'POST'],
                        'input' => [
                            'type' => 'structure',
                            'members' => [
                                'iso' => ['type' => 'timestamp'],
                                'epoch' => [
                                    'type' => 'timestamp',
                                    'timestampFormat' => 'unixTimestamp'
                                ],
                                'whole' => ['type' => 'timestamp'],
                            ]
                        ]
                    ]
                ]
            ],
            function (): void {}
        );

        $q = new QuerySerializer($service, 'http://foo.com');
        $dt = new \DateTimeImmutable('2024-01-01T12:00:00.123456Z');
        $request = $q(new Command('foo', [
            'iso' => $dt,
            'epoch' => $dt,
            'whole' => new \DateTimeImmutable('2024-01-01T12:00:00Z'),
        ]));

        $this->assertSame(
            'Action=foo&Version=1'
                . '&iso=2024-01-01T12%3A00%3A00.123456Z'
                . '&epoch=1704110400.123456'
                . '&whole=2024-01-01T12%3A00%3A00Z',
            (string) $request->getBody()
        );
    }
}
