<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\AggregationStatusEnum;
use Aws\Services\Ec2\Shape\IpScopeEnum;
use Aws\Services\Ec2\Shape\IpVersionEnum;
use Aws\Services\Ec2\Shape\NetworkProtocolEnum;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyApplicationStatusCheckRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyApplicationStatusCheckRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_APPLICATION_STATUS_CHECK_ID;
    private static Schema $SCHEMA_AGGREGATION;
    private static Schema $SCHEMA_HEALTH_CHECK_PATHS;
    private static Schema $SCHEMA_PROTOCOL;
    private static Schema $SCHEMA_PORT;
    private static Schema $SCHEMA_PATH;
    private static Schema $SCHEMA_DEVICE_INDEX;
    private static Schema $SCHEMA_IP_VERSION;
    private static Schema $SCHEMA_IP_SCOPE;
    private static Schema $SCHEMA_INTERVAL;
    private static Schema $SCHEMA_TIMEOUT;
    private static Schema $SCHEMA_FAILURE_THRESHOLD;
    private static Schema $SCHEMA_SUCCESS_THRESHOLD;
    private static Schema $SCHEMA_STATUS_CODE_MATCHER;
    private static Schema $SCHEMA_INITIALIZATION_GRACE_PERIOD_SECONDS;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?AggregationStatusEnum $aggregation;
    public readonly ?NetworkProtocolEnum $protocol;
    public readonly ?IpVersionEnum $ipVersion;
    public readonly ?IpScopeEnum $ipScope;

    /**
     * @param ?string $applicationStatusCheckId The ID of the application status check to modify.
     * @param ?AggregationStatusEnum $aggregation The aggregation setting for the application status check. When set to
     *        included, the result of this check contributes to the instance-level application status reported by
     *        DescribeApplicationStatus. When set to excluded, the check runs independently and does not affect the
     * instance-level
     *        status. Valid values: included | excluded.
     * @param list<\Aws\Services\Ec2\Shape\HealthCheckPathRequestObject>|null $healthCheckPaths
     * @param ?NetworkProtocolEnum $protocol The protocol to use for the health check. Valid values: http | https.
     * @param ?int $port The port to use for the health check. Valid values: 1 to 65535.
     * @param ?string $path The URL path to use for the health check HTTP request (for example, /health or /status).
     * @param ?int $deviceIndex The index of the network device to use for the health check. The value must be greater than
     *        or equal to 0.
     * @param ?IpVersionEnum $ipVersion The IP version to use for the health check. Valid values: ipv4 and ipv6.
     * @param ?IpScopeEnum $ipScope The IP scope to use for the health check. Valid value: private.
     * @param ?int $interval The interval, in seconds, between health checks. Valid value: 60.
     * @param ?int $timeout The amount of time, in seconds, to wait for a health check response before considering it
     *        failed. Valid values: 1 to 30. The value must be less than Interval.
     * @param ?int $failureThreshold The number of consecutive failed health checks before the application status is
     *        considered impaired. The value must be greater than 0.
     * @param ?int $successThreshold The number of consecutive successful health checks before the application status is
     *        considered healthy. The value must be greater than 0.
     * @param ?string $statusCodeMatcher The HTTP status codes that indicate a successful health check response. Specify a
     *        comma-separated list of individual status codes or ranges, for example, 200,202,300-399. For a range, the
     * first value
     *        must be less than the second value. Maximum length: 64 characters.
     * @param ?int $initializationGracePeriodSeconds The number of seconds to wait before starting health checks after an
     *        instance is launched. Valid values: 1 to 600.
     * @param ?string $clientToken A unique, case-sensitive identifier that you provide to ensure that the operation
     *        completes no more than one time. If you retry a request with the same token, the service ignores the request
     * but does
     *        not return an error. For more information, see Ensuring idempotency.
     * @param ?bool $dryRun Checks whether you have the required permissions for the operation, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $applicationStatusCheckId = null,
        AggregationStatusEnum|string|null $aggregation = null,
        public readonly ?array $healthCheckPaths = null,
        NetworkProtocolEnum|string|null $protocol = null,
        public readonly ?int $port = null,
        public readonly ?string $path = null,
        public readonly ?int $deviceIndex = null,
        IpVersionEnum|string|null $ipVersion = null,
        IpScopeEnum|string|null $ipScope = null,
        public readonly ?int $interval = null,
        public readonly ?int $timeout = null,
        public readonly ?int $failureThreshold = null,
        public readonly ?int $successThreshold = null,
        public readonly ?string $statusCodeMatcher = null,
        public readonly ?int $initializationGracePeriodSeconds = null,
        public readonly ?string $clientToken = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->aggregation = $aggregation === null || $aggregation instanceof AggregationStatusEnum ? $aggregation : AggregationStatusEnum::fromValue($aggregation);
        $this->protocol = $protocol === null || $protocol instanceof NetworkProtocolEnum ? $protocol : NetworkProtocolEnum::fromValue($protocol);
        $this->ipVersion = $ipVersion === null || $ipVersion instanceof IpVersionEnum ? $ipVersion : IpVersionEnum::fromValue($ipVersion);
        $this->ipScope = $ipScope === null || $ipScope instanceof IpScopeEnum ? $ipScope : IpScopeEnum::fromValue($ipScope);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyApplicationStatusCheckRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_APPLICATION_STATUS_CHECK_ID = $m[0];
        self::$SCHEMA_AGGREGATION = $m[1];
        self::$SCHEMA_HEALTH_CHECK_PATHS = $m[2];
        self::$SCHEMA_PROTOCOL = $m[3];
        self::$SCHEMA_PORT = $m[4];
        self::$SCHEMA_PATH = $m[5];
        self::$SCHEMA_DEVICE_INDEX = $m[6];
        self::$SCHEMA_IP_VERSION = $m[7];
        self::$SCHEMA_IP_SCOPE = $m[8];
        self::$SCHEMA_INTERVAL = $m[9];
        self::$SCHEMA_TIMEOUT = $m[10];
        self::$SCHEMA_FAILURE_THRESHOLD = $m[11];
        self::$SCHEMA_SUCCESS_THRESHOLD = $m[12];
        self::$SCHEMA_STATUS_CODE_MATCHER = $m[13];
        self::$SCHEMA_INITIALIZATION_GRACE_PERIOD_SECONDS = $m[14];
        self::$SCHEMA_CLIENT_TOKEN = $m[15];
        self::$SCHEMA_DRY_RUN = $m[16];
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
        if (isset($this->applicationStatusCheckId)) {
            $serializer->serializeString(self::$SCHEMA_APPLICATION_STATUS_CHECK_ID, $this->applicationStatusCheckId, 0);
        }
        if (isset($this->aggregation)) {
            $serializer->serializeString(self::$SCHEMA_AGGREGATION, $this->aggregation->value, 1);
        }
        if (isset($this->healthCheckPaths)) {
            $serializer->serializeList(self::$SCHEMA_HEALTH_CHECK_PATHS, $this->healthCheckPaths, 2);
        }
        if (isset($this->protocol)) {
            $serializer->serializeString(self::$SCHEMA_PROTOCOL, $this->protocol->value, 3);
        }
        if (isset($this->port)) {
            $serializer->serializeInteger(self::$SCHEMA_PORT, $this->port, 4);
        }
        if (isset($this->path)) {
            $serializer->serializeString(self::$SCHEMA_PATH, $this->path, 5);
        }
        if (isset($this->deviceIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_DEVICE_INDEX, $this->deviceIndex, 6);
        }
        if (isset($this->ipVersion)) {
            $serializer->serializeString(self::$SCHEMA_IP_VERSION, $this->ipVersion->value, 7);
        }
        if (isset($this->ipScope)) {
            $serializer->serializeString(self::$SCHEMA_IP_SCOPE, $this->ipScope->value, 8);
        }
        if (isset($this->interval)) {
            $serializer->serializeInteger(self::$SCHEMA_INTERVAL, $this->interval, 9);
        }
        if (isset($this->timeout)) {
            $serializer->serializeInteger(self::$SCHEMA_TIMEOUT, $this->timeout, 10);
        }
        if (isset($this->failureThreshold)) {
            $serializer->serializeInteger(self::$SCHEMA_FAILURE_THRESHOLD, $this->failureThreshold, 11);
        }
        if (isset($this->successThreshold)) {
            $serializer->serializeInteger(self::$SCHEMA_SUCCESS_THRESHOLD, $this->successThreshold, 12);
        }
        if (isset($this->statusCodeMatcher)) {
            $serializer->serializeString(self::$SCHEMA_STATUS_CODE_MATCHER, $this->statusCodeMatcher, 13);
        }
        if (isset($this->initializationGracePeriodSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_INITIALIZATION_GRACE_PERIOD_SECONDS, $this->initializationGracePeriodSeconds, 14);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 15);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 16);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->applicationStatusCheckId,
            1 => $this->aggregation,
            2 => $this->healthCheckPaths,
            3 => $this->protocol,
            4 => $this->port,
            5 => $this->path,
            6 => $this->deviceIndex,
            7 => $this->ipVersion,
            8 => $this->ipScope,
            9 => $this->interval,
            10 => $this->timeout,
            11 => $this->failureThreshold,
            12 => $this->successThreshold,
            13 => $this->statusCodeMatcher,
            14 => $this->initializationGracePeriodSeconds,
            15 => $this->clientToken,
            16 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->applicationStatusCheckId,
            $this->aggregation,
            $this->healthCheckPaths,
            $this->protocol,
            $this->port,
            $this->path,
            $this->deviceIndex,
            $this->ipVersion,
            $this->ipScope,
            $this->interval,
            $this->timeout,
            $this->failureThreshold,
            $this->successThreshold,
            $this->statusCodeMatcher,
            $this->initializationGracePeriodSeconds,
            $this->clientToken,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
