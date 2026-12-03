<?php
/** บันทึกการส่งขยะรีไซเคิล (ตาราง records) */
class Record extends Model
{
    protected static string $table = 'records';

    /** รายการตามสิทธิ์ผู้ใช้ + ตัวกรอง (ใช้ Store::records) */
    public static function list(array $u, array $filters = []): array
    {
        return Store::records($u, $filters);
    }

    /** หาแถวที่ผู้ใช้มีสิทธิ์เห็น (สมาชิกเห็นเฉพาะของตนเอง) */
    public static function findFor(int $id, array $u): ?array
    {
        $r = Store::one(
            'SELECT r.*,u.full_name,o.name AS organization,t.name AS type_name,rv.full_name AS reviewer_name'
            . ' FROM records r JOIN users u ON u.id=r.user_id JOIN organizations o ON o.id=r.org_id'
            . ' JOIN types t ON t.id=r.type_id LEFT JOIN users rv ON rv.id=r.reviewer_id WHERE r.id=?',
            [$id]
        );
        if (!$r || (!staff($u) && (int) $r['user_id'] !== (int) $u['id'])) {
            return null;
        }
        return $r;
    }

    public static function review(int $id, string $status, string $note, int $reviewerId): void
    {
        Store::run(
            'UPDATE records SET status=?, review_note=?, reviewer_id=? WHERE id=?',
            [$status, $note, $status === 'pending' ? null : $reviewerId, $id]
        );
    }

    /** สรุปน้ำหนัก/มูลค่า (เฉพาะที่ตรวจรับแล้ว) แยกตามประเภท */
    public static function summaryByType(?int $userId = null, ?string $month = null): array
    {
        [$where, $args] = self::scope($userId, $month);
        return Store::all(
            'SELECT t.name, SUM(r.weight) weight, SUM(r.weight*r.price) amount, COUNT(*) cnt'
            . " FROM records r JOIN types t ON t.id=r.type_id WHERE r.status='approved' $where"
            . ' GROUP BY t.id, t.name ORDER BY weight DESC',
            $args
        );
    }

    public static function summaryByOrg(?string $month = null): array
    {
        [$where, $args] = self::scope(null, $month);
        return Store::all(
            'SELECT o.name, SUM(r.weight) weight, SUM(r.weight*r.price) amount, COUNT(*) cnt'
            . " FROM records r JOIN organizations o ON o.id=r.org_id WHERE r.status='approved' $where"
            . ' GROUP BY o.id, o.name ORDER BY weight DESC',
            $args
        );
    }

    public static function total(?int $userId = null, ?string $month = null, string $status = 'approved'): array
    {
        [$where, $args] = self::scope($userId, $month);
        return Store::one(
            'SELECT COALESCE(SUM(r.weight),0) weight, COALESCE(SUM(r.weight*r.price),0) amount, COUNT(*) cnt'
            . " FROM records r WHERE r.status=? $where",
            [$status, ...$args]
        );
    }

    private static function scope(?int $userId, ?string $month): array
    {
        $where = '';
        $args = [];
        if ($userId) {
            $where .= ' AND r.user_id=?';
            $args[] = $userId;
        }
        if ($month) {
            $where .= " AND DATE_FORMAT(r.record_date,'%Y-%m')=?";
            $args[] = $month;
        }
        return [$where, $args];
    }
}
