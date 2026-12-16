<?php
/* =========================================================
   Pró Alvará — configurações do site e do blog
   Na Hostinger, este arquivo fica em public_html/config.php
   ========================================================= */

return [
    // Endereço do site, sem barra no final (usado em links de compartilhamento e no sitemap).
    // Se o site ficar numa subpasta, inclua a subpasta aqui também.
    'site_url'  => 'https://www.proalvara.com.br',

    // Se o site ficar numa subpasta (ex.: dominio.com/site), coloque '/site'. Na raiz, deixe ''.
    'base_path' => '',

    // Onde o banco de dados do blog é salvo (SQLite, um arquivo só).
    // A pasta /data é protegida por .htaccess. Se quiser mais segurança,
    // aponte para uma pasta fora do public_html, ex.: dirname(__DIR__) . '/blog-data/blog.sqlite'
    'db_path'   => __DIR__ . '/data/blog.sqlite',

    // Pasta das imagens enviadas pelo painel
    'upload_dir' => __DIR__ . '/uploads/blog',
    'upload_url' => '/uploads/blog',

    // Artigos por página na lista do blog
    'per_page'  => 9,

    // Fuso horário das datas
    'timezone'  => 'America/Sao_Paulo',

    // WhatsApp usado nos botões do blog
    'whatsapp'  => '5531988760149',
];
