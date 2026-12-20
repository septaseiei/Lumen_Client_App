<?php
/** @var array<string, mixed> $result */
$item = isset($result['data']) && is_array($result['data']) ? $result['data'] : (is_array($result ?? null) ? $result : []);
$escape = static fn(string $key): string => htmlspecialchars((string) ($item[$key] ?? ''), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" />
</head>
<body>
    <div class="container mt-4">
        <h1>List Post</h1>
        <table class="table table-striped">
            <tbody>
                <tr>
                    <td>ID</td>
                    <td><?= $escape('id') ?></td>
                </tr>
                <tr>
                    <td>User ID</td>
                    <td><?= $escape('user_id') ?></td>
                </tr>
                <tr>
                    <td>Title</td>
                    <td><?= $escape('title') ?></td>
                </tr>
                <tr>
                    <td>Content</td>
                    <td><?= $escape('content') ?></td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td><?= $escape('status') ?></td>
                </tr>
                <tr>
                    <td>Created At</td>
                    <td><?= $escape('created_at') ?></td>
                </tr>
                <tr>
                    <td>Updated At</td>
                    <td><?= $escape('updated_at') ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>