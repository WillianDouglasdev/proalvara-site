/* Demonstração: monta as partes do blog nas páginas públicas (mesma marcação da versão PHP) */
(function () {
  "use strict";
  var D = window.PA_DEMO, e = D.esc;
  var WA = "5531988760149";

  function postCard(p, delay) {
    return '<a class="post-card reveal" data-delay="' + delay + '" href="' + e(p.url) + '">' +
      '<span class="post-card__img"><img src="' + e(p.coverUrl) + '" alt="' + e(p.cover_alt) + '" loading="lazy"></span>' +
      '<span class="post-card__body">' +
      (p.tagList.length ? '<span class="post-tag">' + e(p.tagList[0].name) + '</span>' : '') +
      '<h3>' + e(p.title) + '</h3><p>' + e(p.summary) + '</p>' +
      '<span class="post-meta">' + e(D.dateBr(p.published_at, false)) + ' · ' + p.minutes + ' min de leitura</span>' +
      '</span></a>';
  }

  /* ---------- Home: destaque + 2 recentes ---------- */
  function home(mount) {
    var h = D.homePosts(), f = h.featured;
    if (!f) { mount.remove(); return; }
    var recent = h.recent.map(function (p, i) {
      return '<a class="post-card post-card--row reveal" data-delay="' + (i + 2) + '" href="' + e(p.url) + '">' +
        '<span class="post-card__img"><img src="' + e(p.coverUrl) + '" alt="' + e(p.cover_alt) + '" loading="lazy"></span>' +
        '<span class="post-card__body">' + (p.tagList.length ? '<span class="post-tag">' + e(p.tagList[0].name) + '</span>' : '') +
        '<h3>' + e(p.title) + '</h3><span class="post-meta">' + e(D.dateBr(p.published_at, false)) + ' · ' + p.minutes + ' min de leitura</span></span></a>';
    }).join("");
    mount.outerHTML =
      '<section class="blog-home section" id="blog"><div class="container">' +
      '<div class="section-head"><div><span class="tag reveal">Blog Pró Alvará</span>' +
      '<h2 class="h2 reveal" data-delay="1">Conteúdo para sua clínica <em>ficar em dia.</em></h2></div>' +
      '<a class="btn btn--sm reveal" data-delay="2" href="/blog/">Ver todos os artigos <svg><use href="#i-arrow"/></svg></a></div>' +
      '<div class="blog-home__grid' + (recent ? '' : ' blog-home__grid--solo') + '">' +
      '<a class="post-feature reveal" data-delay="1" href="' + e(f.url) + '"><img src="' + e(f.coverUrl) + '" alt="' + e(f.cover_alt) + '" loading="lazy">' +
      '<div class="post-feature__body"><span class="post-feature__label"><svg><use href="#i-star"/></svg> Em destaque</span>' +
      (f.tagList.length ? '<span class="post-tag post-tag--dark">' + e(f.tagList[0].name) + '</span>' : '') +
      '<h3>' + e(f.title) + '</h3><p>' + e(f.summary) + '</p>' +
      '<span class="post-meta post-meta--light">' + e(D.dateBr(f.published_at, false)) + ' · ' + f.minutes + ' min de leitura</span>' +
      '<span class="post-feature__more">Ler artigo <svg><use href="#i-arrow"/></svg></span></div></a>' +
      (recent ? '<div class="blog-home__list">' + recent + '</div>' : '') +
      '</div></div></section>';
  }

  /* ---------- Lista de artigos ---------- */
  function list(mount) {
    var qs = new URLSearchParams(location.search);
    var q = (qs.get("q") || "").trim().slice(0, 80), tagSlug = qs.get("tag"), page = Math.max(1, +qs.get("pagina") || 1);
    var tag = tagSlug ? D.tagBySlug(tagSlug) : null;
    var posts = D.published();
    if (tag) posts = posts.filter(function (p) { return p.tags.indexOf(tag.id) >= 0; });
    if (q) {
      var n = q.toLowerCase();
      posts = posts.filter(function (p) { return (p.title + " " + p.excerpt + " " + p.content).toLowerCase().indexOf(n) >= 0; });
    }
    var per = 9, pages = Math.max(1, Math.ceil(posts.length / per)), total = posts.length;
    posts = posts.slice((page - 1) * per, page * per);

    function link(t, qq, pg) {
      var p = new URLSearchParams();
      if (t) p.set("tag", t); if (qq) p.set("q", qq); if (pg > 1) p.set("pagina", pg);
      var s = p.toString(); return "/blog/" + (s ? "?" + s : "");
    }

    // Topo: título da tag, busca preenchida, migalhas
    if (tag) {
      document.title = tag.name + " | Blog Pró Alvará";
      var h1 = document.querySelector(".page-hero__title"); if (h1) h1.textContent = tag.name;
      var tg = document.querySelector(".page-hero .tag"); if (tg) tg.textContent = "Tag";
      var cr = document.querySelector(".crumbs");
      if (cr) cr.innerHTML = '<a href="/">Início</a><span>/</span><a href="/blog/">Blog</a><span>/</span><span aria-current="page">' + e(tag.name) + '</span>';
      var form = document.querySelector(".search");
      if (form) form.insertAdjacentHTML("afterbegin", '<input type="hidden" name="tag" value="' + e(tag.slug) + '">');
    }
    var input = document.getElementById("busca"); if (input) input.value = q;

    var tags = D.publicTags();
    var html = '<section class="blog-list section"><div class="container">';
    if (tags.length) {
      html += '<div class="chips reveal" role="list" aria-label="Filtrar por tag"><a role="listitem" class="chip' + (!tag ? ' is-active' : '') + '" href="' + e(link(null, q)) + '">Todos</a>' +
        tags.map(function (t) { return '<a role="listitem" class="chip' + (tag && tag.id === t.id ? ' is-active' : '') + '" href="' + e(link(t.slug, q)) + '">' + e(t.name) + ' <small>' + t.total + '</small></a>'; }).join("") + '</div>';
    }
    if (q) html += '<p class="blog-list__info">' + total + ' resultado' + (total === 1 ? '' : 's') + ' para “<strong>' + e(q) + '</strong>” · <a href="' + e(link(tag && tag.slug)) + '">limpar busca</a></p>';
    if (posts.length) {
      html += '<div class="posts-grid">' + posts.map(function (p, i) { return postCard(p, i % 3 + 1); }).join("") + '</div>';
      if (pages > 1) {
        html += '<nav class="pager" aria-label="Páginas">';
        for (var i = 1; i <= pages; i++) html += i === page ? '<span class="is-active" aria-current="page">' + i + '</span>' : '<a href="' + e(link(tag && tag.slug, q, i)) + '">' + i + '</a>';
        html += '</nav>';
      }
    } else {
      html += '<div class="empty"><span class="ico"><svg><use href="#i-book"/></svg></span><h2>' + (q ? 'Nenhum artigo encontrado.' : 'Em breve, novos artigos por aqui.') + '</h2>' +
        '<p class="muted">' + (q ? 'Tente outra palavra ou veja todos os artigos.' : 'Enquanto isso, chame a gente no WhatsApp e tire sua dúvida direto com a consultora.') + '</p>' +
        (q ? '<a class="btn btn--sm" href="/blog/">Ver todos os artigos</a>' : '') + '</div>';
    }
    mount.outerHTML = html + '</div></section>';
  }

  /* ---------- Página do artigo ---------- */
  function post(mount) {
    var slug = decodeURIComponent(location.pathname.replace(/^\/blog\/|\/$/g, ""));
    var p = D.findPost(slug), isPreview = false;
    if (slug === "previa") {
      try { var raw = JSON.parse(localStorage.getItem("proalvara-demo-preview")); if (raw) { p = D.hydrate(raw); isPreview = true; } } catch (x) {}
    }
    if (!p) {
      document.title = "Página não encontrada | Pró Alvará";
      mount.outerHTML = '<section class="page-hero page-hero--404"><div class="hero__bg" aria-hidden="true"><span class="glow glow--1"></span><span class="glow glow--2"></span></div>' +
        '<div class="container page-hero__inner"><span class="tag tag--dark">Erro 404</span><h1 class="page-hero__title">Página não <em>encontrada.</em></h1>' +
        '<p class="hero__lead">O endereço pode ter mudado ou o artigo foi removido. Que tal ver os artigos mais recentes?</p>' +
        '<div class="hero__actions"><a class="btn btn--copper" href="/blog/">Ir para o blog <svg><use href="#i-arrow"/></svg></a><a class="btn btn--ghost" href="/">Voltar ao início</a></div></div></section>';
      return;
    }
    document.title = p.title + " | Blog Pró Alvará";
    var md = document.querySelector('meta[name="description"]'); if (md) md.content = p.summary;
    var link = location.origin + p.url;
    var wa = encodeURIComponent('Olá! Li o artigo "' + p.title + '" no site e quero conversar sobre a minha clínica.');
    var first = p.tagList[0];
    var rel = D.related(p, 3);
    if (isPreview) document.body.insertAdjacentHTML("beforeend", '<div class="preview-bar">Pré-visualização: nada foi salvo ainda. Feche esta aba para voltar ao editor.</div>');

    mount.outerHTML =
      '<section class="page-hero page-hero--post"><div class="hero__bg" aria-hidden="true"><span class="glow glow--1"></span><span class="glow glow--2"></span></div>' +
      '<div class="container page-hero__inner page-hero__inner--post">' +
      '<nav class="crumbs reveal" aria-label="Você está em"><a href="/">Início</a><span>/</span><a href="/blog/">Blog</a>' +
      (first ? '<span>/</span><a href="/blog/?tag=' + e(first.slug) + '">' + e(first.name) + '</a>' : '') + '</nav>' +
      (p.tagList.length ? '<div class="post-tags reveal" data-delay="1">' + p.tagList.map(function (t) { return '<a class="post-tag post-tag--dark" href="/blog/?tag=' + e(t.slug) + '">' + e(t.name) + '</a>'; }).join("") + '</div>' : '') +
      '<h1 class="page-hero__title page-hero__title--post reveal" data-delay="1">' + e(p.title) + '</h1>' +
      '<div class="post-byline reveal" data-delay="2"><img src="/assets/img/monograma.png" alt="" class="post-byline__mono"><span><strong>Pró Alvará</strong><small>Consultoria sanitária</small></span>' +
      '<span class="post-byline__sep"></span><span class="post-meta post-meta--light"><svg><use href="#i-calendar"/></svg> ' + e(D.dateBr(p.published_at)) + '</span>' +
      '<span class="post-meta post-meta--light"><svg><use href="#i-clock"/></svg> ' + p.minutes + ' min de leitura</span></div></div></section>' +

      '<article class="post section"><div class="container"><figure class="post__cover reveal"><img src="' + e(p.coverUrl) + '" alt="' + e(p.cover_alt) + '"></figure>' +
      '<div class="post__layout"><aside class="post__share" aria-label="Compartilhar"><span>Compartilhe</span>' +
      '<a href="https://api.whatsapp.com/send?text=' + encodeURIComponent(p.title + " " + link) + '" target="_blank" rel="noopener" aria-label="Compartilhar no WhatsApp"><svg><use href="#i-wa"/></svg></a>' +
      '<a href="https://www.linkedin.com/sharing/share-offsite/?url=' + encodeURIComponent(link) + '" target="_blank" rel="noopener" aria-label="Compartilhar no LinkedIn"><svg viewBox="0 0 24 24"><path fill="currentColor" d="M6.5 8.5h-3v12h3zM5 3.5a1.75 1.75 0 1 0 0 3.5 1.75 1.75 0 0 0 0-3.5zM20.5 13.6c0-3.2-1.7-5.3-4.4-5.3-1.6 0-2.6.8-3.1 1.6V8.5h-3v12h3v-6.3c0-1.6.6-2.8 2.1-2.8 1.4 0 2.4 1 2.4 2.9v6.2h3z"/></svg></a>' +
      '<a href="https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(link) + '" target="_blank" rel="noopener" aria-label="Compartilhar no Facebook"><svg viewBox="0 0 24 24"><path fill="currentColor" d="M13.5 21v-7.5H16l.4-3h-2.9V8.6c0-.9.3-1.5 1.5-1.5h1.5V4.4c-.3 0-1.2-.1-2.2-.1-2.2 0-3.8 1.4-3.8 3.9v2.3H8v3h2.5V21z"/></svg></a>' +
      '<button type="button" class="js-copy" data-url="' + e(link) + '" aria-label="Copiar link do artigo"><svg><use href="#i-link"/></svg></button></aside>' +
      '<div class="prose">' + (p.excerpt ? '<p class="prose__lead">' + e(p.excerpt) + '</p>' : '') + D.clean(p.content) +
      '<div class="post__help"><span class="ico"><svg><use href="#i-chat"/></svg></span><div><strong>Ficou com alguma dúvida sobre a sua clínica?</strong>' +
      '<p>Conte para a gente a sua situação e receba uma orientação direta, sem compromisso.</p></div>' +
      '<a class="btn btn--copper btn--sm" href="https://api.whatsapp.com/send?phone=' + WA + '&amp;text=' + wa + '" target="_blank" rel="noopener">Falar no WhatsApp <svg><use href="#i-arrow"/></svg></a></div>' +
      '</div></div></div></article>' +

      (rel.length ? '<section class="related section"><div class="container"><div class="section-head"><div><span class="tag reveal">Leia também</span>' +
        '<h2 class="h2 reveal" data-delay="1">Mais conteúdo para <em>sua clínica.</em></h2></div>' +
        '<a class="btn btn--sm reveal" data-delay="2" href="/blog/">Ver todos os artigos <svg><use href="#i-arrow"/></svg></a></div>' +
        '<div class="posts-grid">' + rel.map(function (r, i) { return postCard(r, i + 1); }).join("") + '</div></div></section>' : '');
  }

  /* ---------- Selo "demonstração" ---------- */
  function badge() {
    var b = document.createElement("div");
    b.className = "demo-pill";
    b.innerHTML = '<strong>Demonstração</strong><span>Teste o painel do blog: o que você criar fica salvo só neste navegador.</span>' +
      '<a class="btn btn--copper btn--sm" href="/admin/">Abrir painel <svg><use href="#i-arrow"/></svg></a>' +
      '<button type="button" aria-label="Fechar aviso">×</button>';
    b.querySelector("button").addEventListener("click", function () { b.remove(); try { sessionStorage.setItem("pa-demo-pill", "0"); } catch (x) {} });
    var hidden = false; try { hidden = sessionStorage.getItem("pa-demo-pill") === "0"; } catch (x) {}
    if (!hidden && !document.querySelector(".preview-bar")) document.body.appendChild(b);
  }

  var m;
  if ((m = document.getElementById("demo-home"))) home(m);
  if ((m = document.getElementById("demo-list"))) list(m);
  if ((m = document.getElementById("demo-post"))) post(m);
  badge();
})();
