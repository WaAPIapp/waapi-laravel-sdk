<?php

declare(strict_types=1);

namespace WaAPI\WaAPI\Tests;

/**
 * The order of sendMedia()'s parameters is part of what this package promises:
 * a call without argument names relies on it. A flag that moves still sends a
 * request that looks complete, only with a different option in it -- or, where
 * the instance id used to be, through a different instance.
 */
class SendMediaTest extends TestCase
{
    use FakesTheApi;

    /** The flags after replyToMessageId and before the instance id, in the order of the signature. */
    private const FLAGS = [
        'previewLink',
        'asSticker',
        'asVoice',
        'asDocument',
        'firedandforget',
    ];

    /** The flags after the instance id, in the order of the signature. A new one goes to the end. */
    private const FLAGS_AFTER_THE_INSTANCE_ID = [
        'asGif',
        'asVideoNote',
        'asViewOnce',
        'asHd',
    ];

    public function test_every_flag_keeps_its_position(): void
    {
        foreach ([...self::FLAGS, 'instanceId', ...self::FLAGS_AFTER_THE_INSTANCE_ID] as $position => $flag) {
            if ($flag === 'instanceId') {
                continue;
            }

            $waapi = $this->fakeAction();
            $flags = array_fill(0, $position, null);
            $flags[] = true;

            $waapi->sendMedia('chatId-value', 'mediaUrl-value', null, null, null, null, ...$flags);

            $this->assertRequested('POST', '/api/v1/instances/1/client/action/send-media');
            $this->assertSame(
                ['chatId' => 'chatId-value', 'mediaUrl' => 'mediaUrl-value', $flag => '1'],
                $this->sentPayload(),
                "A call by position sent something other than {$flag}."
            );
        }
    }

    public function test_the_instance_id_keeps_its_position(): void
    {
        $waapi = $this->fakeAction();

        $waapi->sendMedia('chatId-value', 'mediaUrl-value', null, null, null, null, null, null, null, null, null, 77);

        $this->assertRequested('POST', '/api/v1/instances/77/client/action/send-media');
        $this->assertSame(['chatId' => 'chatId-value', 'mediaUrl' => 'mediaUrl-value'], $this->sentPayload());
    }

    public function test_an_option_can_be_set_by_name(): void
    {
        $waapi = $this->fakeAction();

        $waapi->sendMedia('chatId-value', mediaUrl: 'mediaUrl-value', asVideoNote: true);

        $this->assertSame(
            ['chatId' => 'chatId-value', 'mediaUrl' => 'mediaUrl-value', 'asVideoNote' => '1'],
            $this->sentPayload()
        );
    }
}
