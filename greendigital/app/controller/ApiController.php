<?php

class ApiController
{
    public function dispatch(string $action): void
    {
        $post = $_SERVER['REQUEST_METHOD'] === 'POST';
        $reads = ['session', 'list', 'detail', 'options', 'dashboard', 'export', 'image'];

        if (!in_array($action, $reads, true) && !$post) {
            fail('Method not allowed', 405);
        }

        if ($post) {
            csrf();
        }

        if ($action === 'session') {
            $u = currentUser();
            if ($u) {
                unset($u['password'], $u['recovery_hash']);
            }
            jsonOut(['user' => $u, 'csrf' => token()]);
        }

        if (in_array($action, ['login', 'register', 'recover', 'reset'], true)) {
            $this->$action();
            return;
        }

        if ($action === 'image' && ($_GET['kind'] ?? '') === 'contents' && !currentUser()) {
            $now = date('Y-m-d H:i:s');
            $row = Store::one(
                'SELECT * FROM contents WHERE id=? AND active=1 AND (publish_at IS NULL OR publish_at<=?) AND (expire_at IS NULL OR expire_at>?)',
                [(int) ($_GET['id'] ?? 0), $now, $now]
            );
            $this->outputImage($row);
            return;
        }

        $u = loginRequired();

        switch ($action) {
            case 'logout':
                $_SESSION = [];
                session_regenerate_id(true);
                jsonOut(['success' => true]);

            case 'profile':
                require __DIR__ . '/auth/profile.php';
                break;

            case 'password':
                require __DIR__ . '/auth/password.php';
                break;

            case 'recovery':
                require __DIR__ . '/auth/recovery.php';
                break;

            case 'options':
                jsonOut([
                    'types' => Store::all('SELECT * FROM types ORDER BY name'),
                    'organizations' => Store::all('SELECT * FROM organizations ORDER BY name'),
                ]);
                break;

            case 'list':
            case 'export':
                $rows = $this->listing($u);
                if ($action === 'export') {
                    $this->csv($rows);
                }
                jsonOut(['data' => $rows]);
                break;

            case 'detail':
                $row = $this->detail($u);
                jsonOut($row);
                break;

            case 'save':
                $this->save($u);
                break;

            case 'delete':
                $this->delete($u);
                break;

            case 'review':
                require __DIR__ . '/crud/review.php';
                break;

            case 'reply':
                require __DIR__ . '/crud/reply.php';
                break;

            case 'goal':
                require __DIR__ . '/crud/goal.php';
                break;

            case 'dashboard':
                $this->dashboard($u);
                break;

            case 'image':
                $kind = $_GET['kind'] ?? '';
                if (!in_array($kind, ['records', 'contents'], true)) {
                    fail('ไม่พบ', 404);
                }
                $this->outputImage($this->detail($u));
                break;

            default:
                fail('ไม่พบเส้นทาง', 404);
        }
    }

    public function ok(): void
    {
        jsonOut(['success' => true, 'message' => 'บันทึกเรียบร้อย']);
    }

    public function login(): void
    {
        require __DIR__ . '/auth/login.php';
    }

    public function register(): void
    {
        require __DIR__ . '/auth/register.php';
    }

    public function recover(): void
    {
        require __DIR__ . '/auth/recover.php';
    }

    public function reset(): void
    {
        require __DIR__ . '/auth/reset.php';
    }

    public function kind(): string
    {
        return require __DIR__ . '/crud/kind.php';
    }

    public function listing(array $u): array
    {
        return require __DIR__ . '/crud/list.php';
    }

    public function record(int $id, array $u): array
    {
        return require __DIR__ . '/crud/record.php';
    }

    public function detail(array $u): array
    {
        return require __DIR__ . '/crud/detail.php';
    }

    private function outputImage(?array $row): void
    {
        $name = $row['image'] ?? '';
        if (!preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $name)) {
            fail('ไม่พบภาพ', 404);
        }
        $path = dirname(__DIR__, 2) . '/storage/' . $name;
        if (!is_file($path)) {
            fail('ไม่พบภาพ', 404);
        }
        header('Content-Type: ' . (new finfo(FILEINFO_MIME_TYPE))->file($path));
        readfile($path);
        exit;
    }

    public function upload(?string $old): ?string
    {
        return require __DIR__ . '/crud/upload.php';
    }

    public function save(array $u): void
    {
        require __DIR__ . '/crud/save.php';
    }

    public function datetime(string $key): ?string
    {
        return require __DIR__ . '/crud/datetime.php';
    }

    public function delete(array $u): void
    {
        require __DIR__ . '/crud/delete.php';
    }

    public function csv(array $rows): void
    {
        require __DIR__ . '/reports/export.php';
    }

    public function dashboard(array $u): void
    {
        require __DIR__ . '/reports/dashboard.php';
    }
}
