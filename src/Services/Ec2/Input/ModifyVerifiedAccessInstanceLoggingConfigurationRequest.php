<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\VerifiedAccessLogOptions;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyVerifiedAccessInstanceLoggingConfigurationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyVerifiedAccessInstanceLoggingConfigurationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VERIFIED_ACCESS_INSTANCE_ID;
    private static Schema $SCHEMA_ACCESS_LOGS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_CLIENT_TOKEN;

    /**
     * @param ?string $verifiedAccessInstanceId The ID of the Verified Access instance.
     * @param ?VerifiedAccessLogOptions $accessLogs The configuration options for Verified Access instances.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $clientToken A unique, case-sensitive token that you provide to ensure idempotency of your
     *        modification request. For more information, see Ensuring idempotency.
     */
    public function __construct(
        public readonly ?string $verifiedAccessInstanceId = null,
        public readonly ?VerifiedAccessLogOptions $accessLogs = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $clientToken = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyVerifiedAccessInstanceLoggingConfigurationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VERIFIED_ACCESS_INSTANCE_ID = $m[0];
        self::$SCHEMA_ACCESS_LOGS = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_CLIENT_TOKEN = $m[3];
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
        if (isset($this->verifiedAccessInstanceId)) {
            $serializer->serializeString(self::$SCHEMA_VERIFIED_ACCESS_INSTANCE_ID, $this->verifiedAccessInstanceId, 0);
        }
        if (isset($this->accessLogs)) {
            $serializer->serializeStruct(self::$SCHEMA_ACCESS_LOGS, $this->accessLogs, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->verifiedAccessInstanceId,
            1 => $this->accessLogs,
            2 => $this->dryRun,
            3 => $this->clientToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->verifiedAccessInstanceId,
            $this->accessLogs,
            $this->dryRun,
            $this->clientToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
