<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\LastUpdateStatus;
use Aws\Services\Lambda\Shape\LayerLastUpdateStatusReasonCode;
use Aws\Services\Lambda\Shape\LayerState;
use Aws\Services\Lambda\Shape\LayerStateReasonCode;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class CreateLayerResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#CreateLayerResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LAYER_NAME;
    private static Schema $SCHEMA_LAYER_ARN;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_LAST_MODIFIED;
    private static Schema $SCHEMA_STATE_REASON;
    private static Schema $SCHEMA_STATE_REASON_CODE;
    private static Schema $SCHEMA_LAST_UPDATE_STATUS;
    private static Schema $SCHEMA_LAST_UPDATE_STATUS_REASON;
    private static Schema $SCHEMA_LAST_UPDATE_STATUS_REASON_CODE;

    public readonly ?LayerState $state;
    public readonly ?LayerStateReasonCode $stateReasonCode;
    public readonly ?LastUpdateStatus $lastUpdateStatus;
    public readonly ?LayerLastUpdateStatusReasonCode $lastUpdateStatusReasonCode;

    /**
     * @param ?string $layerName The name of the layer.
     * @param ?string $layerArn The ARN of the layer.
     * @param ?string $description The description of the layer.
     * @param ?LayerState $state The current state of the layer. Possible values are Pending, Active, Failed, and Deleting.
     * @param ?string $lastModified The date and time that the layer was last modified.
     * @param ?string $stateReason The reason for the layer's current state. You get this value only when State is Failed.
     * @param ?LayerStateReasonCode $stateReasonCode The reason code for the layer's current state. You get this value only
     *        when State is Failed.
     * @param ?LastUpdateStatus $lastUpdateStatus The status of the last update to the layer. CreateLayer doesn't return
     *        this value.
     * @param ?string $lastUpdateStatusReason The reason for the last update to the layer. You get this value only when
     *        LastUpdateStatus is Failed.
     * @param ?LayerLastUpdateStatusReasonCode $lastUpdateStatusReasonCode The reason code for the last update to the layer.
     *        You get this value only when LastUpdateStatus is Failed.
     */
    public function __construct(
        public readonly ?string $layerName = null,
        public readonly ?string $layerArn = null,
        public readonly ?string $description = null,
        LayerState|string|null $state = null,
        public readonly ?string $lastModified = null,
        public readonly ?string $stateReason = null,
        LayerStateReasonCode|string|null $stateReasonCode = null,
        LastUpdateStatus|string|null $lastUpdateStatus = null,
        public readonly ?string $lastUpdateStatusReason = null,
        LayerLastUpdateStatusReasonCode|string|null $lastUpdateStatusReasonCode = null
    ) {
        $this->state = $state === null || $state instanceof LayerState ? $state : LayerState::fromValue($state);
        $this->stateReasonCode = $stateReasonCode === null || $stateReasonCode instanceof LayerStateReasonCode ? $stateReasonCode : LayerStateReasonCode::fromValue($stateReasonCode);
        $this->lastUpdateStatus = $lastUpdateStatus === null || $lastUpdateStatus instanceof LastUpdateStatus ? $lastUpdateStatus : LastUpdateStatus::fromValue($lastUpdateStatus);
        $this->lastUpdateStatusReasonCode = $lastUpdateStatusReasonCode === null || $lastUpdateStatusReasonCode instanceof LayerLastUpdateStatusReasonCode ? $lastUpdateStatusReasonCode : LayerLastUpdateStatusReasonCode::fromValue($lastUpdateStatusReasonCode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createLayerResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LAYER_NAME = $m[0];
        self::$SCHEMA_LAYER_ARN = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_STATE = $m[3];
        self::$SCHEMA_LAST_MODIFIED = $m[4];
        self::$SCHEMA_STATE_REASON = $m[5];
        self::$SCHEMA_STATE_REASON_CODE = $m[6];
        self::$SCHEMA_LAST_UPDATE_STATUS = $m[7];
        self::$SCHEMA_LAST_UPDATE_STATUS_REASON = $m[8];
        self::$SCHEMA_LAST_UPDATE_STATUS_REASON_CODE = $m[9];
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
        if (isset($this->layerArn)) {
            $serializer->serializeString(self::$SCHEMA_LAYER_ARN, $this->layerArn, 1);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 3);
        }
        if (isset($this->lastModified)) {
            $serializer->serializeString(self::$SCHEMA_LAST_MODIFIED, $this->lastModified, 4);
        }
        if (isset($this->stateReason)) {
            $serializer->serializeString(self::$SCHEMA_STATE_REASON, $this->stateReason, 5);
        }
        if (isset($this->stateReasonCode)) {
            $serializer->serializeString(self::$SCHEMA_STATE_REASON_CODE, $this->stateReasonCode->value, 6);
        }
        if (isset($this->lastUpdateStatus)) {
            $serializer->serializeString(self::$SCHEMA_LAST_UPDATE_STATUS, $this->lastUpdateStatus->value, 7);
        }
        if (isset($this->lastUpdateStatusReason)) {
            $serializer->serializeString(self::$SCHEMA_LAST_UPDATE_STATUS_REASON, $this->lastUpdateStatusReason, 8);
        }
        if (isset($this->lastUpdateStatusReasonCode)) {
            $serializer->serializeString(self::$SCHEMA_LAST_UPDATE_STATUS_REASON_CODE, $this->lastUpdateStatusReasonCode->value, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->layerName,
            1 => $this->layerArn,
            2 => $this->description,
            3 => $this->state,
            4 => $this->lastModified,
            5 => $this->stateReason,
            6 => $this->stateReasonCode,
            7 => $this->lastUpdateStatus,
            8 => $this->lastUpdateStatusReason,
            9 => $this->lastUpdateStatusReasonCode,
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
            $this->layerArn,
            $this->description,
            $this->state,
            $this->lastModified,
            $this->stateReason,
            $this->stateReasonCode,
            $this->lastUpdateStatus,
            $this->lastUpdateStatusReason,
            $this->lastUpdateStatusReasonCode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
