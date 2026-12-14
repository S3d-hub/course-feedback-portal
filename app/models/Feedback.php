<?php
/** Main resource: course feedback entries. */
class Feedback
{
    private const SELECT = 'SELECT f.*, c.code, c.title AS course_title, u.name AS author
                            FROM feedback f
                            JOIN courses c ON c.id = f.course_id
                            JOIN users u ON u.id = f.user_id';

    /** Students see their own feedback; admins see everything. Optional course filter. */
    public static function list(array $user, ?int $courseId = null): array
    {
        $where = [];
        $args = [];
        if ($user['role'] !== 'admin') {
            $where[] = 'f.user_id = ?';
            $args[] = $user['id'];
        }
        if ($courseId) {
            $where[] = 'f.course_id = ?';
            $args[] = $courseId;
        }
        $sql = self::SELECT . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY f.created_at DESC, f.id DESC';
        $st = Database::get()->prepare($sql);
        $st->execute($args);
        return $st->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $st = Database::get()->prepare(self::SELECT . ' WHERE f.id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function existsFor(int $userId, int $courseId, ?int $exceptId = null): bool
    {
        $st = Database::get()->prepare('SELECT COUNT(*) FROM feedback WHERE user_id = ? AND course_id = ? AND id <> ?');
        $st->execute([$userId, $courseId, $exceptId ?? 0]);
        return (int)$st->fetchColumn() > 0;
    }

    public static function create(int $userId, array $d): int
    {
        $st = Database::get()->prepare(
            'INSERT INTO feedback (user_id, course_id, rating, comment, is_anonymous) VALUES (?, ?, ?, ?, ?)'
        );
        $st->execute([$userId, (int)$d['course_id'], (int)$d['rating'], trim($d['comment']), !empty($d['is_anonymous']) ? 1 : 0]);
        return (int)Database::get()->lastInsertId();
    }

    public static function update(int $id, array $d): void
    {
        $st = Database::get()->prepare(
            'UPDATE feedback SET course_id = ?, rating = ?, comment = ?, is_anonymous = ? WHERE id = ?'
        );
        $st->execute([(int)$d['course_id'], (int)$d['rating'], trim($d['comment']), !empty($d['is_anonymous']) ? 1 : 0, $id]);
    }

    public static function delete(int $id): void
    {
        $st = Database::get()->prepare('DELETE FROM feedback WHERE id = ?');
        $st->execute([$id]);
    }

    public static function canModify(array $feedback, array $user): bool
    {
        return $user['role'] === 'admin' || (int)$feedback['user_id'] === (int)$user['id'];
    }
}
