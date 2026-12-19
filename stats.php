<?php
// XIA HOME stats reader. Requires the private key (only its SHA-256 hash lives here).
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$KEY_HASH = 'd1668cf8bc137e2a40baea8e0002b2c6e36edc7fd3baa12b7be5049f44d041b8';
$k = isset($_GET['k']) ? $_GET['k'] : '';
if (!hash_equals($KEY_HASH, hash('sha256', $k))) { http_response_code(403); echo '{"error":"forbidden"}'; exit; }
$file = __DIR__ . '/counts.json';
$data = array();
if (file_exists($file)) {
  $raw = file_get_contents($file);
  $d = json_decode($raw, true);
  if (is_array($d)) $data = $d;
}
echo json_encode(array('generated_at' => date('c'), 'days' => $data));
