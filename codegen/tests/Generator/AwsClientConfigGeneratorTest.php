<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Codegen\Tests\Generator;

use Aws\Codegen\Generator\AwsClientConfigGenerator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Smithy\Codegen\CodegenSettings;
use Smithy\Codegen\Model\SmithyModel;

/**
 * Verify service-specific AWS client configuration generation.
 */
final class AwsClientConfigGeneratorTest extends TestCase
{
    public function testGeneratesEndpointParametersAndStaticContext(): void
    {
        $model = $this->modelWithEndpointParameters();
        $settings = new CodegenSettings(
            namespace: 'Aws\\Generated\\Example',
            outputDir: '/tmp/aws-codegen-test',
            generateEndpointKeyBuilder: true
        );

        $file = (new AwsClientConfigGenerator(
            $model,
            $settings
        ))->generate('example.aws#ExampleService');

        self::assertStringContainsString(
            'public readonly ?string $bucket = null,',
            $file->content
        );
        self::assertStringContainsString(
            "'Bucket' => \$this->bucket",
            $file->content
        );
        self::assertStringContainsString(
            'ExampleEndpointBytecode::get()',
            $file->content
        );
        self::assertStringContainsString(
            'keyBuilder: ExampleEndpointKeyBuilder::build()',
            $file->content
        );
        self::assertStringNotContainsString(
            'public readonly string $region',
            $file->content
        );
        self::assertStringNotContainsString(
            'public readonly ?string $endpoint',
            $file->content
        );
        self::assertStringContainsString(
            'array $context = [],',
            $file->content
        );
        self::assertStringContainsString(
            'context: $context,',
            $file->content
        );
        self::assertStringContainsString(
            "?string \$endpoint = null,\n"
                . "        ?EndpointResolverInterface \$endpointResolver = null\n",
            $file->content
        );
        self::assertStringContainsString(
            "endpoint: \$endpoint,\n"
                . "            endpointResolver: \$endpointResolver\n",
            $file->content
        );
        self::assertStringContainsString(
            'endpointResolver: $this->endpointResolverForCopy($overrides)',
            $file->content
        );
        self::assertStringContainsString(
            'use Smithy\Client\Interceptor\InterceptorChain;',
            $file->content
        );
        self::assertStringContainsString(
            'use Smithy\Client\Plugin\PluginState;',
            $file->content
        );
        self::assertStringContainsString(
            'use Smithy\Core\Transport\TransportInterface;',
            $file->content
        );
        self::assertStringContainsString(
            'use Smithy\Http\Client\CurlClient;',
            $file->content
        );
        self::assertStringContainsString(
            'InterceptorChain $interceptors = new InterceptorChain(),',
            $file->content
        );
        self::assertStringContainsString(
            '?PluginState $pluginState = null,',
            $file->content
        );
        self::assertStringContainsString(
            '?TransportInterface $transport = null',
            $file->content
        );
        self::assertStringContainsString(
            'pluginState: $pluginState,',
            $file->content
        );
        self::assertStringContainsString(
            'transport: $transport',
            $file->content
        );
        self::assertStringContainsString(
            ': $this->getPluginState()',
            $file->content
        );
        self::assertStringContainsString(
            ': $this->interceptorChain,',
            $file->content
        );
        self::assertStringContainsString(
            'transport: $this->transportForCopy($overrides)',
            $file->content
        );
        self::assertStringNotContainsString(
            '$additional',
            $file->content
        );
        self::assertStringNotContainsString(
            'preservePath: true',
            $file->content
        );
        self::assertStringNotContainsString(
            'HttpPathLabelPolicy',
            $file->content
        );
    }

    public function testRequiredEndpointParameterWithoutDefaultIsOptional(): void
    {
        $model = $this->modelWithEndpointParameters()->toArray();
        $model['shapes']['example.aws#ExampleService']['traits'][
            'smithy.rules#endpointBdd'
        ]['parameters']['Plane'] = [
            'type' => 'string',
            'required' => true,
            'documentation' => 'Set on each operation.'
        ];
        $model['shapes']['example.aws#ExampleService']['traits'][
            'smithy.rules#endpointBdd'
        ]['parameters']['Strict'] = [
            'type' => 'boolean',
            'required' => true,
            'default' => true
        ];
        $settings = new CodegenSettings(
            namespace: 'Aws\\Generated\\Example',
            outputDir: '/tmp/aws-codegen-test'
        );

        $file = (new AwsClientConfigGenerator(
            SmithyModel::fromArray($model),
            $settings
        ))->generate('example.aws#ExampleService');

        self::assertStringContainsString(
            'public readonly ?string $plane = null,',
            $file->content
        );
        self::assertStringNotContainsString(
            'public readonly string $plane,',
            $file->content
        );
        self::assertStringContainsString(
            'public readonly bool $strict = true,',
            $file->content
        );
        self::assertStringContainsString(
            "'Plane' => \$this->plane",
            $file->content
        );
        self::assertLessThan(
            \strpos($file->content, 'public readonly ?string $plane'),
            \strpos($file->content, 'public readonly ?string $bucket'),
            'Endpoint parameters keep the order of the ruleset.'
        );
    }

    public function testStringArrayEndpointParameterDeclaresItsElementType(): void
    {
        $model = $this->modelWithEndpointParameters()->toArray();
        $parameters = &$model['shapes']['example.aws#ExampleService']['traits'][
            'smithy.rules#endpointBdd'
        ]['parameters'];
        $parameters['ResourceArnList'] = [
            'required' => false,
            'documentation' => 'ResourceArnList containing list of resource arns',
            'type' => 'stringArray'
        ];
        $parameters['Zones'] = [
            'type' => 'stringArray',
            'default' => ['first']
        ];
        unset($parameters);
        $settings = new CodegenSettings(
            namespace: 'Aws\\Generated\\Example',
            outputDir: '/tmp/aws-codegen-test'
        );

        $file = (new AwsClientConfigGenerator(
            SmithyModel::fromArray($model),
            $settings
        ))->generate('example.aws#ExampleService');

        self::assertStringContainsString(
            "        /**\n"
            . "         * ResourceArnList containing list of resource arns\n"
            . "         * @var list<string>|null\n"
            . "         */\n"
            . "        public readonly ?array \$resourceArnList = null,\n",
            $file->content
        );
        self::assertStringContainsString(
            "        /**\n"
            . "         * @var list<string>\n"
            . "         */\n"
            . "        public readonly array \$zones = ",
            $file->content
        );
        self::assertStringContainsString(
            "         * The bucket used for endpoint routing.\n"
            . "         */\n"
            . "        public readonly ?string \$bucket = null,\n",
            $file->content,
            'A string parameter gets no element type.'
        );
    }

    public function testGeneratesS3PathPreservationSettings(): void
    {
        $model = $this->modelWithEndpointParameters()->toArray();
        $traits = &$model['shapes']['example.aws#ExampleService']['traits'];
        $traits['aws.api#service']['sdkId'] = 'S3';
        unset($traits['aws.protocols#awsQuery']);
        $traits['aws.protocols#restXml'] = [
            'noErrorWrapping' => true
        ];
        $traits['smithy.api#xmlNamespace'] = [
            'uri' => 'http://s3.amazonaws.com/doc/2006-03-01/'
        ];
        $model = SmithyModel::fromArray($model);
        $settings = new CodegenSettings(
            namespace: 'Aws\\Generated\\S3',
            outputDir: '/tmp/aws-codegen-test',
            generateEndpointKeyBuilder: true
        );

        $file = (new AwsClientConfigGenerator(
            $model,
            $settings
        ))->generate('example.aws#ExampleService');

        self::assertStringContainsString(
            'use Smithy\\Protocol\\HttpPathLabelPolicy;',
            $file->content
        );
        self::assertStringContainsString(
            'use Smithy\\Protocol\\ProtocolSettings;',
            $file->content
        );
        self::assertStringContainsString(
            '$settings = new ProtocolSettings(',
            $file->content
        );
        self::assertStringContainsString(
            'HttpPathLabelPolicy::PreserveGreedySegments',
            $file->content
        );
        self::assertStringContainsString(
            "return new RestXmlClientProtocol(\n"
                . "            S3Service::instance(),\n"
                . "            \$settings\n"
                . '        );',
            $file->content
        );
        self::assertStringContainsString(
            'preservePath: true',
            $file->content
        );
    }

    public function testS3ControlDisablesHostPrefixInjectionByDefault(): void
    {
        $content = $this->generateForSdkId('S3 Control');

        $line = "        \$context += ['DisableHostPrefixInjection' => true];\n";
        self::assertSame(1, \substr_count($content, $line));
        // The parent constructor must get the context with the key.
        self::assertLessThan(
            \strpos($content, 'parent::__construct('),
            \strpos($content, $line)
        );
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function serviceWithHostPrefixInjectionProvider(): iterable
    {
        yield 'S3' => ['S3'];
        yield 'other service' => ['Example'];
        yield 'service id without the space' => ['S3Control'];
    }

    #[DataProvider('serviceWithHostPrefixInjectionProvider')]
    public function testOtherServicesKeepHostPrefixInjection(
        string $sdkId
    ): void
    {
        self::assertStringNotContainsString(
            'DisableHostPrefixInjection',
            $this->generateForSdkId($sdkId)
        );
    }

    /**
     * @return iterable<string, array{array<string, mixed>, mixed}>
     */
    public static function hostPrefixContextProvider(): iterable
    {
        yield 'no user value' => [[], true];
        yield 'user false' => [['DisableHostPrefixInjection' => false], false];
        yield 'user string false' => [
            ['DisableHostPrefixInjection' => 'false'],
            'false'
        ];
        yield 'user true' => [['DisableHostPrefixInjection' => true], true];
    }

    /**
     * @param array<string, mixed> $context
     */
    #[DataProvider('hostPrefixContextProvider')]
    public function testUserValueForHostPrefixInjectionWins(
        array $context,
        mixed $expected
    ): void
    {
        $content = $this->generateForSdkId('S3 Control');
        self::assertSame(
            1,
            \preg_match(
                '/^\s*(\$context [^\n]*DisableHostPrefixInjection[^\n]*;)$/m',
                $content,
                $match
            )
        );
        $statement = $match[1] ?? null;
        self::assertIsString($statement);

        // Run the generated statement on a user context.
        $other = ['Other' => 'kept'];
        $context += $other;
        eval($statement);

        self::assertSame($expected, $context['DisableHostPrefixInjection']);
        self::assertSame('kept', $context['Other']);
    }

    private function generateForSdkId(string $sdkId): string
    {
        $model = $this->modelWithEndpointParameters()->toArray();
        $model['shapes']['example.aws#ExampleService']['traits'][
            'aws.api#service'
        ]['sdkId'] = $sdkId;

        return (new AwsClientConfigGenerator(
            SmithyModel::fromArray($model),
            new CodegenSettings(
                namespace: 'Aws\\Generated\\Example',
                outputDir: '/tmp/aws-codegen-test',
                generateEndpointKeyBuilder: true
            )
        ))->generate('example.aws#ExampleService')->content;
    }

    private function modelWithEndpointParameters(): SmithyModel
    {
        $model = \json_decode(
            (string) \file_get_contents(
                __DIR__ . '/../fixtures/aws-query-model.json'
            ),
            true,
            512,
            JSON_THROW_ON_ERROR
        );
        $model['shapes']['example.aws#ExampleService']['traits'][
            'smithy.rules#endpointBdd'
        ] = [
            'parameters' => [
                'Region' => [
                    'type' => 'string',
                    'builtIn' => 'AWS::Region',
                    'required' => true
                ],
                'UseFIPS' => [
                    'type' => 'boolean',
                    'builtIn' => 'AWS::UseFIPS',
                    'default' => false
                ],
                'Endpoint' => [
                    'type' => 'string',
                    'builtIn' => 'SDK::Endpoint'
                ],
                'Bucket' => [
                    'type' => 'string',
                    'documentation' => 'The bucket used for endpoint routing.'
                ]
            ]
        ];

        return SmithyModel::fromJson(
            \json_encode($model, JSON_THROW_ON_ERROR)
        );
    }
}
