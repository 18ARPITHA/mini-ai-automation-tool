<?php
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['text']) || empty(trim($data['text']))) {
    echo json_encode(["result" => "Text is required"]);
    exit;
}

$text = htmlspecialchars($data['text']);
$action = $data['action'];

switch ($action) {
    case "summarize":
        $result = "Summary: " . substr($text, 0, 100) . "...";
        break;

    case "reply":
        $result = "Generated Reply: Thank you for your message. We will get back to you soon.";
        break;

    case "bullets":
        $sentences = explode(".", $text);
        $result = "• " . implode("\n• ", $sentences);
        break;

    default:
        $result = "Invalid action selected.";
}

echo json_encode(["result" => $result]);
