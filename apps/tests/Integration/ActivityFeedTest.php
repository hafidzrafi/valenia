<?php

declare(strict_types=1);

namespace Tests\Integration;

/**
 * @internal
 *
 * @covers ::activity_row
 * @covers ::user_activity_page
 * @covers ::user_recent_activity
 */
final class ActivityFeedTest extends DatabaseTestCase
{
    public function testActivityFeedCombinesAuthAndAuditRowsForTheUser(): void
    {
        $username = 'activity-'.substr(hash('sha256', uniqid('', true)), 0, 12);

        $stmt = $this->pdo->prepare(
            "INSERT INTO users (username, full_name, role) VALUES (:username, 'Activity Test', 'admin') RETURNING id"
        );
        $stmt->execute(['username' => $username]);
        $userId = (string) $stmt->fetchColumn();

        $this->pdo->prepare(
            "INSERT INTO auth_events (event, username, user_id, user_agent, created_at)
             VALUES ('login_success', :username, :user, 'Mozilla/5.0 (Windows NT 10.0) Chrome/120.0', now() - interval '2 minutes')"
        )->execute(['username' => $username, 'user' => $userId]);

        $this->pdo->prepare(
            "INSERT INTO audit_logs (table_name, row_id, action, actor_id, old_data, new_data, created_at)
             VALUES ('visits', '00000000-0000-0000-0000-000000000001', 'UPDATE', :user,
                     '{\"status\":\"menunggu\"}'::jsonb, '{\"status\":\"dilayani\"}'::jsonb,
                     now() - interval '1 minute')"
        )->execute(['user' => $userId]);

        $page = user_activity_page($userId, $username, 1, 10);

        self::assertSame(2, $page['total']);
        self::assertSame(1, $page['pages']);
        self::assertCount(2, $page['rows']);

        self::assertSame('Memperbarui kunjungan', $page['rows'][0]['judul']);
        self::assertSame('Status: Menunggu → Dilayani', $page['rows'][0]['detail']);

        self::assertSame('Login ke sistem', $page['rows'][1]['judul']);
        self::assertSame('Akses dari perangkat Chrome, Windows', $page['rows'][1]['detail']);
    }

    public function testActivityFeedPaginatesAndClampsThePage(): void
    {
        $username = 'activity-page-'.substr(hash('sha256', uniqid('', true)), 0, 8);

        $stmt = $this->pdo->prepare(
            "INSERT INTO users (username, full_name, role) VALUES (:username, 'Activity Page', 'admin') RETURNING id"
        );
        $stmt->execute(['username' => $username]);
        $userId = (string) $stmt->fetchColumn();

        for ($i = 0; $i < 9; ++$i) {
            $this->pdo->prepare(
                "INSERT INTO auth_events (event, username, user_id, created_at)
                 VALUES ('login_success', :username, :user, now() - (:seconds || ' seconds')::interval)"
            )->execute([
                'username' => $username,
                'user' => $userId,
                'seconds' => (string) (100 - $i),
            ]);
        }

        $page = user_activity_page($userId, $username, 99, 4);

        self::assertSame(9, $page['total']);
        self::assertSame(3, $page['pages']);
        self::assertSame(3, $page['page']);
        self::assertCount(1, $page['rows']);
    }
}
