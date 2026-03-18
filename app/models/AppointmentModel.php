<?php class AppointmentModel extends Model {
    public function save(array $d): ?array {
        return $this->callSPRow('sp_save_appointment', [
            $d['fullname'], $d['email'] ?? null, $d['phone'],
            $d['subject'] ?? null, $d['message'],
            $d['preferred_date'] ?? null, $d['preferred_time'] ?? null,
        ]);
    }
    public function getAll(string $status = ''): array {
        return $this->callSP('sp_get_appointments', [$status]);
    }
    public function updateStatus(int $id, string $status, string $notes = ''): void {
        $this->callSPExec('sp_update_appointment_status', [$id, $status, $notes]);
    }
}
