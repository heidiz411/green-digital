<?php

class User extends Model
{
    protected static string $table = 'users';

    // คอลัมน์ที่ส่งออกไปหน้าเว็บได้ (ไม่รวมรหัสผ่าน/recovery_hash)
    public const PUBLIC_FIELDS = ['id', 'email', 'full_name', 'phone', 'address', 'role', 'active', 'created_at'];

    public static function findByEmail(string $email): ?array
    {
        return Store::one('SELECT * FROM users WHERE email=?', [$email]);
    }

    public static function safe(array $u): array
    {
        return array_intersect_key($u, array_flip(self::PUBLIC_FIELDS));
    }

    public static function search(string $column, string $q): array
    {
        $cols = ['full_name', 'email', 'phone', 'role'];
        $column = in_array($column, $cols, true) ? $column : 'full_name';
        return Store::all("SELECT * FROM users WHERE $column LIKE ? ORDER BY id DESC LIMIT 500", ['%' . $q . '%']);
    }
}
