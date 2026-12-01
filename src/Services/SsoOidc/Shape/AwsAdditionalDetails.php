<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\SsoOidc\Shape;

use Aws\Services\SsoOidc\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * This structure contains Amazon Web Services-specific parameter extensions and the identity context.
 */
final class AwsAdditionalDetails implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ssooidc#AwsAdditionalDetails';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IDENTITY_CONTEXT;

    /**
     * @param ?string $identityContext The trusted context assertion is signed and encrypted by STS. It provides access to
     *        sts:identity_context claim in the idToken without JWT parsing Identity context comprises information that
     * Amazon Web
     *        Services services use to make authorization decisions when they receive requests.
     */
    public function __construct(
        public readonly ?string $identityContext = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::awsAdditionalDetails();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IDENTITY_CONTEXT = $m[0];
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
        if (isset($this->identityContext)) {
            $serializer->serializeString(self::$SCHEMA_IDENTITY_CONTEXT, $this->identityContext, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->identityContext,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->identityContext
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
