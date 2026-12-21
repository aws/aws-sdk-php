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
 * Describes the status and requested value of an update to the maximum number of inbound or outbound rules (MaxRules)
 * for a security group.
 */
final class MaxRulesUpdate implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#MaxRulesUpdate';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VALUE;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_MESSAGE;

    public readonly ?MaxRulesUpdateStatusCode $status;

    /**
     * @param ?int $value The requested MaxRules value. This value isn't present if the update removes MaxRules from the
     *        security group, or if you set MaxRules when you created the security group.
     * @param ?MaxRulesUpdateStatusCode $status The status of the update can be one of the following: modify-in-progress:
     *        The update is in progress. modify-complete: The update succeeded. modify-failed: The update failed. For the
     * reason,
     *        see message.
     * @param ?string $message The reason that the update failed. This value is present only if the status is modify-failed.
     */
    public function __construct(
        public readonly ?int $value = null,
        MaxRulesUpdateStatusCode|string|null $status = null,
        public readonly ?string $message = null
    ) {
        $this->status = $status === null || $status instanceof MaxRulesUpdateStatusCode ? $status : MaxRulesUpdateStatusCode::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::maxRulesUpdate();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VALUE = $m[0];
        self::$SCHEMA_STATUS = $m[1];
        self::$SCHEMA_MESSAGE = $m[2];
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
        if (isset($this->value)) {
            $serializer->serializeInteger(self::$SCHEMA_VALUE, $this->value, 0);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 1);
        }
        if (isset($this->message)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE, $this->message, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->value,
            1 => $this->status,
            2 => $this->message,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->value,
            $this->status,
            $this->message
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
