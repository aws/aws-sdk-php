<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Information about a Bounce event.
 */
final class Bounce implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#Bounce';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_BOUNCE_TYPE;
    private static Schema $SCHEMA_BOUNCE_SUB_TYPE;
    private static Schema $SCHEMA_DIAGNOSTIC_CODE;

    public readonly ?BounceType $bounceType;

    /**
     * @param ?BounceType $bounceType The type of the bounce, as determined by SES. Can be one of UNDETERMINED, TRANSIENT,
     *        or PERMANENT
     * @param ?string $bounceSubType The subtype of the bounce, as determined by SES.
     * @param ?string $diagnosticCode The status code issued by the reporting Message Transfer Authority (MTA). This field
     *        only appears if a delivery status notification (DSN) was attached to the bounce and the Diagnostic-Code was
     * provided
     *        in the DSN.
     */
    public function __construct(
        BounceType|string|null $bounceType = null,
        public readonly ?string $bounceSubType = null,
        public readonly ?string $diagnosticCode = null
    ) {
        $this->bounceType = $bounceType === null || $bounceType instanceof BounceType ? $bounceType : BounceType::fromValue($bounceType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::bounce();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_BOUNCE_TYPE = $m[0];
        self::$SCHEMA_BOUNCE_SUB_TYPE = $m[1];
        self::$SCHEMA_DIAGNOSTIC_CODE = $m[2];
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
        if (isset($this->bounceType)) {
            $serializer->serializeString(self::$SCHEMA_BOUNCE_TYPE, $this->bounceType->value, 0);
        }
        if (isset($this->bounceSubType)) {
            $serializer->serializeString(self::$SCHEMA_BOUNCE_SUB_TYPE, $this->bounceSubType, 1);
        }
        if (isset($this->diagnosticCode)) {
            $serializer->serializeString(self::$SCHEMA_DIAGNOSTIC_CODE, $this->diagnosticCode, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->bounceType,
            1 => $this->bounceSubType,
            2 => $this->diagnosticCode,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->bounceType,
            $this->bounceSubType,
            $this->diagnosticCode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
