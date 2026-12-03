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
 * Contains the list of SAML providers for this account.
 */
final class SAMLProviderListEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#SAMLProviderListEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IS_TRUSTED_IDENTITY_PROPAGATION_ENABLED;
    private static Schema $SCHEMA_ARN;
    private static Schema $SCHEMA_VALID_UNTIL;
    private static Schema $SCHEMA_CREATE_DATE;

    public readonly bool $isTrustedIdentityPropagationEnabled;

    /**
     * @param ?bool $isTrustedIdentityPropagationEnabled Specifies whether trusted identity propagation is enabled for the
     *        SAML provider. This is true when an IAM Identity Center instance is associated with the provider.
     * @param ?string $arn The Amazon Resource Name (ARN) of the SAML provider.
     * @param ?float $validUntil The expiration date and time for the SAML provider.
     * @param ?float $createDate The date and time when the SAML provider was created.
     */
    public function __construct(
        ?bool $isTrustedIdentityPropagationEnabled = null,
        public readonly ?string $arn = null,
        public readonly ?float $validUntil = null,
        public readonly ?float $createDate = null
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
        $s = Schemas::sAMLProviderListEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IS_TRUSTED_IDENTITY_PROPAGATION_ENABLED = $m[0];
        self::$SCHEMA_ARN = $m[1];
        self::$SCHEMA_VALID_UNTIL = $m[2];
        self::$SCHEMA_CREATE_DATE = $m[3];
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
        if (isset($this->validUntil)) {
            $serializer->serializeTimestamp(self::$SCHEMA_VALID_UNTIL, $this->validUntil, 2);
        }
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 3);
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
            2 => $this->validUntil,
            3 => $this->createDate,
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
            $this->arn,
            $this->validUntil,
            $this->createDate
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
