<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\StorageLocation;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateFpgaImageRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateFpgaImageRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INPUT_STORAGE_LOCATION;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_LOGS_STORAGE_LOCATION;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;

    /**
     * @param ?StorageLocation $inputStorageLocation The location of the encrypted design checkpoint in Amazon S3. The input
     *        must be a tarball.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?StorageLocation $logsStorageLocation The location in Amazon S3 for the output logs.
     * @param ?string $description A description for the AFI.
     * @param ?string $name A name for the AFI.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensuring Idempotency.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     */
    public function __construct(
        public readonly ?StorageLocation $inputStorageLocation = null,
        public readonly ?bool $dryRun = null,
        public readonly ?StorageLocation $logsStorageLocation = null,
        public readonly ?string $description = null,
        public readonly ?string $name = null,
        public readonly ?string $clientToken = null,
        public readonly ?array $tagSpecifications = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createFpgaImageRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INPUT_STORAGE_LOCATION = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_LOGS_STORAGE_LOCATION = $m[2];
        self::$SCHEMA_DESCRIPTION = $m[3];
        self::$SCHEMA_NAME = $m[4];
        self::$SCHEMA_CLIENT_TOKEN = $m[5];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[6];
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
        if (isset($this->inputStorageLocation)) {
            $serializer->serializeStruct(self::$SCHEMA_INPUT_STORAGE_LOCATION, $this->inputStorageLocation, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->logsStorageLocation)) {
            $serializer->serializeStruct(self::$SCHEMA_LOGS_STORAGE_LOCATION, $this->logsStorageLocation, 2);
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
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->inputStorageLocation,
            1 => $this->dryRun,
            2 => $this->logsStorageLocation,
            3 => $this->description,
            4 => $this->name,
            5 => $this->clientToken,
            6 => $this->tagSpecifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->inputStorageLocation,
            $this->dryRun,
            $this->logsStorageLocation,
            $this->description,
            $this->name,
            $this->clientToken,
            $this->tagSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
