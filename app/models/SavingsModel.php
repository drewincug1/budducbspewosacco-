<?php class SavingsModel extends Model {

    public function getMemberSavings(int $memberId): array {
        return $this->callSP('sp_get_member_savings', [$memberId]);
    }

    public function deposit(int $memberId, float $amount, string $desc, int $recordedBy): ?array {
        return $this->callSPRow('sp_record_savings_deposit', [$memberId, $amount, $desc, $recordedBy]);
    }

    public function withdraw(int $memberId, float $amount, string $desc, int $recordedBy): ?array {
        return $this->callSPRow('sp_record_savings_withdrawal', [$memberId, $amount, $desc, $recordedBy]);
    }
}
