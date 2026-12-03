<?php
/** ข่าวสาร/ความรู้ (ตาราง contents) */
class Content extends Model
{
    protected static string $table = 'contents';

    /** เฉพาะที่เปิดใช้งาน และอยู่ในช่วงเวลาเผยแพร่ */
    public static function published(int $limit = 6): array
    {
        return Store::all(
            'SELECT * FROM contents WHERE active=1'
            . ' AND (publish_at IS NULL OR publish_at<=NOW()) AND (expire_at IS NULL OR expire_at>NOW())'
            . ' ORDER BY COALESCE(publish_at,created_at) DESC LIMIT ' . max(1, $limit)
        );
    }

    public static function search(string $q): array
    {
        return Store::all(
            'SELECT * FROM contents WHERE title LIKE ? OR body LIKE ? ORDER BY id DESC LIMIT 500',
            ['%' . $q . '%', '%' . $q . '%']
        );
    }
}
