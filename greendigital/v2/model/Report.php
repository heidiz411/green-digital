<?php
/** แจ้งปัญหา/ข้อเสนอแนะจากสมาชิก (ตาราง reports) */
class Report extends Model
{
    protected static string $table = 'reports';

    public static function listFor(array $u, string $q = ''): array
    {
        $sql = 'SELECT rp.*,u.full_name FROM reports rp JOIN users u ON u.id=rp.user_id WHERE rp.message LIKE ?';
        $args = ['%' . $q . '%'];
        if (!staff($u)) {
            $sql .= ' AND rp.user_id=?';
            $args[] = $u['id'];
        }
        return Store::all($sql . ' ORDER BY rp.is_read ASC, rp.id DESC LIMIT 500', $args);
    }

    public static function findFor(int $id, array $u): ?array
    {
        $r = Store::one('SELECT rp.*,u.full_name FROM reports rp JOIN users u ON u.id=rp.user_id WHERE rp.id=?', [$id]);
        if (!$r || (!staff($u) && (int) $r['user_id'] !== (int) $u['id'])) {
            return null;
        }
        return $r;
    }
}
