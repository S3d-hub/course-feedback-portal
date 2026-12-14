<?php
/** Course list (everyone) and course management (admin only). */
class CourseController extends Controller
{
    public function index(): void
    {
        $user = $this->requireLogin();
        $this->render('courses/index', ['title' => 'Courses', 'courses' => Course::all(), 'user' => $user]);
    }

    public function create(): void
    {
        $this->requireAdmin();
        $errors = [];
        $old = ['code' => '', 'title' => '', 'instructor' => ''];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requirePost();
            $old = array_merge($old, $_POST);
            $errors = Validator::course($_POST);
            if (!$errors) {
                try {
                    Course::create($_POST);
                    flash('success', 'Course added.');
                    $this->redirect('course/index');
                } catch (PDOException $ex) {
                    $errors['code'] = 'A course with this code already exists.';
                }
            }
        }
        $this->render('courses/form', ['title' => 'Add course', 'errors' => $errors, 'old' => $old, 'action' => url('course/create')]);
    }

    public function edit(): void
    {
        $this->requireAdmin();
        $course = Course::find((int)($_GET['id'] ?? 0));
        if (!$course) {
            http_response_code(404);
            $this->render('errors/404');
            return;
        }
        $errors = [];
        $old = $course;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requirePost();
            $old = array_merge($course, $_POST);
            $errors = Validator::course($_POST);
            if (!$errors) {
                try {
                    Course::update((int)$course['id'], $_POST);
                    flash('success', 'Course updated.');
                    $this->redirect('course/index');
                } catch (PDOException $ex) {
                    $errors['code'] = 'A course with this code already exists.';
                }
            }
        }
        $this->render('courses/form', ['title' => 'Edit course', 'errors' => $errors, 'old' => $old, 'action' => url('course/edit', ['id' => $course['id']])]);
    }

    public function delete(): void
    {
        $this->requireAdmin();
        $this->requirePost();
        Course::delete((int)($_GET['id'] ?? 0));
        flash('success', 'Course deleted (with its feedback).');
        $this->redirect('course/index');
    }
}
