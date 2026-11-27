<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
require_login();
require_once __DIR__ . '/config/db.php';

$userId = (int)$_SESSION['user_id'];
$errors = [];
$editTask = null;

// Add or update a task on this same page.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string)($_POST['action'] ?? '');
    $taskText = trim((string)($_POST['task'] ?? ''));

    if ($action === 'save') {
        $taskId = filter_var($_POST['task_id'] ?? null, FILTER_VALIDATE_INT);
        if ($taskText === '' || mb_strlen($taskText) > 500) {
            $errors[] = 'Task is required and must be 500 characters or fewer.';
        } elseif ($taskId) {
            // Ownership condition prevents editing another user's task.
            $stmt = $pdo->prepare('UPDATE tasks SET task = :task WHERE id = :id AND user_id = :user_id');
            $stmt->execute(['task' => $taskText, 'id' => $taskId, 'user_id' => $userId]);
            header('Location: todolist.php?updated=1');
            exit;
        } else {
            $stmt = $pdo->prepare('INSERT INTO tasks (user_id, task) VALUES (:user_id, :task)');
            $stmt->execute(['user_id' => $userId, 'task' => $taskText]);
            header('Location: todolist.php?added=1');
            exit;
        }
    } elseif ($action === 'delete') {
        $taskId = filter_var($_POST['task_id'] ?? null, FILTER_VALIDATE_INT);
        if ($taskId) {
            $stmt = $pdo->prepare('DELETE FROM tasks WHERE id = :id AND user_id = :user_id');
            $stmt->execute(['id' => $taskId, 'user_id' => $userId]);
        }
        header('Location: todolist.php?deleted=1');
        exit;
    }
}

if (isset($_GET['edit'])) {
    $editId = filter_var($_GET['edit'], FILTER_VALIDATE_INT);
    if ($editId) {
        $stmt = $pdo->prepare('SELECT id, task FROM tasks WHERE id = :id AND user_id = :user_id');
        $stmt->execute(['id' => $editId, 'user_id' => $userId]);
        $editTask = $stmt->fetch() ?: null;
    }
}

$stmt = $pdo->prepare('SELECT id, task, created_at FROM tasks WHERE user_id = :user_id ORDER BY id DESC');
$stmt->execute(['user_id' => $userId]);
$tasks = $stmt->fetchAll();

$pageTitle = 'My Todo List';
require __DIR__ . '/includes/header.php';
?>
<div class="app-wrap">
    <header class="topbar">
        <a class="brand" href="todolist.php">Simple Todo</a>
        <div class="top-actions">
            <span>Hello, <?= e((string)$_SESSION['user_name']) ?></span>
            <form method="post" action="logout.php" class="inline-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <button class="button button-light" type="submit">Logout</button>
            </form>
        </div>
    </header>

    <main class="content">
        <section class="panel">
            <h1><?= $editTask ? 'Edit task' : 'Add a task' ?></h1>
            <?php if ($errors): ?><div class="alert error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
            <?php if (isset($_GET['added'])): ?><div class="alert success">Task added successfully.</div><?php endif; ?>
            <?php if (isset($_GET['updated'])): ?><div class="alert success">Task updated successfully.</div><?php endif; ?>
            <?php if (isset($_GET['deleted'])): ?><div class="alert success">Task deleted.</div><?php endif; ?>
            <form method="post" action="todolist.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="task_id" value="<?= $editTask ? (int)$editTask['id'] : '' ?>">
                <label for="task">Task description</label>
                <div class="task-entry">
                    <input id="task" name="task" maxlength="500" required placeholder="What do you need to do?" value="<?= $editTask ? e($editTask['task']) : '' ?>">
                    <button class="button" type="submit"><?= $editTask ? 'Update task' : 'Add task' ?></button>
                    <?php if ($editTask): ?><a class="button button-light" href="todolist.php">Cancel</a><?php endif; ?>
                </div>
            </form>
        </section>

        <section class="panel list-panel">
            <div class="list-heading"><h2>My tasks</h2><span class="count"><?= count($tasks) ?> total</span></div>
            <?php if (!$tasks): ?>
                <p class="empty">No tasks yet. Add your first task above.</p>
            <?php else: ?>
                <ul class="task-list">
                    <?php foreach ($tasks as $task): ?>
                        <li class="task-item">
                            <div class="task-copy">
                                <span><?= e($task['task']) ?></span>
                                <small><?= e(date('M j, Y g:i A', strtotime($task['created_at']))) ?></small>
                            </div>
                            <div class="task-actions">
                                <a class="button button-small button-light" href="todolist.php?edit=<?= (int)$task['id'] ?>">Edit</a>
                                <form method="post" action="todolist.php" class="inline-form" onsubmit="return confirm('Delete this task?');">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="task_id" value="<?= (int)$task['id'] ?>">
                                    <button class="button button-small button-danger" type="submit">Delete</button>
                                </form>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </main>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
