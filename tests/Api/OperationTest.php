<?php
namespace Aws\Test\Api;

use Aws\Api\Shape;
use Aws\Api\ShapeMap;
use Aws\Api\Operation;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Operation::class)]
class OperationTest extends TestCase
{
    public function testCreatesDefaultMethodAndUri(): void
    {
        $o = new Operation([], new ShapeMap([]));
        $this->assertSame('POST', $o->getHttp()['method']);
        $this->assertSame('/', $o->getHttp()['requestUri']);
    }

    public function testReturnsEmptyShapes(): void
    {
        $o = new Operation([], new ShapeMap([]));
        $this->assertInstanceOf(Shape::class, $o->getInput());
        $this->assertInstanceOf(Shape::class, $o->getOutput());
        $this->assertIsArray($o->getErrors());
    }

    public function testReturnsInputShape(): void
    {
        $o = new Operation([
            'input' => ['shape' => 'i']
        ], new ShapeMap([
            'i' => ['type' => 'structure']
        ]));
        $i = $o->getInput();
        $this->assertInstanceOf(Shape::class, $i);
        $this->assertSame('structure', $i->getType());
        $this->assertSame($i, $o->getInput());
    }

    public function testReturnsOutputShape(): void
    {
        $o = new Operation([
            'output' => ['shape' => 'os']
        ], new ShapeMap([
            'os' => ['type' => 'structure']
        ]));
        $os = $o->getOutput();
        $this->assertInstanceOf(Shape::class, $os);
        $this->assertSame('structure', $os->getType());
        $this->assertSame($os, $o->getOutput());
    }

    public function testReturnsErrorsShapeArray(): void
    {
        $o = new Operation([
            'errors' =>[['shape' => 'a'], ['shape' => 'b']]
        ], new ShapeMap([
            'a' => ['type' => 'structure'],
            'b' => ['type' => 'list'],
        ]));
        $e = $o->getErrors();
        $this->assertIsArray($e);
        $this->assertInstanceOf(Shape::class , $e[0]);
        $this->assertInstanceOf(Shape::class, $e[1]);
        $this->assertSame('structure', $e[0]->getType());
        $this->assertSame('list', $e[1]->getType());
    }

    public function testErrorsDoesNotCreateReferences(): void
    {
        $o = new Operation([
            'errors' =>[['shape' => 'a'], ['shape' => 'b']]
        ], new ShapeMap([
            'a' => ['type' => 'structure'],
            'b' => ['type' => 'list'],
        ]));
        $errors = $o->getErrors();
        $errorsCopy = $errors;
        $errorsCopy[0]['a_copy'] = $errorsCopy[0]['a'];
        $errorsCopy[0]['a'] = 'test';
        $this->assertSame('structure', $errors[0]->getType());
    }

    public function testGetStaticContextParams(): void
    {
        $params = ['Foo' => ['value' => 'bar']];
        $o = new Operation([
            'staticContextParams' => $params
        ], new ShapeMap([
            'i' => ['type' => 'structure']
        ]));
        $staticContextParams = $o->getStaticContextParams();
        $this->assertEquals(
            $params,
            $staticContextParams
        );
    }

    public function testGetContextParams(): void
    {
        $expected = [
          'Foo' => [
              'shape' => 'Foo',
              'type' => 'string'
          ]
        ];
        $o = new Operation([
            'input' => ['shape' => 'FooOperationRequest']
        ], new ShapeMap([
            'FooOperationRequest' => [
                'type' => 'structure',
                'members' => [
                    'Foo' => [
                        'shape' => 'Foo',
                        'contextParam' => [
                            'name' => 'Foo'
                        ]
                    ]
                ]
            ],
            'Foo' => [
                'type' => 'string'
            ]
        ]));

        $contextParams = $o->getContextParams();
        $this->assertEquals(
           $expected,
           $contextParams
        );
    }

    public function testGetOperationContextParams(): void
    {
        $definition = [
            "input" => ["shape" => "ListOfObjectsOperationRequest"],
            "operationContextParams" => [
                "stringArrayParam" => [
                    "path" => "nested.listOfObjects[*].key"
                ]
            ],
            "http" => [
                "method" => "POST",
                "requestUri" => "/"
            ]
        ];
        $operation = new Operation(
            $definition,
            new ShapeMap([
                "ListOfObjectsOperationRequest" => [
                    "type" => "structure",
                    "members" => [
                        "nested" => ["shape" => "Nested"]
                    ]
                ],
                "Nested" => [
                    "type" => "structure",
                    "members" => [
                        "listOfObjects" => ["shape" => "ListOfObjects"]
                    ]
                ],
                "ListOfObjects" => [
                    "type" => "list",
                    "member" => ["shape" => "ObjectMember"]
                ]
            ])
        );

        $operationContextParams = $operation->getOperationContextParams();
        $this->assertSame($definition['operationContextParams'], $operationContextParams);
    }

    public function testContextParamsFollowInputReplacement(): void
    {
        $o = new Operation(
            ['input' => ['shape' => 'FooRequest']],
            new ShapeMap([
                'FooRequest' => [
                    'type' => 'structure',
                    'members' => [
                        'Foo' => ['shape' => 'Str', 'contextParam' => ['name' => 'Foo']],
                    ],
                ],
                'BarRequest' => [
                    'type' => 'structure',
                    'members' => [
                        'Bar' => ['shape' => 'Str', 'contextParam' => ['name' => 'Bar']],
                    ],
                ],
                'Str' => ['type' => 'string'],
            ])
        );
        $this->assertSame(['Foo'], array_keys($o->getContextParams()));

        $o['input'] = ['shape' => 'BarRequest'];

        $this->assertSame(['Bar'], array_keys($o->getInput()->getMembers()));
        $this->assertSame(
            ['Bar' => ['shape' => 'Bar', 'type' => 'string']],
            $o->getContextParams()
        );
    }

    public function testContextParamsFollowInputShapeMutation(): void
    {
        $o = new Operation(
            ['input' => ['shape' => 'FooRequest']],
            new ShapeMap([
                'FooRequest' => [
                    'type' => 'structure',
                    'members' => [
                        'Foo' => ['shape' => 'Str', 'contextParam' => ['name' => 'Foo']],
                    ],
                ],
                'Str' => ['type' => 'string'],
            ])
        );
        $this->assertSame(['Foo'], array_keys($o->getContextParams()));

        $o->getInput()['members'] = [
            'Bar' => ['shape' => 'Str', 'contextParam' => ['name' => 'Bar']],
        ];

        $this->assertSame(['Bar'], array_keys($o->getInput()->getMembers()));
        $this->assertSame(
            ['Bar' => ['shape' => 'Bar', 'type' => 'string']],
            $o->getContextParams()
        );
    }

    public function testContextParamsFollowMemberContextParamMutation(): void
    {
        $o = new Operation(
            ['input' => ['shape' => 'FooRequest']],
            new ShapeMap([
                'FooRequest' => [
                    'type' => 'structure',
                    'members' => [
                        'Foo' => ['shape' => 'Str', 'contextParam' => ['name' => 'Foo']],
                    ],
                ],
                'Str' => ['type' => 'string'],
            ])
        );
        $member = $o->getInput()->getMember('Foo');
        $this->assertSame(['Foo'], array_keys($o->getContextParams()));

        $member['contextParam'] = ['name' => 'Renamed'];
        $this->assertSame(['name' => 'Renamed'], $member->getContextParam());
        $this->assertSame(
            ['Renamed' => ['shape' => 'Foo', 'type' => 'string']],
            $o->getContextParams()
        );

        unset($member['contextParam']);
        $this->assertNull($member->getContextParam());
        $this->assertSame([], $o->getContextParams());
    }

    public function testStaticContextParamsFollowDefinitionChange(): void
    {
        $o = new Operation(
            ['staticContextParams' => ['Foo' => ['value' => 'a']]],
            new ShapeMap([])
        );

        $o['staticContextParams'] = ['Foo' => ['value' => 'b']];
        $this->assertSame(['Foo' => ['value' => 'b']], $o->getStaticContextParams());

        unset($o['staticContextParams']);
        $this->assertSame([], $o->getStaticContextParams());
    }

    public function testOperationContextParamsFollowDefinitionChange(): void
    {
        $o = new Operation([], new ShapeMap([]));
        $this->assertSame([], $o->getOperationContextParams());

        $params = ['Keys' => ['path' => 'items[*].key']];
        $o['operationContextParams'] = $params;

        $this->assertSame($params, $o->getOperationContextParams());
    }
}
