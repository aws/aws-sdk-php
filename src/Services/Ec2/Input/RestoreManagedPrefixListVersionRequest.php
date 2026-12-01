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

final class RestoreManagedPrefixListVersionRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RestoreManagedPrefixListVersionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PREFIX_LIST_ID;
    private static Schema $SCHEMA_PREVIOUS_VERSION;
    private static Schema $SCHEMA_CURRENT_VERSION;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $prefixListId The ID of the prefix list.
     * @param ?int $previousVersion The version to restore.
     * @param ?int $currentVersion The current version number for the prefix list.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $prefixListId = null,
        public readonly ?int $previousVersion = null,
        public readonly ?int $currentVersion = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::restoreManagedPrefixListVersionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PREFIX_LIST_ID = $m[0];
        self::$SCHEMA_PREVIOUS_VERSION = $m[1];
        self::$SCHEMA_CURRENT_VERSION = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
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
        if (isset($this->prefixListId)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX_LIST_ID, $this->prefixListId, 0);
        }
        if (isset($this->previousVersion)) {
            $serializer->serializeInteger(self::$SCHEMA_PREVIOUS_VERSION, $this->previousVersion, 1);
        }
        if (isset($this->currentVersion)) {
            $serializer->serializeInteger(self::$SCHEMA_CURRENT_VERSION, $this->currentVersion, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->prefixListId,
            1 => $this->previousVersion,
            2 => $this->currentVersion,
            3 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->prefixListId,
            $this->previousVersion,
            $this->currentVersion,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
