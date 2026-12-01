<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\CancelCapacityReservationRequest;
use Aws\Services\Ec2\Output\CancelCapacityReservationResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Cancels the specified Capacity Reservation, releases the reserved capacity, and changes the Capacity Reservation's
 * state to cancelled. You can cancel a Capacity Reservation that is in the following states: assessing scheduled —
 * requires a cancellation quote. Use CreateCapacityReservationCancellationQuote to generate a quote, then pass the
 * quote ID with ApplyCancellationCharges set to commitment-wind-down. The cancellation charge depends on how close the
 * reservation is to its start date. active and there is no commitment duration or the commitment duration has elapsed.
 * active during the commitment duration — requires a cancellation quote. Use
 * CreateCapacityReservationCancellationQuote to generate a quote, then pass the quote ID with ApplyCancellationCharges
 * set to commitment-wind-down. The Capacity Reservation transitions to cancelling while charges are applied. delayed
 * — the commitment duration is waived, so no cancellation charge applies. You can't modify or cancel a Capacity
 * Block. For more information, see Capacity Blocks for ML. Instances running in the reserved capacity continue running
 * until you stop them. Stopped instances that target the Capacity Reservation can no longer launch. Modify these
 * instances to either target a different Capacity Reservation, launch On-Demand Instance capacity, or run in any open
 * Capacity Reservation that has matching attributes and sufficient capacity.
 */
final class CancelCapacityReservationOperation implements OperationInterface
{
    public const NAME = 'CancelCapacityReservation';
    public const ID = 'com.amazonaws.ec2#CancelCapacityReservation';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = CancelCapacityReservationRequest::class;
    public const OUTPUT_CLASS = CancelCapacityReservationResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'CancelCapacityReservation';

    private static ?self $INSTANCE = null;
    private static ?Schema $SCHEMA = null;

    public static function instance(): self
    {
        return self::$INSTANCE ??= new self();
    }

    private function __construct() {}

    public function getName(): string
    {
        return self::NAME;
    }

    public function getId(): string
    {
        return self::ID;
    }

    public function getServiceId(): string
    {
        return self::SERVICE_ID;
    }

    public function getServiceExceptionClass(): string
    {
        return Ec2Exception::class;
    }

    public function getRuntimeIdentity(): string
    {
        return self::class;
    }

    public function getEffectiveAuthSchemes(): array
    {
        return self::AUTH_SCHEMES;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return self::$SCHEMA ??= new Schema(
            id: 'com.amazonaws.ec2#CancelCapacityReservation',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return CancelCapacityReservationRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CancelCapacityReservationResult::schema();
    }

    public function getOutputSchema(): Schema
    {
        return self::outputSchema();
    }

    /**
     * @return list<Schema> Modeled error schemas.
     */
    public function getErrorSchemas(): array
    {
        return [];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return CancelCapacityReservationRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CancelCapacityReservationResult::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return null;
    }

    public function getInputStreamMember(): ?Schema
    {
        return null;
    }

    public function getOutputStreamMember(): ?Schema
    {
        return null;
    }
}
