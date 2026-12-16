<?php
/* Envio de imagens de dentro do texto (botão de imagem do editor). Responde em JSON. */
require dirname(__DIR__) . '/inc/auth.php';
require dirname(__DIR__) . '/inc/upload.php';

header('Content-Type: application/json; charset=utf-8');
if (!current_user()) { http_response_code(401); echo json_encode(['error' => 'Sua sessão expirou. Entre de novo.']); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
check_csrf();

try {
    $img = save_image($_FILES['imagem'] ?? []);
    echo json_encode(['url' => $img['url']]);
} catch (RuntimeException $ex) {
    http_response_code(422);
    echo json_encode(['error' => $ex->getMessage()]);
}
