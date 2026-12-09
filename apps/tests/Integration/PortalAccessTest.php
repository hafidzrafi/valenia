<?php

declare(strict_types=1);

namespace Tests\Integration;

/**
 * @internal
 *
 * @covers ::portal_access_log
 * @covers ::portal_unlock_blocked
 */
final class PortalAccessTest extends DatabaseTestCase
{
    public function testUnlockFailuresBlockTheIdentityAfterTheConfiguredLimit(): void
    {
        $identity = '9'.str_pad((string) random_int(0, 99999999999), 11, '0', STR_PAD_LEFT);

        for ($i = 0; $i < 5; ++$i) {
            portal_access_log('unlock_failure', $identity);
        }

        self::assertTrue(portal_unlock_blocked($identity));
    }

    public function testSuccessfulUnlockIsRecordedWithoutBlocking(): void
    {
        $identity = '8'.str_pad((string) random_int(0, 99999999999), 11, '0', STR_PAD_LEFT);

        portal_access_log('unlock_success', $identity, null);

        $row = $this->pdo->prepare(
            'SELECT event, identity_number FROM portal_access_events WHERE identity_number = :identity ORDER BY id DESC LIMIT 1'
        );
        $row->execute(['identity' => $identity]);
        $event = $row->fetch();

        self::assertIsArray($event);
        self::assertSame('unlock_success', $event['event']);
        self::assertFalse(portal_unlock_blocked($identity));
    }

    public function testThrottledEventsDoNotExtendTheLockout(): void
    {
        $identity = '6'.str_pad((string) random_int(0, 99999999999), 11, '0', STR_PAD_LEFT);

        for ($i = 0; $i < 4; ++$i) {
            portal_access_log('unlock_failure', $identity);
        }

        portal_access_log('unlock_throttled', $identity);

        self::assertFalse(portal_unlock_blocked($identity));
    }

    public function testTheIpCapBlocksNewIdentities(): void
    {
        $previous = $_SERVER['REMOTE_ADDR'] ?? null;
        $_SERVER['REMOTE_ADDR'] = '203.0.113.9';

        try {
            for ($i = 0; $i < 20; ++$i) {
                $identity = '5'.str_pad((string) $i, 11, '0', STR_PAD_LEFT);
                portal_access_log('unlock_failure', $identity);
            }

            self::assertTrue(portal_unlock_blocked('599999999999'));
        } finally {
            if (null === $previous) {
                unset($_SERVER['REMOTE_ADDR']);
            } else {
                $_SERVER['REMOTE_ADDR'] = $previous;
            }
        }
    }

    public function testThrottleWindowIgnoresOldFailures(): void
    {
        $identity = '7'.str_pad((string) random_int(0, 99999999999), 11, '0', STR_PAD_LEFT);

        $this->pdo->prepare(
            "INSERT INTO portal_access_events (event, identity_number, created_at)
             VALUES ('unlock_failure', :identity, now() - interval '2 hours')"
        )->execute(['identity' => $identity]);

        for ($i = 0; $i < 4; ++$i) {
            portal_access_log('unlock_failure', $identity);
        }

        self::assertFalse(portal_unlock_blocked($identity));
    }
}
