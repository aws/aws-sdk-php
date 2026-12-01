<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreatePublicIpv4PoolRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreatePublicIpv4PoolRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_NETWORK_BORDER_GROUP;

    /**
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?string $networkBorderGroup The Availability Zone (AZ) or Local Zone (LZ) network border group that the
     *        resource that the IP address is assigned to is in. Defaults to an AZ network border group. For more
     * information on
     *        available Local Zones, see Local Zone availability in the Amazon EC2 User Guide.
     */
    public function __construct(
        public readonly ?bool $dryRun = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?string $networkBorderGroup = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createPublicIpv4PoolRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DRY_RUN = $m[0];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[1];
        self::$SCHEMA_NETWORK_BORDER_GROUP = $m[2];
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
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 0);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 1);
        }
        if (isset($this->networkBorderGroup)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_BORDER_GROUP, $this->networkBorderGroup, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dryRun,
            1 => $this->tagSpecifications,
            2 => $this->networkBorderGroup,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dryRun,
            $this->tagSpecifications,
            $this->networkBorderGroup
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
