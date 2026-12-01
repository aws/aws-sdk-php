<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Configuration values that override the container image Dockerfile settings. For more information, see Container image
 * settings.
 */
final class ImageConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#ImageConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENTRY_POINT;
    private static Schema $SCHEMA_COMMAND;
    private static Schema $SCHEMA_WORKING_DIRECTORY;

    /**
     * @param list<string>|null $entryPoint
     * @param list<string>|null $command
     * @param ?string $workingDirectory Specifies the working directory.
     */
    public function __construct(
        public readonly ?array $entryPoint = null,
        public readonly ?array $command = null,
        public readonly ?string $workingDirectory = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::imageConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENTRY_POINT = $m[0];
        self::$SCHEMA_COMMAND = $m[1];
        self::$SCHEMA_WORKING_DIRECTORY = $m[2];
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
        if (isset($this->entryPoint)) {
            $serializer->serializeList(self::$SCHEMA_ENTRY_POINT, $this->entryPoint, 0);
        }
        if (isset($this->command)) {
            $serializer->serializeList(self::$SCHEMA_COMMAND, $this->command, 1);
        }
        if (isset($this->workingDirectory)) {
            $serializer->serializeString(self::$SCHEMA_WORKING_DIRECTORY, $this->workingDirectory, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->entryPoint,
            1 => $this->command,
            2 => $this->workingDirectory,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->entryPoint,
            $this->command,
            $this->workingDirectory
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
