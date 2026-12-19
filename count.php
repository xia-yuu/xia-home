<?php
// XIA HOME lightweight aggregate counter.
// Stores ONLY daily aggregate counts per event. No IP, no cookie, no user agent, no referrer.
header('Cache-Control: no-store');
$e = isset($_GET['e']) ? $_GET['e'] : '';
$allowed = array(
  'page_home','page_tools','page_resources','page_tutorials','page_membership',
  'tool_prompt','tool_script','tool_board',
  'dl_r1','dl_r2','dl_r3',
  'preview_r1','preview_r2','preview_r3','preview_r4','preview_r5','preview_r6','preview_r7','preview_r8',
  'article_t1','article_t2','article_t3','article_t4'
);
if (!in_array($e, $allowed, true)) { http_response_code(204); exit; }
$file = __DIR__ . '/counts.json';
$fp = fopen($file, 'c+');
if ($fp) {
  if (flock($fp, LOCK_EX)) {
    $raw = stream_get_contents($fp);
    $data = json_decode($raw, true);
    if (!is_array($data)) $data = array();
    $day = date('Y-m-d');
    if (!isset($data[$day]) || !is_array($data[$day])) $data[$day] = array();
    $data[$day][$e] = (isset($data[$day][$e]) ? (int)$data[$day][$e] : 0) + 1;
    ftruncate($fp, 0); rewind($fp);
    fwrite($fp, json_encode($data));
    flock($fp, LOCK_UN);
  }
  fclose($fp);
}
http_response_code(204);
