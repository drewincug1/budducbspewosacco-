<?php class EventModel extends Model {

    public function getAll(int $limit = 0, bool $featuredOnly = false): array {
        return $this->callSP('sp_get_events', [$limit, (int)$featuredOnly]);
    }

    public function getById(int $id): ?array {
        return $this->callSPRow('sp_get_event_by_id', [$id]);
    }

    public function save(int $id, array $d, string $imgPath = ''): ?array {
        return $this->callSPRow('sp_save_event', [
            $id, $d['title'], $d['description'] ?? '',
            $d['event_date'], $d['event_time'] ?? null,
            $d['location'] ?? '', $imgPath,
            (int)($d['is_featured'] ?? 0), (int)($d['status'] ?? 1),
        ]);
    }

    public function delete(int $id): array {
        return $this->callSPRow('sp_delete_event', [$id]) ?? [];
    }
}
