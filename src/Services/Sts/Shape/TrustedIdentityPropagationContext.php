<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Shape;

use Aws\Services\Sts\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * The trusted identity propagation context that Amazon Web Services STS set in a session from the identity provider's
 * token. A member is absent when the session has none of its keys.
 *
 * @sensitive Contains sensitive data. Do not log.
 */
final class TrustedIdentityPropagationContext implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#TrustedIdentityPropagationContext';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ORIGIN_IDENTITY;
    private static Schema $SCHEMA_TRANSACTION_CONTEXT;

    /**
     * @param ?OriginIdentity $originIdentity The identity of the end user on whose behalf the session acts.
     * @param ?TransactionContext $transactionContext Additional claims about the request that the identity provider
     *        asserted.
     */
    public function __construct(
        public readonly ?OriginIdentity $originIdentity = null,
        public readonly ?TransactionContext $transactionContext = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::trustedIdentityPropagationContext();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ORIGIN_IDENTITY = $m[0];
        self::$SCHEMA_TRANSACTION_CONTEXT = $m[1];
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
        if (isset($this->originIdentity)) {
            $serializer->serializeStruct(self::$SCHEMA_ORIGIN_IDENTITY, $this->originIdentity, 0);
        }
        if (isset($this->transactionContext)) {
            $serializer->serializeStruct(self::$SCHEMA_TRANSACTION_CONTEXT, $this->transactionContext, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->originIdentity,
            1 => $this->transactionContext,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->originIdentity,
            $this->transactionContext
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
