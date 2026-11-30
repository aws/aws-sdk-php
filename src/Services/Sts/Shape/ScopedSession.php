<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Shape;

use Aws\Services\Sts\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Identifiers for the scoped session that GetScopedCredentials returns. The underlying identity and session name do not
 * change from the caller principal.
 */
final class ScopedSession implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#ScopedSession';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SCOPED_SESSION_ID;
    private static Schema $SCHEMA_ARN;

    /**
     * @param ?string $scopedSessionId A unique identifier for the scoped session. Because the identity is preserved, this
     *        identifies the same principal as the calling session.
     * @param ?string $arn The ARN of the scoped session. For more information about ARNs and how to use them in policies,
     *        see IAM Identifiers in the IAM User Guide.
     */
    public function __construct(
        public readonly ?string $scopedSessionId = null,
        public readonly ?string $arn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::scopedSession();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SCOPED_SESSION_ID = $m[0];
        self::$SCHEMA_ARN = $m[1];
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
        if (isset($this->scopedSessionId)) {
            $serializer->serializeString(self::$SCHEMA_SCOPED_SESSION_ID, $this->scopedSessionId, 0);
        }
        if (isset($this->arn)) {
            $serializer->serializeString(self::$SCHEMA_ARN, $this->arn, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->scopedSessionId,
            1 => $this->arn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->scopedSessionId,
            $this->arn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
