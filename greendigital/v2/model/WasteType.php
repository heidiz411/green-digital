<?php
/** ประเภทขยะ (ตาราง types) พร้อมราคารับซื้อต่อกิโลกรัม */
class WasteType extends Model
{
    protected static string $table = 'types';

    public static function search(string $q): array
    {
        return Store::all('SELECT * FROM types WHERE name LIKE ? ORDER BY name', ['%' . $q . '%']);
    }
}
