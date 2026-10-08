<?php
// deploy.php - GitHub webhook → server deploy.sh
// Configure GitHub webhook: Payload URL = https://YOUR-DOMAIN/deploy.php?token=...
// Content type: application/json
// Events: Just the push event

$token = 'cloudcare321'; // keep in sync with the webhook URL token
$logFile = '/home/cloudcarehost/ci-cd/deploy.log';
$scripts = [
    'staging' => ['path' => '/home/cloudcarehost/ci-cd/deploy.sh', 'arg' => 'staging'],
    'main' => ['path' => '/home/cloudcarehost/ci-cd/deploy.sh', 'arg' => 'production'],
];

header('Content-Type: application/json');

if (!isset($_GET['token']) || !hash_equals($token, (string) $_GET['token'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Invalid token']);
    exit;
}

$payload = file_get_contents('php://input');
if ($payload === false || $payload === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Empty payload']);
    exit;
}

$data = json_decode($payload, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON payload', 'details' => json_last_error_msg()]);
    exit;
}

$branch = basename((string) ($data['ref'] ?? ''));
$pusher = $data['pusher']['name'] ?? 'unknown';
$commit = $data['head_commit']['id'] ?? '';
$commitMessage = $data['head_commit']['message'] ?? '';

@mkdir(dirname($logFile), 0755, true);
file_put_contents(
    $logFile,
    '[' . date('Y-m-d H:i:s') . "] Push by: $pusher | Branch: $branch | Commit: $commit | Message: $commitMessage\n",
    FILE_APPEND
);

if (!isset($scripts[$branch])) {
    file_put_contents(
        $logFile,
        '[' . date('Y-m-d H:i:s') . "] Skipping deploy for branch $branch\n",
        FILE_APPEND
    );
    echo json_encode(['status' => 'skipped', 'branch' => $branch]);
    exit;
}

$deployScript = $scripts[$branch]['path'];
$deployArg = $scripts[$branch]['arg'];

if (!is_file($deployScript)) {
    file_put_contents(
        $logFile,
        '[' . date('Y-m-d H:i:s') . "] Deploy script not found at $deployScript\n",
        FILE_APPEND
    );
    http_response_code(500);
    echo json_encode(['error' => 'Deploy script not found', 'path' => $deployScript]);
    exit;
}

$output = [];
$status = 0;
$cmd = '/bin/bash ' . escapeshellarg($deployScript) . ' ' . escapeshellarg($deployArg) . ' 2>&1';
exec($cmd, $output, $status);

file_put_contents(
    $logFile,
    '[' . date('Y-m-d H:i:s') . "] Ran: $cmd (exit $status)\n" . implode("\n", $output) . "\n",
    FILE_APPEND
);

if ($status !== 0) {
    http_response_code(500);
}

echo json_encode([
    'status' => $status === 0 ? 'success' : 'failed',
    'branch' => $branch,
    'script' => $deployScript,
    'arg' => $deployArg,
    'exit_code' => $status,
    'output' => $output,
]);
