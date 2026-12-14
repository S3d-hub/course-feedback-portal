<?php
/** CRUD for the main resource: feedback. */
class FeedbackController extends Controller
{
    public function index(): void
    {
        $user = $this->requireLogin();
        $courseId = filter_var($_GET['course_id'] ?? null, FILTER_VALIDATE_INT) ?: null;
        $this->render('feedback/index', [
            'title'    => $user['role'] === 'admin' ? 'All feedback' : 'My feedback',
            'items'    => Feedback::list($user, $courseId),
            'courses'  => Course::all(),
            'courseId' => $courseId,
            'user'     => $user,
        ]);
    }

    public function show(): void
    {
        $user = $this->requireLogin();
        $item = $this->loadOwned($user);
        $this->render('feedback/show', ['title' => 'Feedback details', 'item' => $item, 'user' => $user]);
    }

    public function create(): void
    {
        $user = $this->requireLogin();
        $errors = [];
        $old = ['course_id' => $_GET['course_id'] ?? '', 'rating' => '', 'comment' => '', 'is_anonymous' => 0];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requirePost();
            $old = array_merge($old, $_POST);
            $errors = $this->validate($_POST, $user);
            if (!$errors) {
                $id = Feedback::create($user['id'], $_POST);
                flash('success', 'Thank you! Your feedback was submitted.');
                $this->redirect('feedback/show', ['id' => $id]);
            }
        }
        $this->render('feedback/form', [
            'title' => 'Give feedback', 'errors' => $errors, 'old' => $old,
            'courses' => Course::all(), 'action' => url('feedback/create'),
        ]);
    }

    public function edit(): void
    {
        $user = $this->requireLogin();
        $item = $this->loadOwned($user);
        $errors = [];
        $old = $item;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requirePost();
            $old = array_merge($item, $_POST, ['is_anonymous' => $_POST['is_anonymous'] ?? 0]);
            $errors = $this->validate($_POST, ['id' => (int)$item['user_id']] + $user, (int)$item['id']);
            if (!$errors) {
                Feedback::update((int)$item['id'], $_POST);
                flash('success', 'Feedback updated.');
                $this->redirect('feedback/show', ['id' => $item['id']]);
            }
        }
        $this->render('feedback/form', [
            'title' => 'Edit feedback', 'errors' => $errors, 'old' => $old,
            'courses' => Course::all(), 'action' => url('feedback/edit', ['id' => $item['id']]),
        ]);
    }

    public function delete(): void
    {
        $user = $this->requireLogin();
        $this->requirePost();
        $item = $this->loadOwned($user);
        Feedback::delete((int)$item['id']);
        flash('success', 'Feedback deleted.');
        $this->redirect('feedback/index');
    }

    private function validate(array $in, array $owner, ?int $exceptId = null): array
    {
        $errors = Validator::feedback($in);
        if (!isset($errors['course_id'])) {
            if (!Course::find((int)$in['course_id'])) {
                $errors['course_id'] = 'That course does not exist.';
            } elseif (Feedback::existsFor((int)$owner['id'], (int)$in['course_id'], $exceptId)) {
                $errors['course_id'] = 'Feedback for this course already exists — edit it instead.';
            }
        }
        return $errors;
    }

    private function loadOwned(array $user): array
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        $item = $id ? Feedback::find($id) : null;
        if (!$item) {
            http_response_code(404);
            $this->render('errors/404');
            exit;
        }
        if (!Feedback::canModify($item, $user)) {
            http_response_code(403);
            $this->render('errors/403');
            exit;
        }
        return $item;
    }
}
