<?php
require_once __DIR__ . '/../Database.php';

final class SiteSetting
{
    public static function get(string $key): ?string
    {
        $statement = Database::connection()->prepare('SELECT setting_value FROM site_settings WHERE setting_key = :setting_key');
        $statement->execute(['setting_key' => $key]);
        $value = $statement->fetchColumn();
        return $value === false ? null : (string) $value;
    }

    public static function getAll(): array
    {
        return Database::connection()->query('SELECT setting_key, setting_value FROM site_settings ORDER BY setting_key')->fetchAll();
    }

    public static function update(string $key, string $value): bool
    {
        $statement = Database::connection()->prepare('INSERT INTO site_settings (setting_key, setting_value) VALUES (:setting_key, :setting_value) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
        return $statement->execute(['setting_key' => $key, 'setting_value' => $value]);
    }
}