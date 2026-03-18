<?php class AuthModel extends Model {

    public function getAdminByUsername(string $username): ?array {
        return $this->callSPRow('sp_admin_login', [$username]);
    }

    public function updateAdminLastLogin(int $id): void {
        $this->callSPExec('sp_update_admin_last_login', [$id]);
    }

    public function incrementAdminAttempts(int $id): void {
        $this->callSPExec('sp_increment_admin_attempts', [$id]);
    }

    public function getMemberByPhone(string $phone): ?array {
        return $this->callSPRow('sp_member_login', [$phone]);
    }

    public function updateMemberLastLogin(int $id): void {
        $this->callSPExec('sp_update_member_last_login', [$id]);
    }
}
