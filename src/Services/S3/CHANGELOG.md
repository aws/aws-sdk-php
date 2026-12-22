# Changelog

## 4.0.0-alpha.2 - 2026-12-22

### Breaking changes

- Generated paginators for operations without modeled items or page size no longer offer withMaxItems(); only item paginators do.

### Enhancements

- Require smithy-php 0.1.0-RC.12 and regenerate the preview services.
- Declare modeled errors and the service exception with @throws on client operation methods.

## 4.0.0-alpha.1 - 2026-12-21

### Enhancements

- Require smithy-php 0.1.0-RC.11 and regenerate the preview services.
- Update the s3, sts, lambda, ec2, sesv2 and iam clients to the latest service models.

### Documentation

- Use the AWS IAM Identity Center service names in the README.
- Document the 4.0.0-alpha developer preview: the ten service packages, install steps and what the preview does not support.

### Miscellaneous

- Add LICENSE and NOTICE files to every split package.
