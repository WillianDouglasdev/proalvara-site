<?php
/* Cria artigos de EXEMPLO para ver o blog funcionando no computador.
   Uso: php tools/seed-demo.php   (não rode no servidor de produção)  */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require dirname(__DIR__) . '/inc/blog.php';

if ((int) db()->query('SELECT COUNT(*) FROM posts')->fetchColumn() > 0) exit("Já existem artigos. Nada foi feito.\n");

$demo = [
    [
        'title' => 'Licença Sanitária: o passo a passo para tirar a da sua clínica',
        'excerpt' => 'Entenda quais documentos são pedidos, quanto tempo leva e os erros que mais atrasam a aprovação da Licença Sanitária.',
        'cover' => 'assets/img/dona-documentos.webp', 'alt' => 'Consultora analisando documentos de uma clínica',
        'tags' => ['Licença Sanitária', 'Guia prático'], 'days' => 2, 'featured' => 1,
        'content' => '<h2>O que é a Licença Sanitária</h2><p>É o documento emitido pela Vigilância Sanitária que confirma que a sua clínica cumpre as normas de saúde para funcionar. Sem ela, o estabelecimento fica sujeito a multa e até interdição.</p><h2>Passo a passo</h2><ol><li><strong>Diagnóstico:</strong> levantamos o que a Vigilância vai exigir para o seu tipo de atividade.</li><li><strong>Documentação:</strong> reunimos responsável técnico, PGRSS, POPs e demais documentos.</li><li><strong>Protocolo:</strong> damos entrada no pedido e acompanhamos cada etapa.</li><li><strong>Vistoria:</strong> preparamos a equipe e a pasta sanitária para a visita.</li></ol><blockquote>Quanto mais organizada a documentação, mais rápida a aprovação.</blockquote><h2>Erros que mais atrasam</h2><ul><li>Documentos vencidos ou com dados diferentes entre si.</li><li>Falta do plano de resíduos (PGRSS).</li><li>Estrutura física diferente do projeto aprovado.</li></ul><p>Se a sua licença está para vencer, o ideal é começar a renovação com antecedência.</p>',
    ],
    [
        'title' => 'PGRSS sem mistério: como montar o plano de resíduos da clínica',
        'excerpt' => 'O Plano de Gerenciamento de Resíduos de Serviços de Saúde é exigido pela Vigilância. Veja o que ele precisa ter.',
        'cover' => 'assets/img/dona-laboratorio.webp', 'alt' => 'Sala de esterilização de uma clínica',
        'tags' => ['PGRSS', 'Guia prático'], 'days' => 6,
        'content' => '<p>O PGRSS descreve como a clínica separa, guarda, transporta e descarta cada tipo de resíduo, do papel comum aos perfurocortantes. As regras gerais estão na RDC 222/2018 da Anvisa.</p><h2>O que o plano precisa ter</h2><ul><li>Quais resíduos a clínica gera e em que quantidade.</li><li>Como cada grupo é separado e identificado.</li><li>Onde fica o armazenamento e quem faz a coleta.</li><li>Treinamento da equipe.</li></ul><h2>Dica</h2><p>O plano precisa refletir a rotina real. Um documento genérico, copiado de outra clínica, costuma ser apontado na fiscalização.</p>',
    ],
    [
        'title' => 'Fiscalização chegou: como deixar a pasta sanitária pronta',
        'excerpt' => 'Uma pasta sanitária organizada deixa a visita da Vigilância tranquila. Veja o que não pode faltar.',
        'cover' => 'assets/img/dona-autoclave.webp', 'alt' => 'Consultora verificando um equipamento de esterilização',
        'tags' => ['Fiscalização', 'Pasta Sanitária'], 'days' => 12,
        'content' => '<p>A pasta sanitária reúne, num só lugar, os documentos que a Vigilância pede durante a visita.</p><h2>O que não pode faltar</h2><ul><li>Licença Sanitária e Alvará de Funcionamento.</li><li>Certificado de Regularidade Técnica.</li><li>PGRSS e comprovantes de coleta de resíduos.</li><li>POPs de limpeza, esterilização e atendimento.</li><li>Registros de manutenção dos equipamentos.</li></ul><p>Mantenha tudo atualizado e combine com a equipe quem recebe o fiscal.</p>',
    ],
    [
        'title' => 'CNES: o que é e por que sua clínica precisa estar cadastrada',
        'excerpt' => 'O Cadastro Nacional de Estabelecimentos de Saúde é obrigatório. Entenda para que serve e quando atualizar.',
        'cover' => 'assets/img/dona-logo.webp', 'alt' => 'Consultora da Pró Alvará',
        'tags' => ['CNES'], 'days' => 20,
        'content' => '<p>O CNES é o cadastro oficial dos estabelecimentos de saúde do país. Ele é pedido por convênios, conselhos e pela própria Vigilância.</p><h2>Quando atualizar</h2><ul><li>Mudança de endereço ou de responsável técnico.</li><li>Entrada ou saída de profissionais.</li><li>Novos serviços ou equipamentos.</li></ul>',
    ],
];

foreach ($demo as $d) {
    $date = date('Y-m-d H:i:s', strtotime('-' . $d['days'] . ' days 09:00'));
    db()->prepare('INSERT INTO posts (title, slug, excerpt, content, cover, cover_alt, status, featured, published_at, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?)')
        ->execute([$d['title'], unique_slug('posts', slugify($d['title'])), $d['excerpt'], $d['content'], $d['cover'], $d['alt'], 'published', $d['featured'] ?? 0, $date, $date, $date]);
    sync_tags((int) db()->lastInsertId(), [], $d['tags']);
}
echo "Pronto: " . count($demo) . " artigos de exemplo criados.\n";
