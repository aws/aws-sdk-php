<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class StateReasonCode implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.lambda#StateReasonCode';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function idle(): self
    {
        return self::$known['Idle'] ??= new self('Idle');
    }

    public static function creating(): self
    {
        return self::$known['Creating'] ??= new self('Creating');
    }

    public static function restoring(): self
    {
        return self::$known['Restoring'] ??= new self('Restoring');
    }

    public static function eniLimitExceeded(): self
    {
        return self::$known['EniLimitExceeded'] ??= new self('EniLimitExceeded');
    }

    public static function insufficientRolePermissions(): self
    {
        return self::$known['InsufficientRolePermissions'] ??= new self('InsufficientRolePermissions');
    }

    public static function invalidConfiguration(): self
    {
        return self::$known['InvalidConfiguration'] ??= new self('InvalidConfiguration');
    }

    public static function internalError(): self
    {
        return self::$known['InternalError'] ??= new self('InternalError');
    }

    public static function subnetOutOfIPAddresses(): self
    {
        return self::$known['SubnetOutOfIPAddresses'] ??= new self('SubnetOutOfIPAddresses');
    }

    public static function invalidSubnet(): self
    {
        return self::$known['InvalidSubnet'] ??= new self('InvalidSubnet');
    }

    public static function invalidSecurityGroup(): self
    {
        return self::$known['InvalidSecurityGroup'] ??= new self('InvalidSecurityGroup');
    }

    public static function imageDeleted(): self
    {
        return self::$known['ImageDeleted'] ??= new self('ImageDeleted');
    }

    public static function imageAccessDenied(): self
    {
        return self::$known['ImageAccessDenied'] ??= new self('ImageAccessDenied');
    }

    public static function invalidImage(): self
    {
        return self::$known['InvalidImage'] ??= new self('InvalidImage');
    }

    public static function kMSKeyAccessDenied(): self
    {
        return self::$known['KMSKeyAccessDenied'] ??= new self('KMSKeyAccessDenied');
    }

    public static function kMSKeyNotFound(): self
    {
        return self::$known['KMSKeyNotFound'] ??= new self('KMSKeyNotFound');
    }

    public static function invalidStateKMSKey(): self
    {
        return self::$known['InvalidStateKMSKey'] ??= new self('InvalidStateKMSKey');
    }

    public static function disabledKMSKey(): self
    {
        return self::$known['DisabledKMSKey'] ??= new self('DisabledKMSKey');
    }

    public static function eFSIOError(): self
    {
        return self::$known['EFSIOError'] ??= new self('EFSIOError');
    }

    public static function eFSMountConnectivityError(): self
    {
        return self::$known['EFSMountConnectivityError'] ??= new self('EFSMountConnectivityError');
    }

    public static function eFSMountFailure(): self
    {
        return self::$known['EFSMountFailure'] ??= new self('EFSMountFailure');
    }

    public static function eFSMountTimeout(): self
    {
        return self::$known['EFSMountTimeout'] ??= new self('EFSMountTimeout');
    }

    public static function invalidRuntime(): self
    {
        return self::$known['InvalidRuntime'] ??= new self('InvalidRuntime');
    }

    public static function invalidZipFileException(): self
    {
        return self::$known['InvalidZipFileException'] ??= new self('InvalidZipFileException');
    }

    public static function functionError(): self
    {
        return self::$known['FunctionError'] ??= new self('FunctionError');
    }

    public static function serviceQuotaExceededException(): self
    {
        return self::$known['ServiceQuotaExceededException'] ??= new self('ServiceQuotaExceededException');
    }

    public static function vcpuLimitExceeded(): self
    {
        return self::$known['VcpuLimitExceeded'] ??= new self('VcpuLimitExceeded');
    }

    public static function capacityProviderScalingLimitExceeded(): self
    {
        return self::$known['CapacityProviderScalingLimitExceeded'] ??= new self('CapacityProviderScalingLimitExceeded');
    }

    public static function insufficientCapacity(): self
    {
        return self::$known['InsufficientCapacity'] ??= new self('InsufficientCapacity');
    }

    public static function eC2RequestLimitExceeded(): self
    {
        return self::$known['EC2RequestLimitExceeded'] ??= new self('EC2RequestLimitExceeded');
    }

    public static function functionErrorInitTimeout(): self
    {
        return self::$known['FunctionError.InitTimeout'] ??= new self('FunctionError.InitTimeout');
    }

    public static function functionErrorRuntimeInitError(): self
    {
        return self::$known['FunctionError.RuntimeInitError'] ??= new self('FunctionError.RuntimeInitError');
    }

    public static function functionErrorExtensionInitError(): self
    {
        return self::$known['FunctionError.ExtensionInitError'] ??= new self('FunctionError.ExtensionInitError');
    }

    public static function functionErrorInvalidEntryPoint(): self
    {
        return self::$known['FunctionError.InvalidEntryPoint'] ??= new self('FunctionError.InvalidEntryPoint');
    }

    public static function functionErrorInvalidWorkingDirectory(): self
    {
        return self::$known['FunctionError.InvalidWorkingDirectory'] ??= new self('FunctionError.InvalidWorkingDirectory');
    }

    public static function functionErrorPermissionDenied(): self
    {
        return self::$known['FunctionError.PermissionDenied'] ??= new self('FunctionError.PermissionDenied');
    }

    public static function functionErrorTooManyExtensions(): self
    {
        return self::$known['FunctionError.TooManyExtensions'] ??= new self('FunctionError.TooManyExtensions');
    }

    public static function functionErrorInitResourceExhausted(): self
    {
        return self::$known['FunctionError.InitResourceExhausted'] ??= new self('FunctionError.InitResourceExhausted');
    }

    public static function disallowedByVpcEncryptionControl(): self
    {
        return self::$known['DisallowedByVpcEncryptionControl'] ??= new self('DisallowedByVpcEncryptionControl');
    }

    public static function drainingDurableExecutions(): self
    {
        return self::$known['DrainingDurableExecutions'] ??= new self('DrainingDurableExecutions');
    }

    public static function incompatibleAcceleratorInstanceTypes(): self
    {
        return self::$known['IncompatibleAcceleratorInstanceTypes'] ??= new self('IncompatibleAcceleratorInstanceTypes');
    }

    public static function dependencyError(): self
    {
        return self::$known['DependencyError'] ??= new self('DependencyError');
    }

    /**
     * Create an instance from a string value.
     *
     * Known values are cached as singletons.
     * Unknown values create a fresh instance
     * for forward-compatibility with newer service versions.
     *
     * @param string $value
     * @return self
     */
    public static function fromValue(string $value): self
    {
        return match ($value) {
            'Idle' => self::$known['Idle'] ??= new self('Idle'),
            'Creating' => self::$known['Creating'] ??= new self('Creating'),
            'Restoring' => self::$known['Restoring'] ??= new self('Restoring'),
            'EniLimitExceeded' => self::$known['EniLimitExceeded'] ??= new self('EniLimitExceeded'),
            'InsufficientRolePermissions' => self::$known['InsufficientRolePermissions'] ??= new self('InsufficientRolePermissions'),
            'InvalidConfiguration' => self::$known['InvalidConfiguration'] ??= new self('InvalidConfiguration'),
            'InternalError' => self::$known['InternalError'] ??= new self('InternalError'),
            'SubnetOutOfIPAddresses' => self::$known['SubnetOutOfIPAddresses'] ??= new self('SubnetOutOfIPAddresses'),
            'InvalidSubnet' => self::$known['InvalidSubnet'] ??= new self('InvalidSubnet'),
            'InvalidSecurityGroup' => self::$known['InvalidSecurityGroup'] ??= new self('InvalidSecurityGroup'),
            'ImageDeleted' => self::$known['ImageDeleted'] ??= new self('ImageDeleted'),
            'ImageAccessDenied' => self::$known['ImageAccessDenied'] ??= new self('ImageAccessDenied'),
            'InvalidImage' => self::$known['InvalidImage'] ??= new self('InvalidImage'),
            'KMSKeyAccessDenied' => self::$known['KMSKeyAccessDenied'] ??= new self('KMSKeyAccessDenied'),
            'KMSKeyNotFound' => self::$known['KMSKeyNotFound'] ??= new self('KMSKeyNotFound'),
            'InvalidStateKMSKey' => self::$known['InvalidStateKMSKey'] ??= new self('InvalidStateKMSKey'),
            'DisabledKMSKey' => self::$known['DisabledKMSKey'] ??= new self('DisabledKMSKey'),
            'EFSIOError' => self::$known['EFSIOError'] ??= new self('EFSIOError'),
            'EFSMountConnectivityError' => self::$known['EFSMountConnectivityError'] ??= new self('EFSMountConnectivityError'),
            'EFSMountFailure' => self::$known['EFSMountFailure'] ??= new self('EFSMountFailure'),
            'EFSMountTimeout' => self::$known['EFSMountTimeout'] ??= new self('EFSMountTimeout'),
            'InvalidRuntime' => self::$known['InvalidRuntime'] ??= new self('InvalidRuntime'),
            'InvalidZipFileException' => self::$known['InvalidZipFileException'] ??= new self('InvalidZipFileException'),
            'FunctionError' => self::$known['FunctionError'] ??= new self('FunctionError'),
            'ServiceQuotaExceededException' => self::$known['ServiceQuotaExceededException'] ??= new self('ServiceQuotaExceededException'),
            'VcpuLimitExceeded' => self::$known['VcpuLimitExceeded'] ??= new self('VcpuLimitExceeded'),
            'CapacityProviderScalingLimitExceeded' => self::$known['CapacityProviderScalingLimitExceeded'] ??= new self('CapacityProviderScalingLimitExceeded'),
            'InsufficientCapacity' => self::$known['InsufficientCapacity'] ??= new self('InsufficientCapacity'),
            'EC2RequestLimitExceeded' => self::$known['EC2RequestLimitExceeded'] ??= new self('EC2RequestLimitExceeded'),
            'FunctionError.InitTimeout' => self::$known['FunctionError.InitTimeout'] ??= new self('FunctionError.InitTimeout'),
            'FunctionError.RuntimeInitError' => self::$known['FunctionError.RuntimeInitError'] ??= new self('FunctionError.RuntimeInitError'),
            'FunctionError.ExtensionInitError' => self::$known['FunctionError.ExtensionInitError'] ??= new self('FunctionError.ExtensionInitError'),
            'FunctionError.InvalidEntryPoint' => self::$known['FunctionError.InvalidEntryPoint'] ??= new self('FunctionError.InvalidEntryPoint'),
            'FunctionError.InvalidWorkingDirectory' => self::$known['FunctionError.InvalidWorkingDirectory'] ??= new self('FunctionError.InvalidWorkingDirectory'),
            'FunctionError.PermissionDenied' => self::$known['FunctionError.PermissionDenied'] ??= new self('FunctionError.PermissionDenied'),
            'FunctionError.TooManyExtensions' => self::$known['FunctionError.TooManyExtensions'] ??= new self('FunctionError.TooManyExtensions'),
            'FunctionError.InitResourceExhausted' => self::$known['FunctionError.InitResourceExhausted'] ??= new self('FunctionError.InitResourceExhausted'),
            'DisallowedByVpcEncryptionControl' => self::$known['DisallowedByVpcEncryptionControl'] ??= new self('DisallowedByVpcEncryptionControl'),
            'DrainingDurableExecutions' => self::$known['DrainingDurableExecutions'] ??= new self('DrainingDurableExecutions'),
            'IncompatibleAcceleratorInstanceTypes' => self::$known['IncompatibleAcceleratorInstanceTypes'] ??= new self('IncompatibleAcceleratorInstanceTypes'),
            'DependencyError' => self::$known['DependencyError'] ??= new self('DependencyError'),
            default => new self($value),
        };
    }

    /**
     * Returns all known enum values.
     *
     * @return list<self>
     */
    public static function cases(): array
    {
        return [self::idle(), self::creating(), self::restoring(), self::eniLimitExceeded(), self::insufficientRolePermissions(), self::invalidConfiguration(), self::internalError(), self::subnetOutOfIPAddresses(), self::invalidSubnet(), self::invalidSecurityGroup(), self::imageDeleted(), self::imageAccessDenied(), self::invalidImage(), self::kMSKeyAccessDenied(), self::kMSKeyNotFound(), self::invalidStateKMSKey(), self::disabledKMSKey(), self::eFSIOError(), self::eFSMountConnectivityError(), self::eFSMountFailure(), self::eFSMountTimeout(), self::invalidRuntime(), self::invalidZipFileException(), self::functionError(), self::serviceQuotaExceededException(), self::vcpuLimitExceeded(), self::capacityProviderScalingLimitExceeded(), self::insufficientCapacity(), self::eC2RequestLimitExceeded(), self::functionErrorInitTimeout(), self::functionErrorRuntimeInitError(), self::functionErrorExtensionInitError(), self::functionErrorInvalidEntryPoint(), self::functionErrorInvalidWorkingDirectory(), self::functionErrorPermissionDenied(), self::functionErrorTooManyExtensions(), self::functionErrorInitResourceExhausted(), self::disallowedByVpcEncryptionControl(), self::drainingDurableExecutions(), self::incompatibleAcceleratorInstanceTypes(), self::dependencyError()];
    }

    public function getValue(): string
    {
        return $this->value;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return Schemas::stateReasonCode();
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
        $serializer->serializeString(self::schema(), $this->value, $idx);
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
