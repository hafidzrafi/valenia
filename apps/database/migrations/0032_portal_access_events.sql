-- 0032_portal_access_events.sql
-- FR-HIS-04 / VALENIA-72: portal access trail and unlock rate limiting.
--
-- One row per portal attempt or access. Failure rows feed the throttle; success,
-- open, cancel, and lock rows give the clinic an access trail. The table is
-- append-only from the application's point of view.

CREATE TABLE portal_access_events (
    id              BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    event           TEXT NOT NULL CHECK (event IN (
                        'unlock_success', 'unlock_failure', 'unlock_throttled',
                        'open', 'cancel', 'lock'
                    )),
    identity_number TEXT,
    patient_id      UUID REFERENCES patients(id) ON DELETE SET NULL,
    visit_id        UUID REFERENCES visits(id) ON DELETE SET NULL,
    ip_address      INET,
    user_agent      TEXT,
    created_at      TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE INDEX portal_access_events_identity_created_idx
    ON portal_access_events (identity_number, created_at);

CREATE INDEX portal_access_events_event_created_idx
    ON portal_access_events (event, created_at);

CREATE INDEX portal_access_events_patient_created_idx
    ON portal_access_events (patient_id, created_at);
