<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ClientData;
use Aws\Services\Ec2\Shape\SnapshotDiskContainer;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class ImportSnapshotRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ImportSnapshotRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CLIENT_DATA;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_DISK_CONTAINER;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_ENCRYPTED;
    private static Schema $SCHEMA_KMS_KEY_ID;
    private static Schema $SCHEMA_ROLE_NAME;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;

    /**
     * @param ?ClientData $clientData The client-specific data.
     * @param ?string $clientToken Token to enable idempotency for VM import requests.
     * @param ?string $description The description string for the import snapshot task.
     * @param ?SnapshotDiskContainer $diskContainer Information about the disk container.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?bool $encrypted Specifies whether the destination snapshot of the imported image should be encrypted. The
     *        default KMS key for EBS is used unless you specify a non-default KMS key using KmsKeyId. For more information,
     * see
     *        Amazon EBS Encryption in the Amazon Elastic Compute Cloud User Guide.
     * @param ?string $kmsKeyId An identifier for the symmetric KMS key to use when creating the encrypted snapshot. This
     *        parameter is only required if you want to use a non-default KMS key; if this parameter is not specified, the
     * default
     *        KMS key for EBS is used. If a KmsKeyId is specified, the Encrypted flag must also be set. The KMS key
     * identifier may
     *        be provided in any of the following formats: Key ID Key alias ARN using key ID. The ID ARN contains the
     * arn:aws:kms
     *        namespace, followed by the Region of the key, the Amazon Web Services account ID of the key owner, the key
     * namespace,
     *        and then the key ID. For example, arn:aws:kms:us-east-1:012345678910:key/abcd1234-a123-456a-a12b-a123b4cd56ef.
     * ARN
     *        using key alias. The alias ARN contains the arn:aws:kms namespace, followed by the Region of the key, the
     * Amazon Web
     *        Services account ID of the key owner, the alias namespace, and then the key alias. For example,
     *        arn:aws:kms:us-east-1:012345678910:alias/ExampleAlias. Amazon Web Services parses KmsKeyId asynchronously,
     * meaning
     *        that the action you call may appear to complete even though you provided an invalid identifier. This action
     * will
     *        eventually report failure. The specified KMS key must exist in the Region that the snapshot is being copied
     * to.
     *        Amazon EBS does not support asymmetric KMS keys.
     * @param ?string $roleName The name of the role to use when not using the default role, 'vmimport'.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     */
    public function __construct(
        public readonly ?ClientData $clientData = null,
        public readonly ?string $clientToken = null,
        public readonly ?string $description = null,
        public readonly ?SnapshotDiskContainer $diskContainer = null,
        public readonly ?bool $dryRun = null,
        public readonly ?bool $encrypted = null,
        public readonly ?string $kmsKeyId = null,
        public readonly ?string $roleName = null,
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
        $s = Schemas::importSnapshotRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CLIENT_DATA = $m[0];
        self::$SCHEMA_CLIENT_TOKEN = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_DISK_CONTAINER = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
        self::$SCHEMA_ENCRYPTED = $m[5];
        self::$SCHEMA_KMS_KEY_ID = $m[6];
        self::$SCHEMA_ROLE_NAME = $m[7];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[8];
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
        if (isset($this->clientData)) {
            $serializer->serializeStruct(self::$SCHEMA_CLIENT_DATA, $this->clientData, 0);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 1);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->diskContainer)) {
            $serializer->serializeStruct(self::$SCHEMA_DISK_CONTAINER, $this->diskContainer, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
        if (isset($this->encrypted)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENCRYPTED, $this->encrypted, 5);
        }
        if (isset($this->kmsKeyId)) {
            $serializer->serializeString(self::$SCHEMA_KMS_KEY_ID, $this->kmsKeyId, 6);
        }
        if (isset($this->roleName)) {
            $serializer->serializeString(self::$SCHEMA_ROLE_NAME, $this->roleName, 7);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->clientData,
            1 => $this->clientToken,
            2 => $this->description,
            3 => $this->diskContainer,
            4 => $this->dryRun,
            5 => $this->encrypted,
            6 => $this->kmsKeyId,
            7 => $this->roleName,
            8 => $this->tagSpecifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->clientData,
            $this->clientToken,
            $this->description,
            $this->diskContainer,
            $this->dryRun,
            $this->encrypted,
            $this->kmsKeyId,
            $this->roleName,
            $this->tagSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
