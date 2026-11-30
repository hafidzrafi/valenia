<?php

declare(strict_types=1);

namespace Tests\Integration;

/**
 * Staff visit history: cross-date listing, filters, paging, and the detail
 * panel. The point of the page is that it is not limited to today, which is
 * what staff_today_visits() already covers.
 *
 * @internal
 *
 * @coversNothing
 */
final class HistoryFlowTest extends DatabaseTestCase
{
    public function testHistoryIncludesVisitsFromEarlierDates(): void
    {
        $service = $this->serviceId('Poli Umum');

        $today = \issue_guest_ticket($this->patient('950000000001', 'Riwayat Hari Ini'), $service, 'Demam');
        $past = \issue_guest_ticket($this->patient('950000000002', 'Riwayat Lampau'), $service, 'Batuk');
        $this->moveToPast((string) $past['visit_id'], 30);

        $page = \visit_history_page();
        $ids = array_column($page['rows'], 'id');

        self::assertContains((string) $today['visit_id'], $ids);
        self::assertContains((string) $past['visit_id'], $ids);

        // The contrast that makes this page worth having: the today table drops it.
        self::assertNotContains(
            (string) $past['visit_id'],
            array_column(\staff_today_visits(), 'id')
        );
    }

    public function testSearchMatchesPatientName(): void
    {
        $service = $this->serviceId('Poli Umum');

        $match = \issue_guest_ticket($this->patient('950000000010', 'Siti Aminah'), $service, 'Pusing');
        \issue_guest_ticket($this->patient('950000000011', 'Budi Santoso'), $service, 'Flu');

        $page = \visit_history_page('aminah');
        $ids = array_column($page['rows'], 'id');

        self::assertSame(1, $page['total']);
        self::assertSame((string) $match['visit_id'], $ids[0]);
    }

    public function testSearchMatchesIdentityNumberPrefix(): void
    {
        $service = $this->serviceId('Poli Umum');

        $match = \issue_guest_ticket($this->patient('950000000022', 'Rina Wati'), $service, 'Batuk');
        \issue_guest_ticket($this->patient('950000000033', 'Joko Susilo'), $service, 'Demam');

        $page = \visit_history_page('95000000002');

        self::assertSame(1, $page['total']);
        self::assertSame((string) $match['visit_id'], $page['rows'][0]['id']);
    }

    public function testFilterByServiceAndStatus(): void
    {
        $umum = $this->serviceId('Poli Umum');
        $gigi = $this->serviceId('Poli Gigi');

        $umumVisit = \issue_guest_ticket($this->patient('950000000040', 'Pasien Umum'), $umum, 'Demam');
        $gigiVisit = \issue_guest_ticket($this->patient('950000000041', 'Pasien Gigi'), $gigi, 'Sakit gigi');

        $byService = \visit_history_page('', (string) $gigi);

        self::assertSame(1, $byService['total']);
        self::assertSame((string) $gigiVisit['visit_id'], $byService['rows'][0]['id']);

        \advance_queue($umum, $this->adminId());

        $served = \visit_history_page('', '', 'dilayani');
        $servedIds = array_column($served['rows'], 'id');

        self::assertContains((string) $umumVisit['visit_id'], $servedIds);
        self::assertNotContains((string) $gigiVisit['visit_id'], $servedIds);

        self::assertSame(0, \visit_history_page('', '', 'selesai')['total']);
    }

    public function testPaginationSplitsRowsAndReportsTotal(): void
    {
        $service = $this->serviceId('Poli Gigi');

        for ($i = 1; $i <= 12; ++$i) {
            \issue_guest_ticket(
                $this->patient('9500000001'.str_pad((string) $i, 2, '0', STR_PAD_LEFT), 'Pasien '.$i),
                $service,
                'Keluhan '.$i
            );
        }

        $first = \visit_history_page('', '', '', 1, 10);
        $second = \visit_history_page('', '', '', 2, 10);
        $clamped = \visit_history_page('', '', '', 99, 10);

        self::assertSame(12, $first['total']);
        self::assertSame(2, $first['pages']);
        self::assertCount(10, $first['rows']);
        self::assertCount(2, $second['rows']);
        self::assertSame(2, $clamped['page'], 'A page past the end clamps to the last page.');
        self::assertCount(2, $clamped['rows']);
    }

    public function testDetailReturnsExaminationForAPastVisit(): void
    {
        $service = $this->serviceId('Poli Umum');
        $visit = \issue_guest_ticket($this->patient('950000000050', 'Pasien Detail'), $service, 'Sakit kepala');

        $doctor = $this->pdo->prepare(
            "INSERT INTO doctors (full_name, str_number, service_id, is_active)
             VALUES ('dr. Ayu Prameswari', 'STR-0001', :service, TRUE)
             RETURNING id"
        );
        $doctor->execute(['service' => $service]);
        $doctorId = (string) $doctor->fetchColumn();

        $this->pdo->prepare(
            "INSERT INTO examinations (visit_id, examiner_role, doctor_id, recorded_by, complaint, diagnosis, treatment, note)
             VALUES (:visit, 'dokter', :doctor, :actor, 'Sakit kepala', 'Tension headache', 'Paracetamol', 'Istirahat cukup')"
        )->execute([
            'visit' => $visit['visit_id'],
            'doctor' => $doctorId,
            'actor' => $this->adminId(),
        ]);

        $this->moveToPast((string) $visit['visit_id'], 3);

        $detail = \visit_history_detail((string) $visit['visit_id']);

        self::assertIsArray($detail);
        self::assertSame('Tension headache', $detail['diagnosis']);
        self::assertSame('Paracetamol', $detail['treatment']);
        self::assertSame('Istirahat cukup', $detail['note']);
        self::assertSame('Pasien Detail', $detail['full_name']);
        self::assertSame($visit['queue_code'], $detail['queue_code']);
        self::assertSame(['full_name' => 'dr. Ayu Prameswari'], $detail['doctor_on_duty']);
    }

    public function testDetailShowsNoDoctorWhenNobodyExaminedTheVisit(): void
    {
        $visit = \issue_guest_ticket(
            $this->patient('950000000051', 'Pasien Batal'),
            $this->serviceId('Poli Gigi'),
            'Sakit gigi'
        );

        $detail = \visit_history_detail((string) $visit['visit_id']);

        self::assertIsArray($detail);
        self::assertNull($detail['doctor_on_duty'], 'An unexamined visit shows no doctor.');
    }

    public function testDetailRejectsMalformedId(): void
    {
        self::assertNull(\visit_history_detail('not-a-uuid'));
    }

    private function patient(string $identityNumber, string $fullName): string
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO patients (identity_type, identity_number, full_name, birth_date, gender)
             VALUES ('NIM', :number, :name, '2000-01-01', 'L')
             RETURNING id"
        );
        $stmt->execute(['number' => $identityNumber, 'name' => $fullName]);

        return (string) $stmt->fetchColumn();
    }

    private function moveToPast(string $visitId, int $days): void
    {
        $stmt = $this->pdo->prepare('UPDATE visits SET queue_date = app_today() - :days::int WHERE id = :id');
        $stmt->bindValue(':days', $days, \PDO::PARAM_INT);
        $stmt->bindValue(':id', $visitId);
        $stmt->execute();
    }
}
