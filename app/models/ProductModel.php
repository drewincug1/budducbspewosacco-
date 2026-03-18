<?php
class ProductModel extends Model {
    public function getAll(): array {
        return $this->callSP('sp_get_products');
    }

    public function save(int $id, array $data): bool|int {
        $result = $this->callSPRow('sp_save_product', [
            $id,
            $data['name'],
            $data['description'],
            $data['category'],
            $data['icon'],
            $data['link'],
            $data['status']
        ]);
        return $result['new_id'] ?? false;
    }

    public function delete(int $id): bool {
        $this->callSPExec('sp_delete_product', [$id]);
        return true;
    }
}
