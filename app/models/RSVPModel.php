<?php
class RSVPModel extends Model {

    public function save(array $data): bool {
        return $this->callSPExec('sp_save_event_rsvp', [
            (int)$data['event_id'],
            Security::e($data['name']),
            Security::e($data['phone']),
            (int)($data['member_id'] ?? 0)
        ]);
    }
}
