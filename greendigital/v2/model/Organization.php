<?php

class Organization extends Model
{
    protected static string $table = 'organizations';

    public static function search(string $q): array
    {
        return Store::all('SELECT * FROM organizations WHERE name LIKE ? ORDER BY name', ['%' . $q . '%']);
    }
}
