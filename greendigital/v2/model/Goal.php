<?php
/** เป้าหมายน้ำหนักขยะรายเดือนของสมาชิก (ตาราง goals) */
class Goal extends Model
{
    protected static string $table = 'goals';

    public static function forMonth(int $userId, string $month): ?array
    {
        return Store::one('SELECT * FROM goals WHERE user_id=? AND month=?', [$userId, $month]);
    }

    public static function set(int $userId, string $month, float $target): void
    {
        Store::run(
            'INSERT INTO goals(user_id,month,target) VALUES (?,?,?) ON DUPLICATE KEY UPDATE target=VALUES(target)',
            [$userId, $month, $target]
        );
    }
}
