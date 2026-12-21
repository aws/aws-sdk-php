<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\AcceleratorConfig;
use Aws\Services\Lambda\Shape\CapacityProviderConfig;
use Aws\Services\Lambda\Shape\DeadLetterConfig;
use Aws\Services\Lambda\Shape\DurableConfig;
use Aws\Services\Lambda\Shape\EnvironmentResponse;
use Aws\Services\Lambda\Shape\EphemeralStorage;
use Aws\Services\Lambda\Shape\FunctionRuntimeConfig;
use Aws\Services\Lambda\Shape\ImageConfigResponse;
use Aws\Services\Lambda\Shape\LastUpdateStatus;
use Aws\Services\Lambda\Shape\LastUpdateStatusReasonCode;
use Aws\Services\Lambda\Shape\LoggingConfig;
use Aws\Services\Lambda\Shape\PackageType;
use Aws\Services\Lambda\Shape\Runtime;
use Aws\Services\Lambda\Shape\RuntimeVersionConfig;
use Aws\Services\Lambda\Shape\SnapStartResponse;
use Aws\Services\Lambda\Shape\State;
use Aws\Services\Lambda\Shape\StateReasonCode;
use Aws\Services\Lambda\Shape\TenancyConfig;
use Aws\Services\Lambda\Shape\TracingConfigResponse;
use Aws\Services\Lambda\Shape\VpcConfigResponse;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Details about a function's configuration.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class FunctionConfiguration implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#FunctionConfiguration';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CODE_SIZE;
    private static Schema $SCHEMA_FUNCTION_NAME;
    private static Schema $SCHEMA_FUNCTION_ARN;
    private static Schema $SCHEMA_RUNTIME;
    private static Schema $SCHEMA_ROLE;
    private static Schema $SCHEMA_HANDLER;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_TIMEOUT;
    private static Schema $SCHEMA_MEMORY_SIZE;
    private static Schema $SCHEMA_LAST_MODIFIED;
    private static Schema $SCHEMA_CODE_SHA256;
    private static Schema $SCHEMA_VERSION;
    private static Schema $SCHEMA_VPC_CONFIG;
    private static Schema $SCHEMA_DEAD_LETTER_CONFIG;
    private static Schema $SCHEMA_ENVIRONMENT;
    private static Schema $SCHEMA_KMS_KEY_ARN;
    private static Schema $SCHEMA_TRACING_CONFIG;
    private static Schema $SCHEMA_MASTER_ARN;
    private static Schema $SCHEMA_REVISION_ID;
    private static Schema $SCHEMA_LAYERS;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_REASON;
    private static Schema $SCHEMA_STATE_REASON_CODE;
    private static Schema $SCHEMA_LAST_UPDATE_STATUS;
    private static Schema $SCHEMA_LAST_UPDATE_STATUS_REASON;
    private static Schema $SCHEMA_LAST_UPDATE_STATUS_REASON_CODE;
    private static Schema $SCHEMA_FILE_SYSTEM_CONFIGS;
    private static Schema $SCHEMA_SIGNING_PROFILE_VERSION_ARN;
    private static Schema $SCHEMA_SIGNING_JOB_ARN;
    private static Schema $SCHEMA_PACKAGE_TYPE;
    private static Schema $SCHEMA_IMAGE_CONFIG_RESPONSE;
    private static Schema $SCHEMA_ARCHITECTURES;
    private static Schema $SCHEMA_EPHEMERAL_STORAGE;
    private static Schema $SCHEMA_SNAP_START;
    private static Schema $SCHEMA_RUNTIME_VERSION_CONFIG;
    private static Schema $SCHEMA_LOGGING_CONFIG;
    private static Schema $SCHEMA_TENANCY_CONFIG;
    private static Schema $SCHEMA_CAPACITY_PROVIDER_CONFIG;
    private static Schema $SCHEMA_CONFIG_SHA256;
    private static Schema $SCHEMA_DURABLE_CONFIG;
    private static Schema $SCHEMA_RUNTIME_CONFIG;
    private static Schema $SCHEMA_ACCELERATOR_CONFIG;

    public readonly int $codeSize;
    public readonly ?Runtime $runtime;
    public readonly ?State $state;
    public readonly ?StateReasonCode $stateReasonCode;
    public readonly ?LastUpdateStatus $lastUpdateStatus;
    public readonly ?LastUpdateStatusReasonCode $lastUpdateStatusReasonCode;
    public readonly ?PackageType $packageType;

    /**
     * @param ?int $codeSize The size of the function's deployment package, in bytes.
     * @param ?string $functionName The name of the function.
     * @param ?string $functionArn The function's Amazon Resource Name (ARN).
     * @param ?Runtime $runtime The identifier of the function's runtime. Runtime is required if the deployment package is a
     *        .zip file archive. Specifying a runtime results in an error if you're deploying a function using a container
     * image.
     *        The following list includes deprecated runtimes. Lambda blocks creating new functions and updating existing
     * functions
     *        shortly after each runtime is deprecated. For more information, see Runtime use after deprecation. For a list
     * of all
     *        currently supported runtimes, see Supported runtimes.
     * @param ?string $role The function's execution role.
     * @param ?string $handler The function that Lambda calls to begin running your function.
     * @param ?string $description The function's description.
     * @param ?int $timeout The amount of time in seconds that Lambda allows a function to run before stopping it.
     * @param ?int $memorySize The amount of memory available to the function at runtime.
     * @param ?string $lastModified The date and time that the function was last updated, in ISO-8601 format
     *        (YYYY-MM-DDThh:mm:ss.sTZD).
     * @param ?string $codeSha256 The SHA256 hash of the function's deployment package.
     * @param ?string $version The version of the Lambda function.
     * @param ?VpcConfigResponse $vpcConfig The function's networking configuration.
     * @param ?DeadLetterConfig $deadLetterConfig The function's dead letter queue.
     * @param ?EnvironmentResponse $environment The function's environment variables. Omitted from CloudTrail logs.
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
     * @param ?TracingConfigResponse $tracingConfig The function's X-Ray tracing configuration.
     * @param ?string $masterArn For Lambda@Edge functions, the ARN of the main function.
     * @param ?string $revisionId The latest updated revision of the function or alias.
     * @param list<\Aws\Services\Lambda\Shape\Layer>|null $layers
     * @param ?State $state The current state of the function. When the state is Inactive, you can reactivate the function
     *        by invoking it.
     * @param ?string $stateReason The reason for the function's current state.
     * @param ?StateReasonCode $stateReasonCode The reason code for the function's current state. When the code is Creating,
     *        you can't invoke or modify the function.
     * @param ?LastUpdateStatus $lastUpdateStatus The status of the last update that was performed on the function. This is
     *        first set to Successful after function creation completes.
     * @param ?string $lastUpdateStatusReason The reason for the last update that was performed on the function.
     * @param ?LastUpdateStatusReasonCode $lastUpdateStatusReasonCode The reason code for the last update that was performed
     *        on the function.
     * @param list<\Aws\Services\Lambda\Shape\FileSystemConfig>|null $fileSystemConfigs
     * @param ?string $signingProfileVersionArn The ARN of the signing profile version.
     * @param ?string $signingJobArn The ARN of the signing job.
     * @param ?PackageType $packageType The type of deployment package. Set to Image for container image and set Zip for
     *        .zip file archive.
     * @param ?ImageConfigResponse $imageConfigResponse The function's image configuration values.
     * @param list<\Aws\Services\Lambda\Shape\Architecture>|null $architectures
     * @param ?EphemeralStorage $ephemeralStorage The size of the function's /tmp directory in MB. The default value is 512,
     *        but can be any whole number between 512 and 10,240 MB. For functions that use AcceleratorConfig, the maximum
     * is
     *        32,768 MB. For more information, see Configuring ephemeral storage (console).
     * @param ?SnapStartResponse $snapStart Set ApplyOn to PublishedVersions to create a snapshot of the initialized
     *        execution environment when you publish a function version. For more information, see Improving startup
     * performance
     *        with Lambda SnapStart.
     * @param ?RuntimeVersionConfig $runtimeVersionConfig The ARN of the runtime and any errors that occured.
     * @param ?LoggingConfig $loggingConfig The function's Amazon CloudWatch Logs configuration settings.
     * @param ?TenancyConfig $tenancyConfig The function's tenant isolation configuration settings. Determines whether the
     *        Lambda function runs on a shared or dedicated infrastructure per unique tenant.
     * @param ?CapacityProviderConfig $capacityProviderConfig Configuration for the capacity provider that manages compute
     *        resources for Lambda functions.
     * @param ?string $configSha256 The SHA256 hash of the function configuration.
     * @param ?DurableConfig $durableConfig The function's durable execution configuration settings, if the function is
     *        configured for durability.
     * @param ?FunctionRuntimeConfig $runtimeConfig The customer-managed runtime configuration for your function. Specifies
     *        the customer-managed runtime and the runtime alias that your function uses.
     * @param ?AcceleratorConfig $acceleratorConfig The accelerator resource settings for a Lambda execution environment,
     *        including the amount of accelerator memory to allocate. To use an accelerator, the function must also have a
     * capacity
     *        provider configuration (CapacityProviderConfig) for Lambda Managed Instances.
     */
    public function __construct(
        ?int $codeSize = null,
        public readonly ?string $functionName = null,
        public readonly ?string $functionArn = null,
        Runtime|string|null $runtime = null,
        public readonly ?string $role = null,
        public readonly ?string $handler = null,
        public readonly ?string $description = null,
        public readonly ?int $timeout = null,
        public readonly ?int $memorySize = null,
        public readonly ?string $lastModified = null,
        public readonly ?string $codeSha256 = null,
        public readonly ?string $version = null,
        public readonly ?VpcConfigResponse $vpcConfig = null,
        public readonly ?DeadLetterConfig $deadLetterConfig = null,
        public readonly ?EnvironmentResponse $environment = null,
        public readonly ?string $kMSKeyArn = null,
        public readonly ?TracingConfigResponse $tracingConfig = null,
        public readonly ?string $masterArn = null,
        public readonly ?string $revisionId = null,
        public readonly ?array $layers = null,
        State|string|null $state = null,
        public readonly ?string $stateReason = null,
        StateReasonCode|string|null $stateReasonCode = null,
        LastUpdateStatus|string|null $lastUpdateStatus = null,
        public readonly ?string $lastUpdateStatusReason = null,
        LastUpdateStatusReasonCode|string|null $lastUpdateStatusReasonCode = null,
        public readonly ?array $fileSystemConfigs = null,
        public readonly ?string $signingProfileVersionArn = null,
        public readonly ?string $signingJobArn = null,
        PackageType|string|null $packageType = null,
        public readonly ?ImageConfigResponse $imageConfigResponse = null,
        public readonly ?array $architectures = null,
        public readonly ?EphemeralStorage $ephemeralStorage = null,
        public readonly ?SnapStartResponse $snapStart = null,
        public readonly ?RuntimeVersionConfig $runtimeVersionConfig = null,
        public readonly ?LoggingConfig $loggingConfig = null,
        public readonly ?TenancyConfig $tenancyConfig = null,
        public readonly ?CapacityProviderConfig $capacityProviderConfig = null,
        public readonly ?string $configSha256 = null,
        public readonly ?DurableConfig $durableConfig = null,
        public readonly ?FunctionRuntimeConfig $runtimeConfig = null,
        public readonly ?AcceleratorConfig $acceleratorConfig = null
    ) {
        $this->codeSize = $codeSize ?? 0;
        $this->runtime = $runtime === null || $runtime instanceof Runtime ? $runtime : Runtime::fromValue($runtime);
        $this->state = $state === null || $state instanceof State ? $state : State::fromValue($state);
        $this->stateReasonCode = $stateReasonCode === null || $stateReasonCode instanceof StateReasonCode ? $stateReasonCode : StateReasonCode::fromValue($stateReasonCode);
        $this->lastUpdateStatus = $lastUpdateStatus === null || $lastUpdateStatus instanceof LastUpdateStatus ? $lastUpdateStatus : LastUpdateStatus::fromValue($lastUpdateStatus);
        $this->lastUpdateStatusReasonCode = $lastUpdateStatusReasonCode === null || $lastUpdateStatusReasonCode instanceof LastUpdateStatusReasonCode ? $lastUpdateStatusReasonCode : LastUpdateStatusReasonCode::fromValue($lastUpdateStatusReasonCode);
        $this->packageType = $packageType === null || $packageType instanceof PackageType ? $packageType : PackageType::fromValue($packageType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::functionConfiguration();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CODE_SIZE = $m[0];
        self::$SCHEMA_FUNCTION_NAME = $m[1];
        self::$SCHEMA_FUNCTION_ARN = $m[2];
        self::$SCHEMA_RUNTIME = $m[3];
        self::$SCHEMA_ROLE = $m[4];
        self::$SCHEMA_HANDLER = $m[5];
        self::$SCHEMA_DESCRIPTION = $m[6];
        self::$SCHEMA_TIMEOUT = $m[7];
        self::$SCHEMA_MEMORY_SIZE = $m[8];
        self::$SCHEMA_LAST_MODIFIED = $m[9];
        self::$SCHEMA_CODE_SHA256 = $m[10];
        self::$SCHEMA_VERSION = $m[11];
        self::$SCHEMA_VPC_CONFIG = $m[12];
        self::$SCHEMA_DEAD_LETTER_CONFIG = $m[13];
        self::$SCHEMA_ENVIRONMENT = $m[14];
        self::$SCHEMA_KMS_KEY_ARN = $m[15];
        self::$SCHEMA_TRACING_CONFIG = $m[16];
        self::$SCHEMA_MASTER_ARN = $m[17];
        self::$SCHEMA_REVISION_ID = $m[18];
        self::$SCHEMA_LAYERS = $m[19];
        self::$SCHEMA_STATE = $m[20];
        self::$SCHEMA_STATE_REASON = $m[21];
        self::$SCHEMA_STATE_REASON_CODE = $m[22];
        self::$SCHEMA_LAST_UPDATE_STATUS = $m[23];
        self::$SCHEMA_LAST_UPDATE_STATUS_REASON = $m[24];
        self::$SCHEMA_LAST_UPDATE_STATUS_REASON_CODE = $m[25];
        self::$SCHEMA_FILE_SYSTEM_CONFIGS = $m[26];
        self::$SCHEMA_SIGNING_PROFILE_VERSION_ARN = $m[27];
        self::$SCHEMA_SIGNING_JOB_ARN = $m[28];
        self::$SCHEMA_PACKAGE_TYPE = $m[29];
        self::$SCHEMA_IMAGE_CONFIG_RESPONSE = $m[30];
        self::$SCHEMA_ARCHITECTURES = $m[31];
        self::$SCHEMA_EPHEMERAL_STORAGE = $m[32];
        self::$SCHEMA_SNAP_START = $m[33];
        self::$SCHEMA_RUNTIME_VERSION_CONFIG = $m[34];
        self::$SCHEMA_LOGGING_CONFIG = $m[35];
        self::$SCHEMA_TENANCY_CONFIG = $m[36];
        self::$SCHEMA_CAPACITY_PROVIDER_CONFIG = $m[37];
        self::$SCHEMA_CONFIG_SHA256 = $m[38];
        self::$SCHEMA_DURABLE_CONFIG = $m[39];
        self::$SCHEMA_RUNTIME_CONFIG = $m[40];
        self::$SCHEMA_ACCELERATOR_CONFIG = $m[41];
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
        $serializer->serializeInteger(self::$SCHEMA_CODE_SIZE, $this->codeSize, 0);
        if (isset($this->functionName)) {
            $serializer->serializeString(self::$SCHEMA_FUNCTION_NAME, $this->functionName, 1);
        }
        if (isset($this->functionArn)) {
            $serializer->serializeString(self::$SCHEMA_FUNCTION_ARN, $this->functionArn, 2);
        }
        if (isset($this->runtime)) {
            $serializer->serializeString(self::$SCHEMA_RUNTIME, $this->runtime->value, 3);
        }
        if (isset($this->role)) {
            $serializer->serializeString(self::$SCHEMA_ROLE, $this->role, 4);
        }
        if (isset($this->handler)) {
            $serializer->serializeString(self::$SCHEMA_HANDLER, $this->handler, 5);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 6);
        }
        if (isset($this->timeout)) {
            $serializer->serializeInteger(self::$SCHEMA_TIMEOUT, $this->timeout, 7);
        }
        if (isset($this->memorySize)) {
            $serializer->serializeInteger(self::$SCHEMA_MEMORY_SIZE, $this->memorySize, 8);
        }
        if (isset($this->lastModified)) {
            $serializer->serializeString(self::$SCHEMA_LAST_MODIFIED, $this->lastModified, 9);
        }
        if (isset($this->codeSha256)) {
            $serializer->serializeString(self::$SCHEMA_CODE_SHA256, $this->codeSha256, 10);
        }
        if (isset($this->version)) {
            $serializer->serializeString(self::$SCHEMA_VERSION, $this->version, 11);
        }
        if (isset($this->vpcConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_VPC_CONFIG, $this->vpcConfig, 12);
        }
        if (isset($this->deadLetterConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_DEAD_LETTER_CONFIG, $this->deadLetterConfig, 13);
        }
        if (isset($this->environment)) {
            $serializer->serializeStruct(self::$SCHEMA_ENVIRONMENT, $this->environment, 14);
        }
        if (isset($this->kMSKeyArn)) {
            $serializer->serializeString(self::$SCHEMA_KMS_KEY_ARN, $this->kMSKeyArn, 15);
        }
        if (isset($this->tracingConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_TRACING_CONFIG, $this->tracingConfig, 16);
        }
        if (isset($this->masterArn)) {
            $serializer->serializeString(self::$SCHEMA_MASTER_ARN, $this->masterArn, 17);
        }
        if (isset($this->revisionId)) {
            $serializer->serializeString(self::$SCHEMA_REVISION_ID, $this->revisionId, 18);
        }
        if (isset($this->layers)) {
            $serializer->serializeList(self::$SCHEMA_LAYERS, $this->layers, 19);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 20);
        }
        if (isset($this->stateReason)) {
            $serializer->serializeString(self::$SCHEMA_STATE_REASON, $this->stateReason, 21);
        }
        if (isset($this->stateReasonCode)) {
            $serializer->serializeString(self::$SCHEMA_STATE_REASON_CODE, $this->stateReasonCode->value, 22);
        }
        if (isset($this->lastUpdateStatus)) {
            $serializer->serializeString(self::$SCHEMA_LAST_UPDATE_STATUS, $this->lastUpdateStatus->value, 23);
        }
        if (isset($this->lastUpdateStatusReason)) {
            $serializer->serializeString(self::$SCHEMA_LAST_UPDATE_STATUS_REASON, $this->lastUpdateStatusReason, 24);
        }
        if (isset($this->lastUpdateStatusReasonCode)) {
            $serializer->serializeString(self::$SCHEMA_LAST_UPDATE_STATUS_REASON_CODE, $this->lastUpdateStatusReasonCode->value, 25);
        }
        if (isset($this->fileSystemConfigs)) {
            $serializer->serializeList(self::$SCHEMA_FILE_SYSTEM_CONFIGS, $this->fileSystemConfigs, 26);
        }
        if (isset($this->signingProfileVersionArn)) {
            $serializer->serializeString(self::$SCHEMA_SIGNING_PROFILE_VERSION_ARN, $this->signingProfileVersionArn, 27);
        }
        if (isset($this->signingJobArn)) {
            $serializer->serializeString(self::$SCHEMA_SIGNING_JOB_ARN, $this->signingJobArn, 28);
        }
        if (isset($this->packageType)) {
            $serializer->serializeString(self::$SCHEMA_PACKAGE_TYPE, $this->packageType->value, 29);
        }
        if (isset($this->imageConfigResponse)) {
            $serializer->serializeStruct(self::$SCHEMA_IMAGE_CONFIG_RESPONSE, $this->imageConfigResponse, 30);
        }
        if (isset($this->architectures)) {
            $serializer->serializeList(self::$SCHEMA_ARCHITECTURES, $this->architectures, 31);
        }
        if (isset($this->ephemeralStorage)) {
            $serializer->serializeStruct(self::$SCHEMA_EPHEMERAL_STORAGE, $this->ephemeralStorage, 32);
        }
        if (isset($this->snapStart)) {
            $serializer->serializeStruct(self::$SCHEMA_SNAP_START, $this->snapStart, 33);
        }
        if (isset($this->runtimeVersionConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_RUNTIME_VERSION_CONFIG, $this->runtimeVersionConfig, 34);
        }
        if (isset($this->loggingConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_LOGGING_CONFIG, $this->loggingConfig, 35);
        }
        if (isset($this->tenancyConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_TENANCY_CONFIG, $this->tenancyConfig, 36);
        }
        if (isset($this->capacityProviderConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_CAPACITY_PROVIDER_CONFIG, $this->capacityProviderConfig, 37);
        }
        if (isset($this->configSha256)) {
            $serializer->serializeString(self::$SCHEMA_CONFIG_SHA256, $this->configSha256, 38);
        }
        if (isset($this->durableConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_DURABLE_CONFIG, $this->durableConfig, 39);
        }
        if (isset($this->runtimeConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_RUNTIME_CONFIG, $this->runtimeConfig, 40);
        }
        if (isset($this->acceleratorConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_ACCELERATOR_CONFIG, $this->acceleratorConfig, 41);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->codeSize,
            1 => $this->functionName,
            2 => $this->functionArn,
            3 => $this->runtime,
            4 => $this->role,
            5 => $this->handler,
            6 => $this->description,
            7 => $this->timeout,
            8 => $this->memorySize,
            9 => $this->lastModified,
            10 => $this->codeSha256,
            11 => $this->version,
            12 => $this->vpcConfig,
            13 => $this->deadLetterConfig,
            14 => $this->environment,
            15 => $this->kMSKeyArn,
            16 => $this->tracingConfig,
            17 => $this->masterArn,
            18 => $this->revisionId,
            19 => $this->layers,
            20 => $this->state,
            21 => $this->stateReason,
            22 => $this->stateReasonCode,
            23 => $this->lastUpdateStatus,
            24 => $this->lastUpdateStatusReason,
            25 => $this->lastUpdateStatusReasonCode,
            26 => $this->fileSystemConfigs,
            27 => $this->signingProfileVersionArn,
            28 => $this->signingJobArn,
            29 => $this->packageType,
            30 => $this->imageConfigResponse,
            31 => $this->architectures,
            32 => $this->ephemeralStorage,
            33 => $this->snapStart,
            34 => $this->runtimeVersionConfig,
            35 => $this->loggingConfig,
            36 => $this->tenancyConfig,
            37 => $this->capacityProviderConfig,
            38 => $this->configSha256,
            39 => $this->durableConfig,
            40 => $this->runtimeConfig,
            41 => $this->acceleratorConfig,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->codeSize,
            $this->functionName,
            $this->functionArn,
            $this->runtime,
            $this->role,
            $this->handler,
            $this->description,
            $this->timeout,
            $this->memorySize,
            $this->lastModified,
            $this->codeSha256,
            $this->version,
            $this->vpcConfig,
            $this->deadLetterConfig,
            $this->environment,
            $this->kMSKeyArn,
            $this->tracingConfig,
            $this->masterArn,
            $this->revisionId,
            $this->layers,
            $this->state,
            $this->stateReason,
            $this->stateReasonCode,
            $this->lastUpdateStatus,
            $this->lastUpdateStatusReason,
            $this->lastUpdateStatusReasonCode,
            $this->fileSystemConfigs,
            $this->signingProfileVersionArn,
            $this->signingJobArn,
            $this->packageType,
            $this->imageConfigResponse,
            $this->architectures,
            $this->ephemeralStorage,
            $this->snapStart,
            $this->runtimeVersionConfig,
            $this->loggingConfig,
            $this->tenancyConfig,
            $this->capacityProviderConfig,
            $this->configSha256,
            $this->durableConfig,
            $this->runtimeConfig,
            $this->acceleratorConfig
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
