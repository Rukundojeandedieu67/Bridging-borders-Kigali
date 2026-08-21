<?php
require_once __DIR__ . '/../Database.php';

final class SectionVisibility
{
    public static function isVisible(string $sectionKey): bool
    {
        $statement = Database::connection()->prepare('SELECT is_visible FROM section_visibility WHERE section_key = :section_key');
        $statement->execute(['section_key' => $sectionKey]);
        $value = $statement->fetchColumn();
        return $value === false || (int) $value === 1;
    }

    public static function getAll(): array
    {
        return Database::connection()->query('SELECT section_key, is_visible FROM section_visibility ORDER BY section_key')->fetchAll();
    }

    public static function toggle(string $sectionKey, bool $visible): bool
    {
        $statement = Database::connection()->prepare('INSERT INTO section_visibility (section_key, is_visible) VALUES (:section_key, :is_visible) ON DUPLICATE KEY UPDATE is_visible = VALUES(is_visible)');
        return $statement->execute(['section_key' => $sectionKey, 'is_visible' => $visible ? 1 : 0]);
    }
}