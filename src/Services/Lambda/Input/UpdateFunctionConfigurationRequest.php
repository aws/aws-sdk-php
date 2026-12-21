<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\AcceleratorConfig;
use Aws\Services\Lambda\Shape\CapacityProviderConfig;
use Aws\Services\Lambda\Shape\DeadLetterConfig;
use Aws\Services\Lambda\Shape\DurableConfig;
use Aws\Services\Lambda\Shape\Environment;
use Aws\Services\Lambda\Shape\EphemeralStorage;
use Aws\Services\Lambda\Shape\FunctionRuntimeConfig;
use Aws\Services\Lambda\Shape\ImageConfig;
use Aws\Services\Lambda\Shape\LoggingConfig;
use Aws\Services\Lambda\Shape\Runtime;
use Aws\Services\Lambda\Shape\SnapStart;
use Aws\Services\Lambda\Shape\TracingConfig;
use Aws\Services\Lambda\Shape\VpcConfig;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class UpdateFunctionConfigurationRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FUNCTION_NAME;
    private static Schema $SCHEMA_ROLE;
    private static Schema $SCHEMA_HANDLER;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_TIMEOUT;
    private static Schema $SCHEMA_MEMORY_SIZE;
    private static Schema $SCHEMA_VPC_CONFIG;
    private static Schema $SCHEMA_ENVIRONMENT;
    private static Schema $SCHEMA_RUNTIME;
    private static Schema $SCHEMA_DEAD_LETTER_CONFIG;
    private static Schema $SCHEMA_KMS_KEY_ARN;
    private static Schema $SCHEMA_TRACING_CONFIG;
    private static Schema $SCHEMA_REVISION_ID;
    private static Schema $SCHEMA_LAYERS;
    private static Schema $SCHEMA_FILE_SYSTEM_CONFIGS;
    private static Schema $SCHEMA_IMAGE_CONFIG;
    private static Schema $SCHEMA_EPHEMERAL_STORAGE;
    private static Schema $SCHEMA_SNAP_START;
    private static Schema $SCHEMA_LOGGING_CONFIG;
    private static Schema $SCHEMA_CAPACITY_PROVIDER_CONFIG;
    private static Schema $SCHEMA_DURABLE_CONFIG;
    private static Schema $SCHEMA_RUNTIME_CONFIG;
    private static Schema $SCHEMA_ACCELERATOR_CONFIG;

    public readonly ?Runtime $runtime;

    /**
     * @param ?string $functionName The name or ARN of the Lambda function. Name formats Function name – my-function.
     *        Function ARN – arn:aws:lambda:us-west-2:123456789012:function:my-function. Partial ARN –
     *        123456789012:function:my-function. The length constraint applies only to the full ARN. If you specify only the
     *        function name, it is limited to 64 characters in length.
     * @param ?string $role The Amazon Resource Name (ARN) of the function's execution role.
     * @param ?string $handler The name of the method within your code that Lambda calls to run your function. Handler is
     *        required if the deployment package is a .zip file archive. The format includes the file name. It can also
     * include
     *        namespaces and other qualifiers, depending on the runtime. For more information, see Lambda programming model.
     * @param ?string $description A description of the function.
     * @param ?int $timeout The amount of time (in seconds) that Lambda allows a function to run before stopping it. The
     *        default is 3 seconds, and the maximum allowed value is 1,800 seconds. For functions using Lambda Managed
     * Instances,
     *        asynchronous invocations and event source mapping invocations (except Amazon MQ and Amazon DocumentDB) support
     * a
     *        maximum allowed value of 5,400 seconds (90 minutes). For more information, see Lambda execution environment.
     * @param ?int $memorySize The amount of memory available to the function at runtime. Increasing the function memory
     *        also increases its CPU allocation. The default value is 128 MB. The value can be any multiple of 1 MB.
     * @param ?VpcConfig $vpcConfig For network connectivity to Amazon Web Services resources in a VPC, specify a list of
     *        security groups and subnets in the VPC. When you connect a function to a VPC, it can access resources and the
     *        internet only through that VPC. For more information, see Configuring a Lambda function to access resources in
     * a VPC.
     * @param ?Environment $environment Environment variables that are accessible from function code during execution.
     * @param ?Runtime $runtime The identifier of the function's runtime. Runtime is required if the deployment package is a
     *        .zip file archive. Specifying a runtime results in an error if you're deploying a function using a container
     * image.
     *        The following list includes deprecated runtimes. Lambda blocks creating new functions and updating existing
     * functions
     *        shortly after each runtime is deprecated. For more information, see Runtime use after deprecation. For a list
     * of all
     *        currently supported runtimes, see Supported runtimes.
     * @param ?DeadLetterConfig $deadLetterConfig A dead-letter queue configuration that specifies the queue or topic where
     *        Lambda sends asynchronous events when they fail processing. For more information, see Dead-letter queues.
     * @param ?string $kMSKeyArn The ARN of the Key Management Service (KMS) customer managed key that's used to encrypt the
     *        following resources: The function's environment variables. The function's Lambda SnapStart snapshots. When
     * used with
     *        SourceKMSKeyArn, the unzipped version of the .zip deployment package that's used for function invocations. For
     * more
     *        information, see Specifying a customer managed key for Lambda. The optimized version of the container image
     * that's
     *        used for function invocations. Note that this is not the same key that's used to protect your container image
     * in the
     *        Amazon Elastic Container Registry (Amazon ECR). For more information, see Function lifecycle. If you don't
     * provide a
     *        customer managed key, Lambda uses an Amazon Web Services owned key or an Amazon Web Services managed key.
     * @param ?TracingConfig $tracingConfig Set Mode to Active to sample and trace a subset of incoming requests with X-Ray.
     * @param ?string $revisionId Update the function only if the revision ID matches the ID that's specified. Use this
     *        option to avoid modifying a function that has changed since you last read it.
     * @param list<string>|null $layers
     * @param list<\Aws\Services\Lambda\Shape\FileSystemConfig>|null $fileSystemConfigs
     * @param ?ImageConfig $imageConfig Container image configuration values that override the values in the container image
     *        Docker file.
     * @param ?EphemeralStorage $ephemeralStorage The size of the function's /tmp directory in MB. The default value is 512,
     *        but can be any whole number between 512 and 10,240 MB. For functions that use AcceleratorConfig, the maximum
     * is
     *        32,768 MB. For more information, see Configuring ephemeral storage (console).
     * @param ?SnapStart $snapStart The function's SnapStart setting.
     * @param ?LoggingConfig $loggingConfig The function's Amazon CloudWatch Logs configuration settings.
     * @param ?CapacityProviderConfig $capacityProviderConfig Configuration for the capacity provider that manages compute
     *        resources for Lambda functions.
     * @param ?DurableConfig $durableConfig Configuration settings for durable functions, including execution timeout,
     *        retention period for execution history, and an optional ARN of the Key Management Service (KMS) customer
     * managed key
     *        that is used to encrypt your durable execution's payload data, including input, output, and error payloads.
     * @param ?FunctionRuntimeConfig $runtimeConfig The customer-managed runtime configuration for your function. Specifies
     *        the customer-managed runtime and the runtime alias that your function uses.
     * @param ?AcceleratorConfig $acceleratorConfig The accelerator resource settings for a Lambda execution environment,
     *        including the amount of accelerator memory to allocate. To use an accelerator, the function must also have a
     * capacity
     *        provider configuration (CapacityProviderConfig) for Lambda Managed Instances.
     */
    public function __construct(
        public readonly ?string $functionName = null,
        public readonly ?string $role = null,
        public readonly ?string $handler = null,
        public readonly ?string $description = null,
        public readonly ?int $timeout = null,
        public readonly ?int $memorySize = null,
        public readonly ?VpcConfig $vpcConfig = null,
        public readonly ?Environment $environment = null,
        Runtime|string|null $runtime = null,
        public readonly ?DeadLetterConfig $deadLetterConfig = null,
        public readonly ?string $kMSKeyArn = null,
        public readonly ?TracingConfig $tracingConfig = null,
        public readonly ?string $revisionId = null,
        public readonly ?array $layers = null,
        public readonly ?array $fileSystemConfigs = null,
        public readonly ?ImageConfig $imageConfig = null,
        public readonly ?EphemeralStorage $ephemeralStorage = null,
        public readonly ?SnapStart $snapStart = null,
        public readonly ?LoggingConfig $loggingConfig = null,
        public readonly ?CapacityProviderConfig $capacityProviderConfig = null,
        public readonly ?DurableConfig $durableConfig = null,
        public readonly ?FunctionRuntimeConfig $runtimeConfig = null,
        public readonly ?AcceleratorConfig $acceleratorConfig = null
    ) {
        $this->runtime = $runtime === null || $runtime instanceof Runtime ? $runtime : Runtime::fromValue($runtime);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::updateFunctionConfigurationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FUNCTION_NAME = $m[0];
        self::$SCHEMA_ROLE = $m[1];
        self::$SCHEMA_HANDLER = $m[2];
        self::$SCHEMA_DESCRIPTION = $m[3];
        self::$SCHEMA_TIMEOUT = $m[4];
        self::$SCHEMA_MEMORY_SIZE = $m[5];
        self::$SCHEMA_VPC_CONFIG = $m[6];
        self::$SCHEMA_ENVIRONMENT = $m[7];
        self::$SCHEMA_RUNTIME = $m[8];
        self::$SCHEMA_DEAD_LETTER_CONFIG = $m[9];
        self::$SCHEMA_KMS_KEY_ARN = $m[10];
        self::$SCHEMA_TRACING_CONFIG = $m[11];
        self::$SCHEMA_REVISION_ID = $m[12];
        self::$SCHEMA_LAYERS = $m[13];
        self::$SCHEMA_FILE_SYSTEM_CONFIGS = $m[14];
        self::$SCHEMA_IMAGE_CONFIG = $m[15];
        self::$SCHEMA_EPHEMERAL_STORAGE = $m[16];
        self::$SCHEMA_SNAP_START = $m[17];
        self::$SCHEMA_LOGGING_CONFIG = $m[18];
        self::$SCHEMA_CAPACITY_PROVIDER_CONFIG = $m[19];
        self::$SCHEMA_DURABLE_CONFIG = $m[20];
        self::$SCHEMA_RUNTIME_CONFIG = $m[21];
        self::$SCHEMA_ACCELERATOR_CONFIG = $m[22];
        return self::$SCHEMA = $s;
    }

    /**
     * Get the shape schema for this instance.
     */
    public function getSchema(): Schema
    {
        return self::schema();
    }

    /**
     * Serialize the shape to the desired wire format.
     *
     * @return void
     */
    public function serialize(ShapeSerializerInterface $serializer, int $idx): void
    {
        $serializer->serializeStruct(self::schema(), $this, $idx);
    }

    /**
     * Serialize the shape members to the desired wire format.
     *
     * @return void
     */
    public function serializeMembers(ShapeSerializerInterface $serializer): void
    {
        if (isset($this->functionName)) {
            $serializer->serializeString(self::$SCHEMA_FUNCTION_NAME, $this->functionName, 0);
        }
        if (isset($this->role)) {
            $serializer->serializeString(self::$SCHEMA_ROLE, $this->role, 1);
        }
        if (isset($this->handler)) {
            $serializer->serializeString(self::$SCHEMA_HANDLER, $this->handler, 2);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 3);
        }
        if (isset($this->timeout)) {
            $serializer->serializeInteger(self::$SCHEMA_TIMEOUT, $this->timeout, 4);
        }
        if (isset($this->memorySize)) {
            $serializer->serializeInteger(self::$SCHEMA_MEMORY_SIZE, $this->memorySize, 5);
        }
        if (isset($this->vpcConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_VPC_CONFIG, $this->vpcConfig, 6);
        }
        if (isset($this->environment)) {
            $serializer->serializeStruct(self::$SCHEMA_ENVIRONMENT, $this->environment, 7);
        }
        if (isset($this->runtime)) {
            $serializer->serializeString(self::$SCHEMA_RUNTIME, $this->runtime->value, 8);
        }
        if (isset($this->deadLetterConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_DEAD_LETTER_CONFIG, $this->deadLetterConfig, 9);
        }
        if (isset($this->kMSKeyArn)) {
            $serializer->serializeString(self::$SCHEMA_KMS_KEY_ARN, $this->kMSKeyArn, 10);
        }
        if (isset($this->tracingConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_TRACING_CONFIG, $this->tracingConfig, 11);
        }
        if (isset($this->revisionId)) {
            $serializer->serializeString(self::$SCHEMA_REVISION_ID, $this->revisionId, 12);
        }
        if (isset($this->layers)) {
            $serializer->serializeList(self::$SCHEMA_LAYERS, $this->layers, 13);
        }
        if (isset($this->fileSystemConfigs)) {
            $serializer->serializeList(self::$SCHEMA_FILE_SYSTEM_CONFIGS, $this->fileSystemConfigs, 14);
        }
        if (isset($this->imageConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_IMAGE_CONFIG, $this->imageConfig, 15);
        }
        if (isset($this->ephemeralStorage)) {
            $serializer->serializeStruct(self::$SCHEMA_EPHEMERAL_STORAGE, $this->ephemeralStorage, 16);
        }
        if (isset($this->snapStart)) {
            $serializer->serializeStruct(self::$SCHEMA_SNAP_START, $this->snapStart, 17);
        }
        if (isset($this->loggingConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_LOGGING_CONFIG, $this->loggingConfig, 18);
        }
        if (isset($this->capacityProviderConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_CAPACITY_PROVIDER_CONFIG, $this->capacityProviderConfig, 19);
        }
        if (isset($this->durableConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_DURABLE_CONFIG, $this->durableConfig, 20);
        }
        if (isset($this->runtimeConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_RUNTIME_CONFIG, $this->runtimeConfig, 21);
        }
        if (isset($this->acceleratorConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_ACCELERATOR_CONFIG, $this->acceleratorConfig, 22);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->functionName,
            1 => $this->role,
            2 => $this->handler,
            3 => $this->description,
            4 => $this->timeout,
            5 => $this->memorySize,
            6 => $this->vpcConfig,
            7 => $this->environment,
            8 => $this->runtime,
            9 => $this->deadLetterConfig,
            10 => $this->kMSKeyArn,
            11 => $this->tracingConfig,
            12 => $this->revisionId,
            13 => $this->layers,
            14 => $this->fileSystemConfigs,
            15 => $this->imageConfig,
            16 => $this->ephemeralStorage,
            17 => $this->snapStart,
            18 => $this->loggingConfig,
            19 => $this->capacityProviderConfig,
            20 => $this->durableConfig,
            21 => $this->runtimeConfig,
            22 => $this->acceleratorConfig,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->functionName,
            $this->role,
            $this->handler,
            $this->description,
            $this->timeout,
            $this->memorySize,
            $this->vpcConfig,
            $this->environment,
            $this->runtime,
            $this->deadLetterConfig,
            $this->kMSKeyArn,
            $this->tracingConfig,
            $this->revisionId,
            $this->layers,
            $this->fileSystemConfigs,
            $this->imageConfig,
            $this->ephemeralStorage,
            $this->snapStart,
            $this->loggingConfig,
            $this->capacityProviderConfig,
            $this->durableConfig,
            $this->runtimeConfig,
            $this->acceleratorConfig
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
