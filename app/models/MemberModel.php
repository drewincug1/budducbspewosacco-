<?php class MemberModel extends Model {

    public function getAll(string $status = '', string $search = ''): array {
        return $this->callSP('sp_get_all_members', [$status, $search]);
    }

    public function getById(int $id): ?array {
        return $this->callSPRow('sp_get_member_by_id', [$id]);
    }

    public function getByPhone(string $phone): ?array {
        return $this->callSPRow('sp_get_member_by_phone', [$phone]);
    }

    public function save(array $d): ?array {
        return $this->callSPRow('sp_save_member', [
            $d['firstname'], $d['middle_name'] ?? null, $d['lastname'],
            $d['email'] ?? null, $d['phone'],
            $d['national_id'] ?? null, $d['identification_type'] ?? 'National ID',
            $d['identification_no'] ?? null, $d['identification_expiry'] ?? null,
            $d['issued_by'] ?? null, $d['gender'] ?? null,
            $d['dob'] ?? null, $d['literacy_level'] ?? null, $d['marital_status'] ?? null,
            $d['household_members'] ?? 0, $d['number_of_children'] ?? 0, $d['number_of_dependents'] ?? 0,
            $d['disability_type'] ?? 'Normal', $d['is_disabled'] ?? 0,
            $d['address'] ?? null, $d['address_type'] ?? null, $d['city_area'] ?? null,
            $d['sub_county'] ?? null, $d['parish'] ?? null, $d['village'] ?? null,
            $d['location'] ?? null, $d['mailing_address_1'] ?? null, $d['mailing_address_2'] ?? null,
            $d['occupation'] ?? null, $d['employment_type'] ?? null,
            $d['designation'] ?? null, $d['institution_name'] ?? null,
            $d['institution_details'] ?? null, $d['working_since'] ?? null, $d['work_permit_no'] ?? null,
            $d['gross_income'] ?? 0, $d['family_income'] ?? 0,
            $d['other_income'] ?? 0, $d['total_income'] ?? 0,
            $d['net_savings'] ?? 0, $d['rent_expenses'] ?? 0,
            $d['other_expenses'] ?? 0, $d['total_expenses'] ?? 0,
            Security::hashPassword($d['password']),
            $this->generateMemberNo(),
            $d['opened_by'] ?? 0,
            $d['payment_proof'] ?? null,
            $d['payment_ref'] ?? null
        ]);
    }

    public function update(int $id, array $d): void {
        $this->callSPExec('sp_update_member', [
            $id, $d['firstname'], $d['middle_name'] ?? null, $d['lastname'],
            $d['email'] ?? null, $d['phone'],
            $d['national_id'] ?? null, $d['identification_type'] ?? 'National ID',
            $d['identification_no'] ?? null, $d['identification_expiry'] ?? null,
            $d['issued_by'] ?? null, $d['gender'] ?? null,
            $d['dob'] ?? null, $d['literacy_level'] ?? null, $d['marital_status'] ?? null,
            $d['household_members'] ?? 0, $d['number_of_children'] ?? 0, $d['number_of_dependents'] ?? 0,
            $d['disability_type'] ?? 'Normal', $d['is_disabled'] ?? 0,
            $d['address'] ?? null, $d['address_type'] ?? null, $d['city_area'] ?? null,
            $d['sub_county'] ?? null, $d['parish'] ?? null, $d['village'] ?? null,
            $d['location'] ?? null, $d['mailing_address_1'] ?? null, $d['mailing_address_2'] ?? null,
            $d['occupation'] ?? null, $d['employment_type'] ?? null,
            $d['designation'] ?? null, $d['institution_name'] ?? null,
            $d['institution_details'] ?? null, $d['working_since'] ?? null, $d['work_permit_no'] ?? null,
            $d['gross_income'] ?? 0, $d['family_income'] ?? 0,
            $d['other_income'] ?? 0, $d['total_income'] ?? 0,
            $d['net_savings'] ?? 0, $d['rent_expenses'] ?? 0,
            $d['other_expenses'] ?? 0, $d['total_expenses'] ?? 0,
            $d['status'] ?? 'active',
            $d['payment_proof'] ?? null,
            $d['payment_ref'] ?? null
        ]);
    }

    public function getRelations(int $memberId): array {
        return $this->callSP('sp_get_member_relations', [$memberId]);
    }

    public function saveRelations(int $memberId, array $relations, string $type = ''): void {
        // First clear existing relations of this type (or all if type empty)
        $this->callSPExec('sp_delete_member_relations', [$memberId, $type]);
        
        foreach ($relations as $r) {
            if (empty($r['name'])) continue;
            $this->callSPExec('sp_save_member_relation', [
                $memberId, $r['relation_type'], $r['is_primary_nok'] ?? 0,
                $r['title'] ?? null, $r['name'], $r['address'] ?? null,
                $r['phone'] ?? null, $r['mobile'] ?? null, $r['email'] ?? null,
                $r['gender'] ?? null, $r['dob'] ?? null, $r['relation'] ?? null,
                $r['remarks'] ?? null, $r['id_number'] ?? null
            ]);
        }
    }

    public function delete(int $id): void {
        $this->callSPExec('sp_delete_member', [$id]);
    }

    private function generateMemberNo(): string {
        return 'BCPS-' . date('Y') . '-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
    }
}
