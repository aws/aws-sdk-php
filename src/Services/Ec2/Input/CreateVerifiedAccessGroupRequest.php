<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\VerifiedAccessSseSpecificationRequest;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateVerifiedAccessGroupRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVerifiedAccessGroupRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VERIFIED_ACCESS_INSTANCE_ID;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_POLICY_DOCUMENT;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_SSE_SPECIFICATION;

    /**
     * @param ?string $verifiedAccessInstanceId The ID of the Verified Access instance.
     * @param ?string $description A description for the Verified Access group.
     * @param ?string $policyDocument The Verified Access policy document.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?string $clientToken A unique, case-sensitive token that you provide to ensure idempotency of your
     *        modification request. For more information, see Ensuring idempotency.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?VerifiedAccessSseSpecificationRequest $sseSpecification The options for server side encryption.
     */
    public function __construct(
        public readonly ?string $verifiedAccessInstanceId = null,
        public readonly ?string $description = null,
        public readonly ?string $policyDocument = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?string $clientToken = null,
        public readonly ?bool $dryRun = null,
        public readonly ?VerifiedAccessSseSpecificationRequest $sseSpecification = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createVerifiedAccessGroupRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VERIFIED_ACCESS_INSTANCE_ID = $m[0];
        self::$SCHEMA_DESCRIPTION = $m[1];
        self::$SCHEMA_POLICY_DOCUMENT = $m[2];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[3];
        self::$SCHEMA_CLIENT_TOKEN = $m[4];
        self::$SCHEMA_DRY_RUN = $m[5];
        self::$SCHEMA_SSE_SPECIFICATION = $m[6];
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
        if (isset($this->verifiedAccessInstanceId)) {
            $serializer->serializeString(self::$SCHEMA_VERIFIED_ACCESS_INSTANCE_ID, $this->verifiedAccessInstanceId, 0);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 1);
        }
        if (isset($this->policyDocument)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_DOCUMENT, $this->policyDocument, 2);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 3);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 4);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 5);
        }
        if (isset($this->sseSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_SSE_SPECIFICATION, $this->sseSpecification, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->verifiedAccessInstanceId,
            1 => $this->description,
            2 => $this->policyDocument,
            3 => $this->tagSpecifications,
            4 => $this->clientToken,
            5 => $this->dryRun,
            6 => $this->sseSpecification,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->verifiedAccessInstanceId,
            $this->description,
            $this->policyDocument,
            $this->tagSpecifications,
            $this->clientToken,
            $this->dryRun,
            $this->sseSpecification
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
