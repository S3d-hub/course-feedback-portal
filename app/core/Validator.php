<?php
/** Server-side validation (mirrors the client-side rules in public/js/validation.js). */
class Validator
{
    public static function registration(array $in): array
    {
        $errors = [];
        $name = trim($in['name'] ?? '');
        $email = trim($in['email'] ?? '');
        $password = $in['password'] ?? '';
        $confirm = $in['confirm_password'] ?? '';

        if (mb_strlen($name) < 3 || mb_strlen($name) > 100) {
            $errors['name'] = 'Name must be 3–100 characters.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address.';
        }
        if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
            $errors['password'] = 'Password must be at least 8 characters and contain a letter and a number.';
        }
        if ($password !== $confirm) {
            $errors['confirm_password'] = 'Passwords do not match.';
        }
        return $errors;
    }

    public static function feedback(array $in): array
    {
        $errors = [];
        $rating = filter_var($in['rating'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
        if ($rating === false) {
            $errors['rating'] = 'Choose a rating from 1 to 5.';
        }
        if (filter_var($in['course_id'] ?? null, FILTER_VALIDATE_INT) === false) {
            $errors['course_id'] = 'Choose a course.';
        }
        $comment = trim($in['comment'] ?? '');
        if (mb_strlen($comment) < 10 || mb_strlen($comment) > 1000) {
            $errors['comment'] = 'Comment must be 10–1000 characters.';
        }
        return $errors;
    }

    public static function course(array $in): array
    {
        $errors = [];
        if (!preg_match('/^[A-Z]{2,5}\s?\d{3}$/', strtoupper(trim($in['code'] ?? '')))) {
            $errors['code'] = 'Code must look like SENG 362.';
        }
        $title = trim($in['title'] ?? '');
        if (mb_strlen($title) < 3 || mb_strlen($title) > 150) {
            $errors['title'] = 'Title must be 3–150 characters.';
        }
        $instructor = trim($in['instructor'] ?? '');
        if (mb_strlen($instructor) < 3 || mb_strlen($instructor) > 100) {
            $errors['instructor'] = 'Instructor must be 3–100 characters.';
        }
        return $errors;
    }
}
