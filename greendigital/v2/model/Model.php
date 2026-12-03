<?php
/**
 * คลาสแม่ของทุกโมเดล — ใช้ Store เป็นตัวติดต่อฐานข้อมูล
 * ชื่อตารางกำหนดในโค้ดเท่านั้น ไม่รับจากผู้ใช้
 */
abstract class Model
{
    protected static string $table;

    public static function find(int $id): ?array
    {
        return Store::one('SELECT * FROM ' . static::$table . ' WHERE id=?', [$id]);
    }

    public static function all(string $order = 'id DESC'): array
    {
        return Store::all('SELECT * FROM ' . static::$table . ' ORDER BY ' . $order);
    }

    public static function save(array $data, int $id = 0): int
    {
        return Store::save(static::$table, $data, $id);
    }

    public static function delete(int $id): bool
    {
        return Store::run('DELETE FROM ' . static::$table . ' WHERE id=?', [$id])->rowCount() > 0;
    }

    public static function count(string $where = '1=1', array $args = []): int
    {
        return (int) Store::one('SELECT COUNT(*) c FROM ' . static::$table . ' WHERE ' . $where, $args)['c'];
    }
}
