<?php
class Course
{
    public static function all(): array
    {
        return Database::get()->query(
            'SELECT c.*, COUNT(f.id) AS feedback_count, ROUND(AVG(f.rating), 1) AS avg_rating
             FROM courses c LEFT JOIN feedback f ON f.course_id = c.id
             GROUP BY c.id ORDER BY c.code'
        )->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $st = Database::get()->prepare('SELECT * FROM courses WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function create(array $d): void
    {
        $st = Database::get()->prepare('INSERT INTO courses (code, title, instructor) VALUES (?, ?, ?)');
        $st->execute([self::normalizeCode($d['code']), trim($d['title']), trim($d['instructor'])]);
    }

    public static function update(int $id, array $d): void
    {
        $st = Database::get()->prepare('UPDATE courses SET code = ?, title = ?, instructor = ? WHERE id = ?');
        $st->execute([self::normalizeCode($d['code']), trim($d['title']), trim($d['instructor']), $id]);
    }

    public static function delete(int $id): void
    {
        $st = Database::get()->prepare('DELETE FROM courses WHERE id = ?');
        $st->execute([$id]);
    }

    public static function normalizeCode(string $code): string
    {
        $code = strtoupper(preg_replace('/\s+/', '', $code));
        return preg_replace('/^([A-Z]+)(\d+)$/', '$1 $2', $code);
    }
}
