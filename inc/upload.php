<?php
/* Recebe uma imagem do painel, confere se é imagem de verdade, reduz o tamanho e salva. */

declare(strict_types=1);

require_once __DIR__ . '/blog.php';

const UPLOAD_MAX_BYTES = 8 * 1024 * 1024; // 8 MB
const UPLOAD_MAX_WIDTH = 1600;

/**
 * @return array{path:string,url:string}  path relativo à raiz do site (ex.: uploads/blog/2026/12/abc.webp)
 * @throws RuntimeException com mensagem amigável
 */
function save_image(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $msg = [
            UPLOAD_ERR_INI_SIZE => 'A imagem é maior do que o servidor permite.',
            UPLOAD_ERR_FORM_SIZE => 'A imagem é grande demais.',
            UPLOAD_ERR_NO_FILE => 'Nenhuma imagem foi enviada.',
        ][$file['error'] ?? UPLOAD_ERR_NO_FILE] ?? 'Não foi possível enviar a imagem.';
        throw new RuntimeException($msg);
    }
    if ($file['size'] > UPLOAD_MAX_BYTES) throw new RuntimeException('A imagem passa de 8 MB. Reduza o tamanho e tente de novo.');

    $info = @getimagesize($file['tmp_name']);
    $types = [IMAGETYPE_JPEG => 'jpeg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp', IMAGETYPE_GIF => 'gif'];
    if (!$info || !isset($types[$info[2]])) throw new RuntimeException('Envie uma imagem JPG, PNG, WEBP ou GIF.');

    $sub = date('Y/m');
    $dir = rtrim((string) cfg('upload_dir'), '/') . '/' . $sub;
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) throw new RuntimeException('Não foi possível criar a pasta de imagens.');
    $name = bin2hex(random_bytes(8));

    // Com a biblioteca GD (padrão na Hostinger), a imagem é redesenhada: fica menor e sem dados escondidos.
    if (function_exists('imagecreatefromstring')) {
        $src = @imagecreatefromstring((string) file_get_contents($file['tmp_name']));
        if (!$src) throw new RuntimeException('Essa imagem parece estar corrompida.');
        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $exif = @exif_read_data($file['tmp_name']);
            $rot = [3 => 180, 6 => -90, 8 => 90][$exif['Orientation'] ?? 0] ?? 0;
            if ($rot) $src = imagerotate($src, $rot, 0);
        }
        $w = imagesx($src); $h = imagesy($src);
        if ($w > UPLOAD_MAX_WIDTH) {
            $nh = (int) round($h * UPLOAD_MAX_WIDTH / $w);
            $dst = imagecreatetruecolor(UPLOAD_MAX_WIDTH, $nh);
            imagealphablending($dst, false); imagesavealpha($dst, true);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, UPLOAD_MAX_WIDTH, $nh, $w, $h);
            imagedestroy($src);
            $src = $dst;
        }
        if (function_exists('imagewebp')) {
            imagepalettetotruecolor($src);
            imagesavealpha($src, true);
            $ext = 'webp';
            $ok = imagewebp($src, "$dir/$name.$ext", 82);
        } else {
            $ext = 'jpg';
            $ok = imagejpeg($src, "$dir/$name.$ext", 85);
        }
        imagedestroy($src);
        if (!$ok) throw new RuntimeException('Não foi possível salvar a imagem.');
    } else {
        $ext = $types[$info[2]] === 'jpeg' ? 'jpg' : $types[$info[2]];
        if (!move_uploaded_file($file['tmp_name'], "$dir/$name.$ext")) throw new RuntimeException('Não foi possível salvar a imagem.');
    }

    $rel = trim((string) cfg('upload_url'), '/') . "/$sub/$name.$ext";
    return ['path' => $rel, 'url' => url('/' . $rel)];
}

/** Apaga uma imagem enviada pelo painel (só dentro da pasta de uploads). */
function delete_image(string $rel): void
{
    $prefix = trim((string) cfg('upload_url'), '/') . '/';
    if ($rel === '' || strpos($rel, $prefix) !== 0 || strpos($rel, '..') !== false) return;
    $file = rtrim((string) cfg('upload_dir'), '/') . '/' . substr($rel, strlen($prefix));
    if (is_file($file)) @unlink($file);
}
