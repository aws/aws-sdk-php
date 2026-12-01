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

final class CreateManagedPrefixListRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateManagedPrefixListRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PREFIX_LIST_NAME;
    private static Schema $SCHEMA_MAX_ENTRIES;
    private static Schema $SCHEMA_ADDRESS_FAMILY;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_ENTRIES;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_CLIENT_TOKEN;

    /**
     * @param ?string $prefixListName A name for the prefix list. Constraints: Up to 255 characters in length. The name
     *        cannot start with com.amazonaws.
     * @param ?int $maxEntries The maximum number of entries for the prefix list.
     * @param ?string $addressFamily The IP address type. Valid Values: IPv4 | IPv6
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\AddPrefixListEntry>|null $entries
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?string $clientToken Unique, case-sensitive identifier you provide to ensure the idempotency of the request.
     *        For more information, see Ensuring idempotency. Constraints: Up to 255 UTF-8 characters in length.
     */
    public function __construct(
        public readonly ?string $prefixListName = null,
        public readonly ?int $maxEntries = null,
        public readonly ?string $addressFamily = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $entries = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?string $clientToken = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createManagedPrefixListRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PREFIX_LIST_NAME = $m[0];
        self::$SCHEMA_MAX_ENTRIES = $m[1];
        self::$SCHEMA_ADDRESS_FAMILY = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_ENTRIES = $m[4];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[5];
        self::$SCHEMA_CLIENT_TOKEN = $m[6];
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
        if (isset($this->prefixListName)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX_LIST_NAME, $this->prefixListName, 0);
        }
        if (isset($this->maxEntries)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_ENTRIES, $this->maxEntries, 1);
        }
        if (isset($this->addressFamily)) {
            $serializer->serializeString(self::$SCHEMA_ADDRESS_FAMILY, $this->addressFamily, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->entries)) {
            $serializer->serializeList(self::$SCHEMA_ENTRIES, $this->entries, 4);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 5);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->prefixListName,
            1 => $this->maxEntries,
            2 => $this->addressFamily,
            3 => $this->dryRun,
            4 => $this->entries,
            5 => $this->tagSpecifications,
            6 => $this->clientToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->prefixListName,
            $this->maxEntries,
            $this->addressFamily,
            $this->dryRun,
            $this->entries,
            $this->tagSpecifications,
            $this->clientToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
