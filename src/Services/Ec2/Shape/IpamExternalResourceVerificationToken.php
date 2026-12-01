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
 * A verification token is an Amazon Web Services-generated random value that you can use to prove ownership of an
 * external resource. For example, you can use a verification token to validate that you control a public IP address
 * range when you bring an IP address range to Amazon Web Services (BYOIP).
 */
final class IpamExternalResourceVerificationToken implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamExternalResourceVerificationToken';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_EXTERNAL_RESOURCE_VERIFICATION_TOKEN_ID;
    private static Schema $SCHEMA_IPAM_EXTERNAL_RESOURCE_VERIFICATION_TOKEN_ARN;
    private static Schema $SCHEMA_IPAM_ID;
    private static Schema $SCHEMA_IPAM_ARN;
    private static Schema $SCHEMA_IPAM_REGION;
    private static Schema $SCHEMA_TOKEN_VALUE;
    private static Schema $SCHEMA_TOKEN_NAME;
    private static Schema $SCHEMA_NOT_AFTER;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_STATE;

    public readonly ?TokenState $status;
    public readonly ?IpamExternalResourceVerificationTokenState $state;

    /**
     * @param ?string $ipamExternalResourceVerificationTokenId The ID of the token.
     * @param ?string $ipamExternalResourceVerificationTokenArn Token ARN.
     * @param ?string $ipamId The ID of the IPAM that created the token.
     * @param ?string $ipamArn ARN of the IPAM that created the token.
     * @param ?string $ipamRegion Region of the IPAM that created the token.
     * @param ?string $tokenValue Token value.
     * @param ?string $tokenName Token name.
     * @param ?float $notAfter Token expiration.
     * @param ?TokenState $status Token status.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?IpamExternalResourceVerificationTokenState $state Token state.
     */
    public function __construct(
        public readonly ?string $ipamExternalResourceVerificationTokenId = null,
        public readonly ?string $ipamExternalResourceVerificationTokenArn = null,
        public readonly ?string $ipamId = null,
        public readonly ?string $ipamArn = null,
        public readonly ?string $ipamRegion = null,
        public readonly ?string $tokenValue = null,
        public readonly ?string $tokenName = null,
        public readonly ?float $notAfter = null,
        TokenState|string|null $status = null,
        public readonly ?array $tags = null,
        IpamExternalResourceVerificationTokenState|string|null $state = null
    ) {
        $this->status = $status === null || $status instanceof TokenState ? $status : TokenState::fromValue($status);
        $this->state = $state === null || $state instanceof IpamExternalResourceVerificationTokenState ? $state : IpamExternalResourceVerificationTokenState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamExternalResourceVerificationToken();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_EXTERNAL_RESOURCE_VERIFICATION_TOKEN_ID = $m[0];
        self::$SCHEMA_IPAM_EXTERNAL_RESOURCE_VERIFICATION_TOKEN_ARN = $m[1];
        self::$SCHEMA_IPAM_ID = $m[2];
        self::$SCHEMA_IPAM_ARN = $m[3];
        self::$SCHEMA_IPAM_REGION = $m[4];
        self::$SCHEMA_TOKEN_VALUE = $m[5];
        self::$SCHEMA_TOKEN_NAME = $m[6];
        self::$SCHEMA_NOT_AFTER = $m[7];
        self::$SCHEMA_STATUS = $m[8];
        self::$SCHEMA_TAGS = $m[9];
        self::$SCHEMA_STATE = $m[10];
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
        if (isset($this->ipamExternalResourceVerificationTokenId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_EXTERNAL_RESOURCE_VERIFICATION_TOKEN_ID, $this->ipamExternalResourceVerificationTokenId, 0);
        }
        if (isset($this->ipamExternalResourceVerificationTokenArn)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_EXTERNAL_RESOURCE_VERIFICATION_TOKEN_ARN, $this->ipamExternalResourceVerificationTokenArn, 1);
        }
        if (isset($this->ipamId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_ID, $this->ipamId, 2);
        }
        if (isset($this->ipamArn)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_ARN, $this->ipamArn, 3);
        }
        if (isset($this->ipamRegion)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_REGION, $this->ipamRegion, 4);
        }
        if (isset($this->tokenValue)) {
            $serializer->serializeString(self::$SCHEMA_TOKEN_VALUE, $this->tokenValue, 5);
        }
        if (isset($this->tokenName)) {
            $serializer->serializeString(self::$SCHEMA_TOKEN_NAME, $this->tokenName, 6);
        }
        if (isset($this->notAfter)) {
            $serializer->serializeTimestamp(self::$SCHEMA_NOT_AFTER, $this->notAfter, 7);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 8);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 9);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamExternalResourceVerificationTokenId,
            1 => $this->ipamExternalResourceVerificationTokenArn,
            2 => $this->ipamId,
            3 => $this->ipamArn,
            4 => $this->ipamRegion,
            5 => $this->tokenValue,
            6 => $this->tokenName,
            7 => $this->notAfter,
            8 => $this->status,
            9 => $this->tags,
            10 => $this->state,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamExternalResourceVerificationTokenId,
            $this->ipamExternalResourceVerificationTokenArn,
            $this->ipamId,
            $this->ipamArn,
            $this->ipamRegion,
            $this->tokenValue,
            $this->tokenName,
            $this->notAfter,
            $this->status,
            $this->tags,
            $this->state
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
