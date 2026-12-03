<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the Amazon Resource Name (ARN) for an IAM OpenID Connect provider.
 */
final class OpenIDConnectProviderListEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#OpenIDConnectProviderListEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IS_TRUSTED_IDENTITY_PROPAGATION_ENABLED;
    private static Schema $SCHEMA_ARN;

    public readonly bool $isTrustedIdentityPropagationEnabled;

    /**
     * @param ?bool $isTrustedIdentityPropagationEnabled Specifies whether trusted identity propagation is enabled for the
     *        OpenID Connect (OIDC) provider. This is true when an IAM Identity Center instance is associated with the
     * provider.
     */
    public function __construct(
        ?bool $isTrustedIdentityPropagationEnabled = null,
        public readonly ?string $arn = null
    ) {
        $this->isTrustedIdentityPropagationEnabled = $isTrustedIdentityPropagationEnabled ?? false;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::openIDConnectProviderListEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IS_TRUSTED_IDENTITY_PROPAGATION_ENABLED = $m[0];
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
        $serializer->serializeBoolean(self::$SCHEMA_IS_TRUSTED_IDENTITY_PROPAGATION_ENABLED, $this->isTrustedIdentityPropagationEnabled, 0);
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
            0 => $this->isTrustedIdentityPropagationEnabled,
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
            $this->isTrustedIdentityPropagationEnabled,
            $this->arn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
