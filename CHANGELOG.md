# Changelog

## v2.3.0 - 2026-12-31

### Added

- `sendMedia()` takes four more options: `asGif` (a video plays in a loop, without sound), `asVideoNote` (a round video message), `asViewOnce` (the recipient can open the file only once) and `asHd` (an image with up to 2560 pixels on its longer side). They come after `$instanceId`, so existing calls keep their meaning.
- `createLabel()`, `updateLabel()` and `deleteLabel()` manage the labels of a business account.

## Unreleased

### Added

- `sendMedia()` takes four more options: `asGif` (a video plays in a loop, without sound), `asVideoNote` (a round video message), `asViewOnce` (the recipient can open the file only once) and `asHd` (an image with up to 2560 pixels on its longer side). They come after `$instanceId`, so existing calls keep their meaning.
- `createLabel()`, `updateLabel()` and `deleteLabel()` manage the labels of a business account.

## v2.2.0 - 2026-12-08

### Added

- `CallStreamReadyEvent` for the `call_stream_ready` webhook event (beta): an incoming call on an instance whose call policy connects calls to a voice agent of type `websocket_inbound`. The agent has to open a WebSocket to `streamUrl` within `expiresInSeconds`; the token in the URL is single-use, never log the URL.
- `FailedActionException::getErrorClass()` (from waapi-php-sdk v2.2): the class of the error behind a refused action — an internal error (`TypeError`, `ReferenceError`, `ActionError`) or a rejection by the messaging platform (`ServerStatusCodeError`); `null` for a refusal without an error. See "Errors" in the README.

### Changed

- Requires waapi-php-sdk ^2.2.

## v2.1.0 - 2026-10-30

### Added

- `MediaDownloadRetryEvent` for the `media_download_retry` webhook event: fired once for an incoming media message whose download had failed, with the file after a successful retry or a final error. Before, `EventType::from()` threw on the unknown name and the webhook route answered 500.
- `MediaDownloadedEvent` for the `media_downloaded` webhook event: the file of an incoming message is available; fetch it with `downloadMedia()`.

### Changed

- Requires Laravel 12 or 13. Every 10.x and 11.x release of `laravel/framework` is affected by security advisories, and Composer no longer installs them. Laravel 10 and 11 projects keep v2.0.0.

## v2.0.0 - 2026-09-04

### Breaking

- Requires PHP 8.2, up from ^8.1.
- Requires `waapi/waapi-php-sdk` 2.0.

### Added

- Typed methods for the remaining 101 client actions. The package named 25 of the API's 122; everything else reached users only through the generic `executeAction()`. The 25 hand-written methods are unchanged.
- `WaAPI::__construct()` takes an optional pre-built SDK as its second argument, so the client can be replaced in tests.
- A test suite that needs no network: 121 tests, 499 assertions.

### Fixed

- The webhook subscription wrappers called three SDK methods that the pinned v1.1.0 did not have, so installing this package produced three methods that fatal on call.
- The test workflow listened on a branch this repository does not have and had therefore never run. It also called `pest`, which this package does not depend on, and a fully passing suite exited non-zero.
- PHPStan ran on PHP 8.1 and could no longer install dependencies.
- `pinMessage()`'s nullable parameter is written `?int` rather than `int|null`.

## v1.2.0 - 2026-03-29

- Added support for Laravel 12 and Laravel 13
- Added `name`, `webhookUrl`, `webhookEvents` parameters to `createInstance()`
- Added `name` parameter to `updateInstance()`
- Added `getRequestStatus()` for async request tracking
- `updateInstance()` now returns `Instance` instead of `InstanceClientStatus`
- Updated CI test matrix (PHP 8.2–8.5, Laravel 10–13)

## v1.0.3 - 2023-09-11

refactored doc blocks and removed unnecessary debug log

## v1.0.2 - 2023-09-06

Bugfix on empty webhook data

## v1.0.0 Release

Initial package release
