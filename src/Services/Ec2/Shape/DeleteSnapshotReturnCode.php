<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * The snapshot ID and its deletion result code.
 */
final class DeleteSnapshotReturnCode implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DeleteSnapshotReturnCode';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_RETURN_CODE;

    public readonly ?SnapshotReturnCodes $returnCode;

    /**
     * @param ?string $snapshotId The ID of the snapshot.
     * @param ?SnapshotReturnCodes $returnCode The result code from the snapshot deletion attempt. Possible values: success
     *        - The snapshot was successfully deleted. skipped - The snapshot was not deleted because it's associated with
     * other
     *        AMIs. missing-permissions - The snapshot was not deleted because the role lacks DeleteSnapshot permissions.
     * For more
     *        information, see How Amazon EBS works with IAM. internal-error - The snapshot was not deleted due to a server
     * error.
     *        client-error - The snapshot was not deleted due to a client configuration error. For details about an error,
     * check
     *        the DeleteSnapshot event in the CloudTrail event history. For more information, see View event history in the
     * Amazon
     *        Web Services CloudTrail User Guide.
     */
    public function __construct(
        public readonly ?string $snapshotId = null,
        SnapshotReturnCodes|string|null $returnCode = null
    ) {
        $this->returnCode = $returnCode === null || $returnCode instanceof SnapshotReturnCodes ? $returnCode : SnapshotReturnCodes::fromValue($returnCode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deleteSnapshotReturnCode();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SNAPSHOT_ID = $m[0];
        self::$SCHEMA_RETURN_CODE = $m[1];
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
        if (isset($this->snapshotId)) {
            $serializer->serializeString(self::$SCHEMA_SNAPSHOT_ID, $this->snapshotId, 0);
        }
        if (isset($this->returnCode)) {
            $serializer->serializeString(self::$SCHEMA_RETURN_CODE, $this->returnCode->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->snapshotId,
            1 => $this->returnCode,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->snapshotId,
            $this->returnCode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
