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
 * The discovery failure reason.
 */
final class IpamDiscoveryFailureReason implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamDiscoveryFailureReason';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CODE;
    private static Schema $SCHEMA_MESSAGE;

    public readonly ?IpamDiscoveryFailureCode $code;

    /**
     * @param ?IpamDiscoveryFailureCode $code The discovery failure code. assume-role-failure - IPAM could not assume the
     *        Amazon Web Services IAM service-linked role. This could be because of any of the following: SLR has not been
     * created
     *        yet and IPAM is still creating it. You have opted-out of the IPAM home Region. Account you are using as your
     * IPAM
     *        account has been suspended. throttling-failure - IPAM account is already using the allotted transactions per
     * second
     *        and IPAM is receiving a throttling error when assuming the Amazon Web Services IAM SLR. unauthorized-failure -
     * Amazon
     *        Web Services account making the request is not authorized. For more information, see AuthFailure in the Amazon
     *        Elastic Compute Cloud API Reference.
     * @param ?string $message The discovery failure message.
     */
    public function __construct(
        IpamDiscoveryFailureCode|string|null $code = null,
        public readonly ?string $message = null
    ) {
        $this->code = $code === null || $code instanceof IpamDiscoveryFailureCode ? $code : IpamDiscoveryFailureCode::fromValue($code);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamDiscoveryFailureReason();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CODE = $m[0];
        self::$SCHEMA_MESSAGE = $m[1];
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
        if (isset($this->code)) {
            $serializer->serializeString(self::$SCHEMA_CODE, $this->code->value, 0);
        }
        if (isset($this->message)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE, $this->message, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->code,
            1 => $this->message,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->code,
            $this->message
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
