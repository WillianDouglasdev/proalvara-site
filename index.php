<?php
/* Pró Alvará — página inicial (a seção do blog vem do painel) */
require __DIR__ . '/inc/blog.php';
$onHome = true;
try { $home = home_posts(2); } catch (Throwable $err) { $home = ['featured' => null, 'recent' => []]; }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pró Alvará | Consultoria Sanitária para Clínicas e Consultórios</title>
  <meta name="description" content="Regularização sanitária descomplicada para clínicas e consultórios: Alvará de Funcionamento, Licença Sanitária, CNES, PGRSS, POPs e suporte em fiscalizações. Fale com a Pró Alvará.">
  <meta name="keywords" content="consultoria sanitária, licença sanitária, alvará sanitário, alvará de funcionamento, regularização de clínica, vigilância sanitária, CNES, PGRSS, POP, pasta sanitária, Belo Horizonte">
  <meta name="theme-color" content="#18213c">
  <link rel="canonical" href="https://www.proalvara.com.br/">
  <link rel="icon" type="image/png" href="assets/img/favicon.png">

  <!-- Open Graph / redes sociais -->
  <meta property="og:type" content="website">
  <meta property="og:locale" content="pt_BR">
  <meta property="og:site_name" content="Pró Alvará">
  <meta property="og:title" content="Pró Alvará | Sua clínica regularizada, sem dor de cabeça">
  <meta property="og:description" content="Enquanto você cuida dos seus pacientes, nós cuidamos da documentação. Consultoria sanitária especializada para clínicas e consultórios.">
  <meta property="og:image" content="assets/img/og-image.jpg">
  <meta name="twitter:card" content="summary_large_image">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="preload" as="image" href="assets/img/dona-hero.webp">
  <link rel="stylesheet" href="assets/css/style.css">

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "ProfessionalService",
    "name": "Pró Alvará Consultoria Sanitária",
    "description": "Consultoria sanitária e regularização de clínicas, consultórios e estabelecimentos de saúde: alvará, licença sanitária, CNES, PGRSS, POPs, auditoria e treinamento de equipe.",
    "image": "assets/img/og-image.jpg",
    "logo": "assets/img/favicon.png",
    "telephone": "+55 31 98876-0149",
    "areaServed": "Belo Horizonte e região",
    "address": { "@type": "PostalAddress", "addressRegion": "MG", "addressCountry": "BR" },
    "sameAs": ["https://www.instagram.com/proalvaraconsultoriasanitaria/"],
    "hasOfferCatalog": {
      "@type": "OfferCatalog",
      "name": "Serviços de regularização sanitária",
      "itemListElement": [
        { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Alvará de Localização e Funcionamento" } },
        { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Licença Sanitária" } },
        { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "CNES – Cadastro Nacional de Estabelecimentos de Saúde" } },
        { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "PGRSS – Plano de Gerenciamento de Resíduos de Serviços de Saúde" } },
        { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Certificado de Regularidade Técnica" } },
        { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Projeto para aprovação da Vigilância Sanitária" } }
      ]
    }
  }
  </script>
  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Quem precisa de Licença Sanitária?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Clínicas, consultórios e estabelecimentos de saúde e estética, como medicina, odontologia, dermatologia, estética, pediatria e outros, precisam da Licença Sanitária para funcionar de forma regular perante a Vigilância Sanitária."
      }
    },
    {
      "@type": "Question",
      "name": "Quanto tempo leva para regularizar minha clínica?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Depende do tipo de estabelecimento e da situação atual da documentação. Depois do diagnóstico, passamos um prazo realista e acompanhamos cada etapa até a aprovação."
      }
    },
    {
      "@type": "Question",
      "name": "Preciso contratar um pacote completo?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Não. Além da regularização completa e da consultoria contínua, oferecemos serviços avulsos sob demanda, como uma renovação ou um documento específico."
      }
    },
    {
      "@type": "Question",
      "name": "O que é o PGRSS?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "É o Plano de Gerenciamento de Resíduos de Serviços de Saúde. Ele define como a sua clínica separa, armazena e descarta os resíduos com segurança, e é exigido pela Vigilância Sanitária."
      }
    },
    {
      "@type": "Question",
      "name": "Vocês ajudam durante a fiscalização?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Sim. Organizamos a pasta sanitária, preparamos a equipe e damos suporte técnico durante as fiscalizações para que tudo corra com tranquilidade."
      }
    },
    {
      "@type": "Question",
      "name": "Minha clínica já funciona, mas sem tudo em dia. E agora?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Fazemos um mapeamento documental, mostramos exatamente o que falta e cuidamos da regularização por etapas, sem parar os seus atendimentos."
      }
    }
  ]
}
  </script>
</head>
<body>

<?php require __DIR__ . '/inc/sprite.php'; ?>

<a class="skip" href="#conteudo">Pular para o conteúdo</a>

<?php require __DIR__ . '/inc/header.php'; ?>

<main id="conteudo">

<!-- ===================== HERO ===================== -->
<section class="hero" id="inicio">
  <div class="hero__bg" aria-hidden="true">
    <span class="glow glow--1"></span><span class="glow glow--2"></span>
    <img class="hero__mono" src="assets/img/monograma.png" alt="">
  </div>

  <div class="container hero__grid">
    <div class="hero__text">
      <span class="tag tag--dark reveal">Consultoria sanitária para a área da saúde</span>
      <h1 class="hero__title reveal" data-delay="1">
        Sua clínica regularizada,<br>
        <em>sem dor de cabeça.</em>
      </h1>
      <p class="hero__lead reveal" data-delay="2">
        Enquanto você cuida dos seus pacientes, nós cuidamos da documentação.
        Alvará, Licença Sanitária, CNES, PGRSS e tudo o que a Vigilância Sanitária exige, do diagnóstico à aprovação.
      </p>
      <div class="hero__actions reveal" data-delay="3">
        <a class="btn btn--copper" href="https://api.whatsapp.com/send?phone=5531988760149&amp;text=Ol%C3%A1!%20Quero%20regularizar%20minha%20cl%C3%ADnica." target="_blank" rel="noopener">
          Quero regularizar minha clínica <svg><use href="#i-arrow"/></svg>
        </a>
        <a class="btn btn--ghost" href="#servicos">Ver serviços</a>
      </div>

      <div class="hero__trust reveal" data-delay="4">
        <div class="avatars" aria-hidden="true">
          <span><img src="assets/img/clientes/cutanea.webp" alt=""></span>
          <span><img src="assets/img/clientes/level.webp" alt=""></span>
          <span><img src="assets/img/clientes/luisabahia.webp" alt=""></span>
          <span class="avatars__plus"><svg><use href="#i-plus"/></svg></span>
        </div>
        <p><strong><span class="count" data-to="20">0</span>+ clínicas</strong> e consultórios já confiam no nosso trabalho</p>
      </div>
    </div>

    <div class="hero__visual reveal" data-delay="2">
      <div class="arch">
        <img src="assets/img/dona-hero.webp" alt="Consultora da Pró Alvará sorrindo em seu escritório" width="900" height="1303" fetchpriority="high">
      </div>
      <div class="float-card float-card--a">
        <span class="float-card__icon"><svg><use href="#i-shield"/></svg></span>
        <div><small>Licença Sanitária</small><strong>Em dia <svg class="ok"><use href="#i-check"/></svg></strong></div>
      </div>
      <div class="float-card float-card--b">
        <span class="float-card__icon float-card__icon--copper"><svg><use href="#i-folder"/></svg></span>
        <div><small>Pasta sanitária</small><strong>100% organizada</strong></div>
      </div>
      <div class="badge-ring" aria-hidden="true">
        <svg viewBox="0 0 120 120">
          <defs><path id="circ" d="M60,60 m-46,0 a46,46 0 1,1 92,0 a46,46 0 1,1 -92,0"/></defs>
          <text><textPath href="#circ" textLength="286" lengthAdjust="spacing">REGULARIZE COM QUEM ENTENDE • PRÓ ALVARÁ • </textPath></text>
        </svg>
        <img src="assets/img/monograma.png" alt="">
      </div>
    </div>
  </div>

  <!-- Faixa de destaques (inspirada nos cards da referência) -->
  <div class="container">
    <div class="highlights reveal">
      <a class="highlights__photo" href="#como-funciona">
        <img src="assets/img/dona-documentos.webp" alt="Consultora analisando documentos de uma clínica" loading="lazy">
        <span>Como funciona?<small>Saiba mais <svg><use href="#i-arrow"/></svg></small></span>
      </a>
      <div class="highlights__cards">
        <article>
          <span class="ico"><svg><use href="#i-doc"/></svg></span>
          <h3>Regularização completa</h3>
          <p>Alvará, Licença Sanitária, CNES e todos os documentos que a sua clínica precisa.</p>
        </article>
        <article>
          <span class="ico"><svg><use href="#i-search"/></svg></span>
          <h3>Consultoria especializada</h3>
          <p>Auditoria, POPs, treinamento de equipe e rotina sempre em conformidade.</p>
        </article>
        <article>
          <span class="ico"><svg><use href="#i-clock"/></svg></span>
          <h3>Serviços avulsos</h3>
          <p>Precisa só de uma renovação ou de um documento específico? Nós resolvemos.</p>
        </article>
      </div>
    </div>
  </div>
</section>

<!-- ===================== CLIENTES ===================== -->
<section class="clients" aria-label="Alguns dos nossos clientes">
  <p class="clients__label">Alguns dos nossos clientes</p>
  <div class="marquee">
    <div class="marquee__track">
      <img src="assets/img/clientes/marcelonascimento.webp" alt="Marcelo Nascimento Cirurgia Plástica" loading="lazy">
      <img src="assets/img/clientes/ismd.webp" alt="Faculdade ISMD" loading="lazy">
      <img src="assets/img/clientes/level.webp" alt="Level Institute" loading="lazy">
      <img src="assets/img/clientes/tiagocesar.webp" alt="Tiago César Oftalmologista" loading="lazy">
      <img src="assets/img/clientes/piancastelli.webp" alt="André Piancastelli Dermatologia" loading="lazy">
      <img src="assets/img/clientes/lucasmiranda.webp" alt="Lucas Miranda Clínica" loading="lazy">
      <img src="assets/img/clientes/lavivace.webp" alt="La Vivace" loading="lazy">
      <img src="assets/img/clientes/horizonte.webp" alt="Clínica Horizonte Salles" loading="lazy">
      <img src="assets/img/clientes/cegonha.webp" alt="Cegonha Medicina Reprodutiva" loading="lazy">
      <img src="assets/img/clientes/medvarizes.webp" alt="Med Varizes" loading="lazy">
      <img src="assets/img/clientes/mimmo.webp" alt="Mimmo Especialidades Pediátricas" loading="lazy">
      <img src="assets/img/clientes/januzzi.webp" alt="Eduardo Januzzi" loading="lazy">
      <img src="assets/img/clientes/belligoli.webp" alt="Dr. Gustavo Belligoli Odontologia" loading="lazy">
      <img src="assets/img/clientes/benedita.webp" alt="Benedita Saúde" loading="lazy">
      <img src="assets/img/clientes/lifemax.webp" alt="Lifemax" loading="lazy">
      <img src="assets/img/clientes/ryana.webp" alt="Ryana Caetano Clinic" loading="lazy">
      <img src="assets/img/clientes/marcoscapanema.webp" alt="Marcos Capanema" loading="lazy">
      <img src="assets/img/clientes/cutanea.webp" alt="Cutânea Clínica Dermatológica" loading="lazy">
      <img src="assets/img/clientes/luisabahia.webp" alt="Luisa Bahia Dermatologista" loading="lazy">
    </div>
  </div>
</section>

<!-- ===================== DOR / PERGUNTA ===================== -->
<section class="pain section">
  <div class="container">
    <div class="pain__head reveal">
      <span class="tag">Dr(a), seja sincero(a)</span>
      <h2 class="h2">Sua clínica está <em>regularizada?</em></h2>
      <p class="muted">Se alguma dessas situações parece familiar, a gente pode ajudar.</p>
    </div>
    <div class="pain__grid">
      <article class="pain__card reveal" data-delay="1">
        <span class="pain__num">01</span>
        <h3>O alvará está vencendo e você não sabe por onde começar.</h3>
      </article>
      <article class="pain__card reveal" data-delay="2">
        <span class="pain__num">02</span>
        <h3>A fiscalização pode chegar a qualquer dia e a pasta sanitária não está pronta.</h3>
      </article>
      <article class="pain__card reveal" data-delay="3">
        <span class="pain__num">03</span>
        <h3>As exigências técnicas estão roubando o tempo que deveria ser dos pacientes.</h3>
      </article>
    </div>
  </div>
</section>

<!-- ===================== SOBRE ===================== -->
<section class="about section" id="sobre">
  <div class="container about__grid">
    <div class="about__media reveal">
      <img class="about__main" src="assets/img/dona-laboratorio.webp" alt="Consultora da Pró Alvará em uma sala de esterilização de clínica" loading="lazy">
      <img class="about__small" src="assets/img/dona-autoclave.webp" alt="Consultora verificando equipamento de esterilização" loading="lazy">
      <div class="about__stamp">
        <strong>Regularize</strong>
        <span>com quem entende</span>
      </div>
    </div>
    <div class="about__text">
      <span class="tag reveal">Sobre a Pró Alvará</span>
      <h2 class="h2 reveal" data-delay="1">Regularização sanitária <em>descomplicada</em> para você.</h2>
      <p class="reveal" data-delay="2">
        A Pró Alvará assume as etapas técnicas e documentais da regularização para que você mantenha o foco no que importa: o atendimento dos seus pacientes.
        A gente entra na rotina da sua clínica, entende a sua realidade e entrega soluções sob medida, sem burocracia e sem linguagem difícil.
      </p>
      <ul class="checklist reveal" data-delay="3">
        <li><svg><use href="#i-check"/></svg> Levantamento de exigências</li>
        <li><svg><use href="#i-check"/></svg> Elaboração documental</li>
        <li><svg><use href="#i-check"/></svg> Protocolos e acompanhamento</li>
        <li><svg><use href="#i-check"/></svg> Orientações técnicas</li>
        <li><svg><use href="#i-check"/></svg> Suporte durante fiscalizações</li>
      </ul>
      <div class="mission reveal" data-delay="4">
        <svg><use href="#i-heart"/></svg>
        <p>Nossa missão é simples: deixar sua clínica em conformidade e pronta para crescer, com tranquilidade.</p>
        <a class="btn btn--copper btn--sm" href="https://api.whatsapp.com/send?phone=5531988760149&amp;text=Ol%C3%A1!%20Quero%20conhecer%20o%20trabalho%20da%20Pr%C3%B3%20Alvar%C3%A1." target="_blank" rel="noopener">Conversar <svg><use href="#i-arrow"/></svg></a>
      </div>
    </div>
  </div>

  <div class="container stats">
    <div class="stat reveal" data-delay="1"><strong><span class="count" data-to="20">0</span><i>+</i></strong><p>clínicas e consultórios atendidos</p></div>
    <div class="stat reveal" data-delay="2"><strong><span class="count" data-to="6">0</span></strong><p>documentos essenciais de regularização</p></div>
    <div class="stat reveal" data-delay="3"><strong><span class="count" data-to="100">0</span><i>%</i></strong><p>de foco em clínicas de saúde e estética</p></div>
    <div class="stat reveal" data-delay="4"><strong><span class="count" data-to="6">0</span></strong><p>frentes de consultoria para manter tudo em dia</p></div>
  </div>
</section>

<!-- ===================== SERVIÇOS DE REGULARIZAÇÃO ===================== -->
<section class="services section" id="servicos">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="tag reveal">Serviços de regularização</span>
        <h2 class="h2 reveal" data-delay="1">Tudo o que sua clínica precisa para funcionar <em>dentro da lei.</em></h2>
      </div>
      <p class="muted reveal" data-delay="2">Cuidamos de cada documento, protocolo e prazo junto aos órgãos responsáveis. Você só acompanha o andamento.</p>
    </div>

    <div class="services__grid">
      <article class="service reveal" data-delay="1">
        <span class="service__icon"><svg><use href="#i-building"/></svg></span>
        <h3>Alvará de Localização e Funcionamento</h3>
        <p>A autorização da prefeitura para o seu estabelecimento abrir as portas com segurança.</p>
      </article>
      <article class="service reveal" data-delay="2">
        <span class="service__icon"><svg><use href="#i-shield"/></svg></span>
        <h3>Licença Sanitária</h3>
        <p>O documento da Vigilância Sanitária que comprova que sua clínica segue as normas.</p>
      </article>
      <article class="service reveal" data-delay="3">
        <span class="service__icon"><svg><use href="#i-id"/></svg></span>
        <h3>CNES</h3>
        <p>Cadastro Nacional de Estabelecimentos de Saúde, feito e atualizado do jeito certo.</p>
      </article>
      <article class="service reveal" data-delay="1">
        <span class="service__icon"><svg><use href="#i-recycle"/></svg></span>
        <h3>PGRSS</h3>
        <p>Plano de Gerenciamento de Resíduos de Serviços de Saúde, sob medida para a sua rotina.</p>
      </article>
      <article class="service reveal" data-delay="2">
        <span class="service__icon"><svg><use href="#i-award"/></svg></span>
        <h3>Certificado de Regularidade Técnica</h3>
        <p>Comprovação da responsabilidade técnica junto ao conselho da sua área.</p>
      </article>
      <article class="service reveal" data-delay="3">
        <span class="service__icon"><svg><use href="#i-blueprint"/></svg></span>
        <h3>Projeto para aprovação da Vigilância</h3>
        <p>Projeto do espaço adequado às exigências sanitárias, pronto para ser aprovado.</p>
      </article>
    </div>
  </div>
</section>

<!-- ===================== CONSULTORIA ===================== -->
<section class="consult section" id="consultoria">
  <div class="consult__bg" aria-hidden="true"></div>
  <div class="container consult__grid">
    <div class="consult__intro">
      <span class="tag tag--dark reveal">Consultoria sanitária</span>
      <h2 class="h2 h2--light reveal" data-delay="1">Consultoria sanitária <em>especializada</em></h2>
      <p class="reveal" data-delay="2">Atuação completa para manter sua clínica <strong>em conformidade</strong> e pronta para crescer. Não é só tirar a licença: é manter tudo em ordem todos os dias.</p>
      <figure class="consult__photo reveal" data-delay="3">
        <img src="assets/img/dona-logo.webp" alt="Consultora da Pró Alvará com a marca da empresa" loading="lazy">
      </figure>
    </div>

    <div class="consult__cards">
      <article class="ccard reveal" data-delay="1">
        <span class="ccard__icon"><svg><use href="#i-search"/></svg></span>
        <div><h3>Auditoria sanitária</h3><p>Análise completa da situação atual da sua clínica.</p></div>
      </article>
      <article class="ccard reveal" data-delay="2">
        <span class="ccard__icon"><svg><use href="#i-eye"/></svg></span>
        <div><h3>Imersão na rotina</h3><p>Entendimento profundo dos processos e da realidade do estabelecimento.</p></div>
      </article>
      <article class="ccard reveal" data-delay="1">
        <span class="ccard__icon"><svg><use href="#i-list"/></svg></span>
        <div><h3>Elaboração de POPs</h3><p>Procedimentos Operacionais Padrão personalizados para a sua realidade.</p></div>
      </article>
      <article class="ccard reveal" data-delay="2">
        <span class="ccard__icon"><svg><use href="#i-chat"/></svg></span>
        <div><h3>Orientações técnicas</h3><p>Suporte especializado para decisões seguras e conforme as normas.</p></div>
      </article>
      <article class="ccard reveal" data-delay="1">
        <span class="ccard__icon"><svg><use href="#i-team"/></svg></span>
        <div><h3>Treinamento de equipe</h3><p>Capacitação prática para uma rotina segura e eficiente.</p></div>
      </article>
      <article class="ccard reveal" data-delay="2">
        <span class="ccard__icon"><svg><use href="#i-folder"/></svg></span>
        <div><h3>Organização da Pasta Sanitária</h3><p>Documentação completa, organizada e sempre atualizada.</p></div>
      </article>
    </div>
  </div>
</section>

<!-- ===================== SOB MEDIDA ===================== -->
<section class="custom section">
  <div class="container custom__grid">
    <div class="reveal">
      <span class="tag">Sob medida</span>
      <h2 class="h2">Soluções sob medida para a <em>realidade da sua clínica.</em></h2>
    </div>
    <div class="custom__items">
      <article class="custom__item reveal" data-delay="1">
        <h3><svg><use href="#i-clock"/></svg> Serviços avulsos sob demanda</h3>
        <p>Precisa apenas de uma renovação ou de um documento específico? Nós resolvemos, sem pacote fechado.</p>
      </article>
      <article class="custom__item reveal" data-delay="2">
        <h3><svg><use href="#i-search"/></svg> Mapeamento documental</h3>
        <p>Analisamos a situação atual da sua clínica e apontamos exatamente o que falta para a regularidade total.</p>
      </article>
    </div>
  </div>
</section>

<!-- ===================== COMO FUNCIONA ===================== -->
<section class="steps section" id="como-funciona">
  <div class="container">
    <div class="section-head section-head--center">
      <div>
        <span class="tag reveal">Como funciona</span>
        <h2 class="h2 reveal" data-delay="1">Do primeiro contato à <em>clínica regularizada</em></h2>
      </div>
    </div>
    <ol class="steps__list">
      <li class="step reveal" data-delay="1">
        <span class="step__n">1</span>
        <h3>Conversa inicial</h3>
        <p>Você conta como está a sua clínica pelo WhatsApp. Rápido e sem compromisso.</p>
      </li>
      <li class="step reveal" data-delay="2">
        <span class="step__n">2</span>
        <h3>Diagnóstico</h3>
        <p>Fazemos o levantamento das exigências e mostramos exatamente o que falta.</p>
      </li>
      <li class="step reveal" data-delay="3">
        <span class="step__n">3</span>
        <h3>Documentação e protocolos</h3>
        <p>Elaboramos os documentos, damos entrada nos órgãos e acompanhamos cada etapa.</p>
      </li>
      <li class="step reveal" data-delay="4">
        <span class="step__n">4</span>
        <h3>Clínica em dia</h3>
        <p>Você recebe tudo organizado e conta com nosso suporte, inclusive nas fiscalizações.</p>
      </li>
    </ol>
  </div>
</section>

<!-- ===================== BENEFÍCIOS ===================== -->
<section class="benefits section">
  <div class="container benefits__grid">
    <div class="benefits__text">
      <span class="tag tag--dark reveal">Benefícios</span>
      <h2 class="h2 h2--light reveal" data-delay="1">O que você ganha com <em>esse serviço</em></h2>
      <a class="btn btn--copper reveal" data-delay="2" href="https://api.whatsapp.com/send?phone=5531988760149&amp;text=Ol%C3%A1!%20Quero%20regularizar%20minha%20cl%C3%ADnica." target="_blank" rel="noopener">Regularize agora <svg><use href="#i-arrow"/></svg></a>
    </div>
    <ul class="benefits__list">
      <li class="reveal" data-delay="1"><svg><use href="#i-clock"/></svg> Economia de tempo</li>
      <li class="reveal" data-delay="2"><svg><use href="#i-lock"/></svg> Segurança documental</li>
      <li class="reveal" data-delay="3"><svg><use href="#i-down"/></svg> Redução de riscos sanitários</li>
      <li class="reveal" data-delay="1"><svg><use href="#i-chat"/></svg> Suporte técnico especializado</li>
      <li class="reveal" data-delay="2"><svg><use href="#i-folder"/></svg> Organização para fiscalizações</li>
      <li class="reveal" data-delay="3"><svg><use href="#i-heart"/></svg> Mais tranquilidade para atender</li>
    </ul>
  </div>
</section>

<?php require __DIR__ . '/inc/blog-home.php'; ?>

<!-- ===================== DEPOIMENTOS ===================== -->
<!-- ATENÇÃO: depoimentos e nomes abaixo são PROVISÓRIOS (fictícios). Trocar por depoimentos reais antes de publicar. -->
<section class="testimonials section" id="depoimentos">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="tag reveal">Depoimentos</span>
        <h2 class="h2 reveal" data-delay="1">Quem regularizou, <em>recomenda.</em></h2>
      </div>
      <div class="slider-nav reveal" data-delay="2">
        <button class="slider-btn" data-dir="-1" aria-label="Depoimento anterior"><svg style="transform:scaleX(-1)"><use href="#i-arrow"/></svg></button>
        <button class="slider-btn" data-dir="1" aria-label="Próximo depoimento"><svg><use href="#i-arrow"/></svg></button>
      </div>
    </div>

    <div class="slider reveal" data-delay="2" tabindex="0" aria-label="Depoimentos de clientes">
      <figure class="quote">
        <div class="stars" aria-label="5 de 5 estrelas"><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg></div>
        <blockquote>“Eu adiava a renovação da licença havia meses. A Pró Alvará resolveu tudo e eu não precisei parar um dia de atendimento.”</blockquote>
        <figcaption><span class="ini">CR</span><div><strong>Dra. Camila Rezende</strong><small>Dermatologista</small></div></figcaption>
      </figure>
      <figure class="quote">
        <div class="stars" aria-label="5 de 5 estrelas"><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg></div>
        <blockquote>“Quando a fiscalização chegou, a pasta sanitária estava completa. Foi a visita mais tranquila que já tivemos.”</blockquote>
        <figcaption><span class="ini">RM</span><div><strong>Dr. Rafael Moura</strong><small>Cirurgião-dentista</small></div></figcaption>
      </figure>
      <figure class="quote">
        <div class="stars" aria-label="5 de 5 estrelas"><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg></div>
        <blockquote>“Os POPs ficaram claros e a equipe entendeu de verdade. Hoje a rotina da clínica é muito mais organizada.”</blockquote>
        <figcaption><span class="ini">JP</span><div><strong>Juliana Prates</strong><small>Gestora de clínica de estética</small></div></figcaption>
      </figure>
      <figure class="quote">
        <div class="stars" aria-label="5 de 5 estrelas"><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg></div>
        <blockquote>“Abrimos a clínica nova dentro do prazo. Alvará, licença e CNES, tudo acompanhado de perto e explicado sem complicação.”</blockquote>
        <figcaption><span class="ini">HL</span><div><strong>Dr. Henrique Lacerda</strong><small>Oftalmologista</small></div></figcaption>
      </figure>
      <figure class="quote">
        <div class="stars" aria-label="5 de 5 estrelas"><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg><svg><use href="#i-star"/></svg></div>
        <blockquote>“Atendimento próximo, rápido e muito profissional. Hoje eu sei exatamente o que a clínica precisa e quando.”</blockquote>
        <figcaption><span class="ini">PV</span><div><strong>Dra. Patrícia Viana</strong><small>Pediatra</small></div></figcaption>
      </figure>
    </div>
    <p class="note">Depoimentos ilustrativos, provisórios até recebermos os depoimentos reais dos clientes.</p>
  </div>
</section>

<!-- ===================== FAQ ===================== -->
<section class="faq section" id="faq">
  <div class="container faq__grid">
    <div class="faq__head">
      <span class="tag reveal">Dúvidas frequentes</span>
      <h2 class="h2 reveal" data-delay="1">Perguntas que <em>sempre</em> recebemos</h2>
      <p class="muted reveal" data-delay="2">Não achou sua dúvida? Chama a gente no WhatsApp que respondemos rapidinho.</p>
    </div>
    <div class="faq__list">
      <details class="reveal" data-delay="1">
        <summary>Quem precisa de Licença Sanitária?<svg><use href="#i-plus"/></svg></summary>
        <p>Clínicas, consultórios e estabelecimentos de saúde e estética, como medicina, odontologia, dermatologia, estética, pediatria e outros, precisam da Licença Sanitária para funcionar de forma regular perante a Vigilância Sanitária.</p>
      </details>
      <details class="reveal" data-delay="2">
        <summary>Quanto tempo leva para regularizar minha clínica?<svg><use href="#i-plus"/></svg></summary>
        <p>Depende do tipo de estabelecimento e da situação atual da documentação. Depois do diagnóstico, passamos um prazo realista e acompanhamos cada etapa até a aprovação.</p>
      </details>
      <details class="reveal" data-delay="3">
        <summary>Preciso contratar um pacote completo?<svg><use href="#i-plus"/></svg></summary>
        <p>Não. Além da regularização completa e da consultoria contínua, oferecemos serviços avulsos sob demanda, como uma renovação ou um documento específico.</p>
      </details>
      <details class="reveal" data-delay="1">
        <summary>O que é o PGRSS?<svg><use href="#i-plus"/></svg></summary>
        <p>É o Plano de Gerenciamento de Resíduos de Serviços de Saúde. Ele define como a sua clínica separa, armazena e descarta os resíduos com segurança, e é exigido pela Vigilância Sanitária.</p>
      </details>
      <details class="reveal" data-delay="2">
        <summary>Vocês ajudam durante a fiscalização?<svg><use href="#i-plus"/></svg></summary>
        <p>Sim. Organizamos a pasta sanitária, preparamos a equipe e damos suporte técnico durante as fiscalizações para que tudo corra com tranquilidade.</p>
      </details>
      <details class="reveal" data-delay="3">
        <summary>Minha clínica já funciona, mas sem tudo em dia. E agora?<svg><use href="#i-plus"/></svg></summary>
        <p>Fazemos um mapeamento documental, mostramos exatamente o que falta e cuidamos da regularização por etapas, sem parar os seus atendimentos.</p>
      </details>
    </div>
  </div>
</section>

<!-- ===================== CTA FINAL ===================== -->
<section class="cta section" id="contato">
  <div class="container">
    <div class="cta__box reveal">
      <img class="cta__mono" src="assets/img/monograma.png" alt="" aria-hidden="true">
      <div class="cta__text">
        <span class="tag tag--dark">Regularize agora</span>
        <h2 class="h2 h2--light">Enquanto você cuida dos pacientes, <em>a gente cuida do resto.</em></h2>
        <p>Fale com a Pró Alvará e descubra o que sua clínica precisa para ficar 100% regularizada.</p>
      </div>
      <div class="cta__actions">
        <a class="btn btn--copper" href="https://api.whatsapp.com/send?phone=5531988760149&amp;text=Ol%C3%A1!%20Quero%20regularizar%20minha%20cl%C3%ADnica." target="_blank" rel="noopener"><svg class="wa"><use href="#i-wa"/></svg> Chamar no WhatsApp</a>
        <a class="cta__phone" href="tel:+5531988760149"><svg><use href="#i-phone"/></svg> (31) 98876-0149</a>
      </div>
    </div>
  </div>
</section>

</main>

<?php require __DIR__ . '/inc/footer.php'; ?>
</body>
</html>
