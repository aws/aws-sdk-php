<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class AddLayerVersionPermissionRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#AddLayerVersionPermissionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LAYER_NAME;
    private static Schema $SCHEMA_VERSION_NUMBER;
    private static Schema $SCHEMA_STATEMENT_ID;
    private static Schema $SCHEMA_ACTION;
    private static Schema $SCHEMA_PRINCIPAL;
    private static Schema $SCHEMA_ORGANIZATION_ID;
    private static Schema $SCHEMA_REVISION_ID;

    /**
     * @param ?string $layerName The name or Amazon Resource Name (ARN) of the layer. If you specify only the layer name, it
     *        is limited to 140 characters in length.
     * @param ?int $versionNumber The version number.
     * @param ?string $statementId An identifier that distinguishes the policy from others on the same layer version.
     * @param ?string $action The API action that grants access to the layer. For example, lambda:GetLayerVersion.
     * @param ?string $principal An account ID, or * to grant layer usage permission to all accounts in an organization, or
     *        all Amazon Web Services accounts (if organizationId is not specified). For the last case, make sure that you
     * really
     *        do want all Amazon Web Services accounts to have usage permission to this layer.
     * @param ?string $organizationId With the principal set to *, grant permission to all accounts in the specified
     *        organization.
     * @param ?string $revisionId Only update the policy if the revision ID matches the ID specified. Use this option to
     *        avoid modifying a policy that has changed since you last read it.
     */
    public function __construct(
        public readonly ?string $layerName = null,
        public readonly ?int $versionNumber = null,
        public readonly ?string $statementId = null,
        public readonly ?string $action = null,
        public readonly ?string $principal = null,
        public readonly ?string $organizationId = null,
        public readonly ?string $revisionId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::addLayerVersionPermissionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LAYER_NAME = $m[0];
        self::$SCHEMA_VERSION_NUMBER = $m[1];
        self::$SCHEMA_STATEMENT_ID = $m[2];
        self::$SCHEMA_ACTION = $m[3];
        self::$SCHEMA_PRINCIPAL = $m[4];
        self::$SCHEMA_ORGANIZATION_ID = $m[5];
        self::$SCHEMA_REVISION_ID = $m[6];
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
        if (isset($this->layerName)) {
            $serializer->serializeString(self::$SCHEMA_LAYER_NAME, $this->layerName, 0);
        }
        if (isset($this->versionNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_VERSION_NUMBER, $this->versionNumber, 1);
        }
        if (isset($this->statementId)) {
            $serializer->serializeString(self::$SCHEMA_STATEMENT_ID, $this->statementId, 2);
        }
        if (isset($this->action)) {
            $serializer->serializeString(self::$SCHEMA_ACTION, $this->action, 3);
        }
        if (isset($this->principal)) {
            $serializer->serializeString(self::$SCHEMA_PRINCIPAL, $this->principal, 4);
        }
        if (isset($this->organizationId)) {
            $serializer->serializeString(self::$SCHEMA_ORGANIZATION_ID, $this->organizationId, 5);
        }
        if (isset($this->revisionId)) {
            $serializer->serializeString(self::$SCHEMA_REVISION_ID, $this->revisionId, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->layerName,
            1 => $this->versionNumber,
            2 => $this->statementId,
            3 => $this->action,
            4 => $this->principal,
            5 => $this->organizationId,
            6 => $this->revisionId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->layerName,
            $this->versionNumber,
            $this->statementId,
            $this->action,
            $this->principal,
            $this->organizationId,
            $this->revisionId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
