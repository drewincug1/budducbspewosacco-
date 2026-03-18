<?php class LoanModel extends Model {

    public function getAll(string $status = ''): array {
        return $this->callSP('sp_get_all_loans', [$status]);
    }

    public function getMemberLoans(int $memberId): array {
        return $this->callSP('sp_get_member_loans', [$memberId]);
    }

    public function getById(int $id): ?array {
        return $this->callSPRow('sp_get_loan_by_id', [$id]);
    }

    public function apply(array $d): ?array {
        return $this->callSPRow('sp_apply_loan', [
            $d['member_id'], $d['amount'], $d['purpose'],
            $d['repayment_period'], $d['guarantor_id'] ?? null, $d['collateral'] ?? null,
        ]);
    }

    public function approve(int $loanId, int $approvedBy): void {
        $this->callSPExec('sp_approve_loan', [$loanId, $approvedBy]);
    }

    public function reject(int $loanId, int $approvedBy, string $reason): void {
        $this->callSPExec('sp_reject_loan', [$loanId, $approvedBy, $reason]);
    }

    public function recordRepayment(int $loanId, int $memberId, float $amount, int $recordedBy): ?array {
        return $this->callSPRow('sp_record_loan_repayment', [$loanId, $memberId, $amount, $recordedBy]);
    }
}
