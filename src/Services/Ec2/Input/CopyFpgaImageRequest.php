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

final class CopyFpgaImageRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CopyFpgaImageRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SOURCE_FPGA_IMAGE_ID;
    private static Schema $SCHEMA_SOURCE_REGION;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_CLIENT_TOKEN;

    /**
     * @param ?string $sourceFpgaImageId The ID of the source AFI.
     * @param ?string $sourceRegion The Region that contains the source AFI.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $description The description for the new AFI.
     * @param ?string $name The name for the new AFI. The default is the name of the source AFI.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensuring idempotency.
     */
    public function __construct(
        public readonly ?string $sourceFpgaImageId = null,
        public readonly ?string $sourceRegion = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $description = null,
        public readonly ?string $name = null,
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
        $s = Schemas::copyFpgaImageRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SOURCE_FPGA_IMAGE_ID = $m[0];
        self::$SCHEMA_SOURCE_REGION = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_DESCRIPTION = $m[3];
        self::$SCHEMA_NAME = $m[4];
        self::$SCHEMA_CLIENT_TOKEN = $m[5];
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
        if (isset($this->sourceFpgaImageId)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_FPGA_IMAGE_ID, $this->sourceFpgaImageId, 0);
        }
        if (isset($this->sourceRegion)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_REGION, $this->sourceRegion, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 3);
        }
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 4);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->sourceFpgaImageId,
            1 => $this->sourceRegion,
            2 => $this->dryRun,
            3 => $this->description,
            4 => $this->name,
            5 => $this->clientToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->sourceFpgaImageId,
            $this->sourceRegion,
            $this->dryRun,
            $this->description,
            $this->name,
            $this->clientToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
