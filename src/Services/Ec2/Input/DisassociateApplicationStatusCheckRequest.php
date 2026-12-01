<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class DisassociateApplicationStatusCheckRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DisassociateApplicationStatusCheckRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_APPLICATION_STATUS_CHECK_ID;
    private static Schema $SCHEMA_TARGET_TAG_ASSOCIATIONS;
    private static Schema $SCHEMA_INSTANCE_IDS;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $applicationStatusCheckId The ID of the application status check to disassociate.
     * @param list<\Aws\Services\Ec2\Shape\CustomTagKeyValueRequestPair>|null $targetTagAssociations
     * @param list<string>|null $instanceIds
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
        public readonly ?array $targetTagAssociations = null,
        public readonly ?array $instanceIds = null,
        public readonly ?string $clientToken = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::disassociateApplicationStatusCheckRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_APPLICATION_STATUS_CHECK_ID = $m[0];
        self::$SCHEMA_TARGET_TAG_ASSOCIATIONS = $m[1];
        self::$SCHEMA_INSTANCE_IDS = $m[2];
        self::$SCHEMA_CLIENT_TOKEN = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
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
        if (isset($this->targetTagAssociations)) {
            $serializer->serializeList(self::$SCHEMA_TARGET_TAG_ASSOCIATIONS, $this->targetTagAssociations, 1);
        }
        if (isset($this->instanceIds)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCE_IDS, $this->instanceIds, 2);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->applicationStatusCheckId,
            1 => $this->targetTagAssociations,
            2 => $this->instanceIds,
            3 => $this->clientToken,
            4 => $this->dryRun,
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
            $this->targetTagAssociations,
            $this->instanceIds,
            $this->clientToken,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
