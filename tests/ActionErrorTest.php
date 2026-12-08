<?php

declare(strict_types=1);

namespace WaAPI\WaAPI\Tests;

use WaAPI\WaAPISdk\Exceptions\FailedActionException;

/**
 * A refused action answers HTTP 200 with `data.status: error`, and waapi-php-sdk throws
 * FailedActionException for it. This package adds nothing on that path -- the exception
 * reaches the caller as the SDK built it -- so what is asserted here is that a caller of
 * this package's own methods gets the SDK's getErrorClass(): an internal error
 * (TypeError, ReferenceError, ActionError) told apart from a rejection by the messaging
 * platform (ServerStatusCodeError), and null for a refusal without an error.
 */
class ActionErrorTest extends TestCase
{
    use FakesTheApi;

    /**
     * @param  array<string, mixed>  $data
     */
    private function refused(array $data): FailedActionException
    {
        $waapi = $this->fakeResponse(['status' => 'success', 'instanceId' => '1', 'data' => ['status' => 'error'] + $data]);

        try {
            $waapi->updateGroupSettings('120363000000000001@g.us', true);
        } catch (FailedActionException $e) {
            $this->assertRequested('POST', '/api/v1/instances/1/client/action/update-group-settings');

            return $e;
        }

        $this->fail('A refused action must throw FailedActionException.');
    }

    public function test_an_internal_error_reaches_the_caller_with_its_class(): void
    {
        $e = $this->refused([
            'message' => 'failed to update group',
            'explanation' => 'The action failed because of an internal error. We have been notified and are looking into it.',
            'errorClass' => 'ActionError',
        ]);

        $this->assertSame('ActionError', $e->getErrorClass());
        $this->assertSame(
            'failed to update group (The action failed because of an internal error. We have been notified and are looking into it.)',
            $e->getMessage(),
        );
    }

    public function test_a_refusal_without_an_error_has_no_class(): void
    {
        $e = $this->refused(['message' => 'no permission for this group']);

        $this->assertNull($e->getErrorClass());
        $this->assertSame('no permission for this group', $e->getMessage());
    }
}
