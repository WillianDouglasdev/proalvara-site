/* Painel do blog — DEMONSTRAÇÃO. Mesmas telas da versão PHP, mas salvando só no navegador. */
(function () {
  "use strict";
  var D = window.PA_DEMO, e = D.esc;
  var app = document.getElementById("app");
  var side = document.querySelector(".adm-side");
  var burger = document.querySelector(".adm-burger");
  var flashMsg = null;
  var quill = null, dirty = false;

  function flash(msg, type) { flashMsg = { msg: msg, type: type || "ok" }; }
  function persist() {
    if (!D.save()) { flash("O espaço do navegador para a demonstração acabou. Use imagens menores ou clique em “Restaurar exemplos”.", "erro"); return false; }
    return true;
  }
  function go(hash) { if (location.hash === hash) route(); else location.hash = hash; }
  function user() { return D.db().user; }

  burger.addEventListener("click", function () {
    var open = document.body.classList.toggle("adm-menu-open");
    burger.setAttribute("aria-expanded", String(open));
  });
  window.addEventListener("beforeunload", function (ev) { if (dirty) { ev.preventDefault(); ev.returnValue = ""; } });

  function demoNote() {
    return '<div class="adm-demo-note"><span><strong>Versão de demonstração.</strong> Tudo o que você fizer aqui fica salvo só neste navegador e ninguém mais vê.</span>' +
      '<button type="button" data-reset>Restaurar exemplos</button></div>';
  }
  function shell(active, inner) {
    side.hidden = false; burger.hidden = false;
    document.body.classList.remove("adm--auth", "adm-menu-open");
    side.querySelectorAll("[data-nav]").forEach(function (a) { a.classList.toggle("is-active", a.dataset.nav === active); });
    var f = flashMsg; flashMsg = null;
    app.innerHTML = (f ? '<div class="adm-flash adm-flash--' + f.type + '" role="status">' + e(f.msg) + '</div>' : '') + demoNote() + inner;
    var ok = app.querySelector(".adm-flash--ok");
    if (ok) setTimeout(function () { ok.classList.add("is-hidden"); }, 5000);
    app.querySelector("[data-reset]").addEventListener("click", function () {
      if (!window.confirm("Apagar tudo o que você fez na demonstração e voltar aos artigos de exemplo?")) return;
      var u = user(); D.reset(); D.db().user = u; D.save(); dirty = false;
      flash("Pronto! A demonstração voltou aos artigos de exemplo."); go("#/");
    });
    window.scrollTo(0, 0);
  }

  /* ---------------- Login ---------------- */
  function login() {
    side.hidden = true; burger.hidden = true;
    document.body.classList.add("adm--auth");
    app.innerHTML = '<div class="auth"><form class="auth__card" id="f-login">' +
      '<img class="auth__logo" src="/assets/img/monograma.png" alt=""><span class="tag">Painel do blog</span>' +
      '<h1>Bem-vinda <em>de volta.</em></h1><p class="muted">Entre para escrever e organizar os artigos do site.</p>' +
      '<div class="adm-demo-note" style="margin:0"><span><strong>Demonstração:</strong> pode entrar com qualquer e-mail e senha.</span></div>' +
      '<label class="fld"><span>E-mail</span><input type="email" name="email" value="consultora@proalvara.com.br" required autocomplete="username"></label>' +
      '<label class="fld"><span>Senha</span><input type="password" name="senha" value="demonstracao" required autocomplete="current-password"></label>' +
      '<button class="btn btn--copper" type="submit">Entrar <svg><use href="#i-arrow"/></svg></button>' +
      '<a class="auth__back" href="/">Voltar para o site</a></form></div>';
    app.querySelector("#f-login").addEventListener("submit", function (ev) {
      ev.preventDefault();
      var email = this.email.value.trim();
      D.db().user = { name: "Consultora", email: email };
      persist(); go("#/");
    });
  }

  /* ---------------- Lista de artigos ---------------- */
  function list(params) {
    var filter = params.get("status") || "all", q = (params.get("q") || "").trim(), now = D.now();
    var all = D.db().posts.map(D.hydrate);
    var counts = {
      all: all.length,
      published: all.filter(function (p) { return p.status === "published" && p.published_at <= now; }).length,
      scheduled: all.filter(function (p) { return p.status === "published" && p.published_at > now; }).length,
      draft: all.filter(function (p) { return p.status === "draft"; }).length
    };
    var posts = all.filter(function (p) {
      if (filter === "published" && !(p.status === "published" && p.published_at <= now)) return false;
      if (filter === "scheduled" && !(p.status === "published" && p.published_at > now)) return false;
      if (filter === "draft" && p.status !== "draft") return false;
      return !q || p.title.toLowerCase().indexOf(q.toLowerCase()) >= 0;
    }).sort(function (a, b) {
      return (b.status === "draft") - (a.status === "draft") || (b.published_at || b.updated_at).localeCompare(a.published_at || a.updated_at);
    });
    var home = D.homePosts();
    var homeIds = home.featured ? [home.featured.id].concat(home.recent.map(function (r) { return r.id; })) : [];
    var chosen = D.db().posts.some(function (p) { return p.featured; });

    var tabs = [["all", "Todos"], ["published", "Publicados"], ["scheduled", "Agendados"], ["draft", "Rascunhos"]].map(function (t) {
      return '<a href="#/' + (t[0] === "all" ? "" : "?status=" + t[0]) + '"' + (filter === t[0] ? ' class="is-active"' : '') + '>' + t[1] + ' <small>' + counts[t[0]] + '</small></a>';
    }).join("");

    var rows = posts.map(function (p) {
      var scheduled = p.status === "published" && p.published_at > now, live = p.status === "published" && !scheduled;
      return '<li class="adm-post">' +
        '<a class="adm-post__img" href="#/editar/' + p.id + '"><img src="' + e(p.coverUrl) + '" alt="" loading="lazy"></a>' +
        '<div class="adm-post__info"><div class="adm-post__badges">' +
        (scheduled ? '<span class="pill pill--blue">Agendado · ' + e(fmt(p.published_at)) + '</span>' : live ? '<span class="pill pill--green">Publicado</span>' : '<span class="pill">Rascunho</span>') +
        (homeIds.indexOf(p.id) >= 0 ? '<span class="pill pill--copper">Na home</span>' : '') +
        p.tagList.map(function (t) { return '<span class="pill pill--line">' + e(t.name) + '</span>'; }).join("") + '</div>' +
        '<a class="adm-post__title" href="#/editar/' + p.id + '">' + e(p.title) + '</a>' +
        '<small class="muted">' + (p.published_at ? e(D.dateBr(p.published_at)) : 'Criado em ' + e(D.dateBr(p.created_at))) + ' · editado ' + e(fmt(p.updated_at)) + ' · ' + p.minutes + ' min de leitura</small></div>' +
        '<div class="adm-post__actions">' +
        '<button class="icon-btn' + (p.featured ? ' is-on' : '') + '" data-star="' + p.id + '" title="' + (p.featured ? 'Tirar do destaque' : live ? 'Colocar em destaque na home' : 'Publique o artigo para poder destacar') + '"' + (!p.featured && !live ? ' disabled' : '') + '><svg><use href="#i-star"/></svg></button>' +
        '<a class="icon-btn" href="#/editar/' + p.id + '" title="Editar" aria-label="Editar"><svg><use href="#i-doc"/></svg></a>' +
        (live ? '<a class="icon-btn" href="' + e(p.url) + '" target="_blank" rel="noopener" title="Ver no site" aria-label="Ver no site"><svg><use href="#i-eye"/></svg></a>' : '') +
        '<button class="icon-btn icon-btn--danger" data-del="' + p.id + '" title="Excluir" aria-label="Excluir"><svg><use href="#i-recycle"/></svg></button>' +
        '</div></li>';
    }).join("");

    shell("posts",
      '<header class="adm-head"><div><span class="tag">Olá, ' + e((user().name || "").split(" ")[0]) + '</span><h1>Seus <em>artigos</em></h1></div>' +
      '<a class="btn btn--copper" href="#/novo"><svg><use href="#i-plus"/></svg> Novo artigo</a></header>' +
      '<section class="adm-home-preview"><div><strong>Na página inicial agora</strong><p class="muted">O artigo com <span class="star-inline"><svg><use href="#i-star"/></svg></span> aparece grande, em destaque. Os 2 publicados mais recentes aparecem ao lado. ' +
      (!chosen && home.featured ? 'Como nenhum foi escolhido, o mais recente fica em destaque.' : '') + '</p></div><ol>' +
      (!home.featured ? '<li class="muted">Nenhum artigo publicado ainda. A seção do blog só aparece na home depois do primeiro.</li>' :
        '<li><span class="pill pill--copper">Destaque</span> ' + e(home.featured.title) + '</li>' + home.recent.map(function (r) { return '<li><span class="pill">Recente</span> ' + e(r.title) + '</li>'; }).join("")) +
      '</ol></section>' +
      '<div class="adm-toolbar"><nav class="adm-tabs" aria-label="Filtrar artigos">' + tabs + '</nav>' +
      '<form class="adm-search" id="f-search"><svg><use href="#i-search"/></svg><input type="search" name="q" value="' + e(q) + '" placeholder="Buscar pelo título" aria-label="Buscar pelo título"></form></div>' +
      (posts.length ? '<ul class="adm-posts">' + rows + '</ul>' :
        '<div class="adm-empty"><span class="ico"><svg><use href="#i-doc"/></svg></span><h2>' + (q || filter !== "all" ? 'Nenhum artigo encontrado.' : 'Ainda não tem nenhum artigo.') + '</h2>' +
        '<p class="muted">Clique em “Novo artigo” para escrever o primeiro.</p><a class="btn btn--copper btn--sm" href="#/novo"><svg><use href="#i-plus"/></svg> Novo artigo</a></div>'));

    app.querySelector("#f-search").addEventListener("submit", function (ev) {
      ev.preventDefault();
      var p = new URLSearchParams(); if (filter !== "all") p.set("status", filter); if (this.q.value.trim()) p.set("q", this.q.value.trim());
      go("#/" + (p.toString() ? "?" + p : ""));
    });
    app.querySelectorAll("[data-star]").forEach(function (b) {
      b.addEventListener("click", function () {
        var p = byId(+b.dataset.star);
        if (p.featured) { p.featured = 0; flash("O artigo saiu do destaque. Agora o mais recente aparece em destaque na home."); }
        else { D.setFeatured(p.id); flash("Pronto! “" + p.title + "” agora é o destaque da página inicial."); }
        persist(); route();
      });
    });
    app.querySelectorAll("[data-del]").forEach(function (b) {
      b.addEventListener("click", function () {
        var p = byId(+b.dataset.del);
        if (!window.confirm("Excluir o artigo “" + p.title + "”? Essa ação não pode ser desfeita.")) return;
        removePost(p); route();
      });
    });
  }

  function byId(id) { return D.db().posts.filter(function (p) { return p.id === id; })[0]; }
  function removePost(p) {
    var d = D.db(); d.posts = d.posts.filter(function (x) { return x.id !== p.id; });
    persist(); flash("Artigo “" + p.title + "” excluído.");
  }
  function pad(n) { return (n < 10 ? "0" : "") + n; }
  function fmt(s) { var d = D.parse(s); return d ? pad(d.getDate()) + "/" + pad(d.getMonth() + 1) + " " + pad(d.getHours()) + ":" + pad(d.getMinutes()) : ""; }
  function toInput(s) { return s ? s.slice(0, 16).replace(" ", "T") : ""; }

  /* Reduz a imagem no próprio navegador para caber na demonstração */
  function readImage(file, cb) {
    if (!/^image\/(jpeg|png|webp|gif)$/.test(file.type)) { window.alert("Envie uma imagem JPG, PNG, WEBP ou GIF."); return; }
    var img = new Image(), url = URL.createObjectURL(file);
    img.onload = function () {
      var max = 1200, w = img.width, h = img.height;
      if (w > max) { h = Math.round(h * max / w); w = max; }
      var c = document.createElement("canvas"); c.width = w; c.height = h;
      c.getContext("2d").drawImage(img, 0, 0, w, h);
      URL.revokeObjectURL(url);
      cb(c.toDataURL("image/jpeg", 0.78));
    };
    img.onerror = function () { window.alert("Essa imagem parece estar corrompida."); };
    img.src = url;
  }

  /* ---------------- Editor ---------------- */
  function editor(id) {
    var post = id ? byId(id) : null;
    if (id && !post) { flash("Artigo não encontrado.", "erro"); return go("#/"); }
    var isNew = !post;
    post = post || { id: 0, title: "", slug: "", excerpt: "", content: "", cover: "", cover_alt: "", status: "draft", featured: 0, published_at: null, tags: [] };
    var now = D.now();
    var live = post.status === "published" && post.published_at && post.published_at <= now;
    var scheduled = post.status === "published" && post.published_at > now;
    var cover = post.cover;
    var tags = D.db().tags.slice().sort(function (a, b) { return a.name.localeCompare(b.name); });

    shell(isNew ? "novo" : "posts",
      '<form class="editor" id="post-form" novalidate>' +
      '<header class="adm-head adm-head--editor"><div><a class="adm-back" href="#/"><svg style="transform:scaleX(-1)"><use href="#i-arrow"/></svg> Todos os artigos</a>' +
      '<h1>' + (isNew ? 'Novo <em>artigo</em>' : 'Editar <em>artigo</em>') + '</h1>' +
      (!isNew ? '<span class="pill ' + (live ? 'pill--green' : scheduled ? 'pill--blue' : '') + '">' + (live ? 'Publicado' : scheduled ? 'Agendado' : 'Rascunho') + '</span>' : '') +
      '</div></header><div class="adm-flash adm-flash--erro" id="err" hidden></div>' +
      '<div class="editor__grid"><div class="editor__main">' +
      '<label class="fld fld--title"><span class="sr-only">Título</span><input name="titulo" id="titulo" value="' + e(post.title) + '" placeholder="Título do artigo" maxlength="150"></label>' +
      '<div class="fld fld--slug"><span>Endereço:</span><code>' + e(location.origin) + '/blog/</code><input name="slug" id="slug" value="' + e(post.slug) + '" placeholder="gerado-pelo-titulo" aria-label="Final do endereço do artigo" data-auto="' + (post.slug ? 0 : 1) + '"></div>' +
      '<label class="fld"><span>Resumo <small>(aparece nos cards e no Google, até 300 letras)</small></span><textarea name="resumo" rows="3" maxlength="300">' + e(post.excerpt) + '</textarea><small class="fld__count"></small></label>' +
      '<div class="fld"><span>Texto do artigo</span><div class="quill-wrap"><div id="quill"></div></div>' +
      '<small class="muted">Dica: use “Título” e “Subtítulo” para dividir o texto em partes. Isso ajuda a leitura e o Google.</small></div>' +
      '</div><aside class="editor__side">' +
      '<div class="box"><h2>Publicação</h2><label class="fld"><span>Data de publicação</span><input type="datetime-local" name="data" value="' + toInput(post.published_at) + '">' +
      '<small class="muted">Vazio = agora. Uma data futura deixa o artigo agendado.</small></label>' +
      '<label class="check"><input type="checkbox" name="destaque" value="1"' + (post.featured ? ' checked' : '') + '><span><svg><use href="#i-star"/></svg> Destaque na página inicial</span></label>' +
      '<small class="muted">Só um artigo fica em destaque. Marcar este tira o destaque do anterior.</small>' +
      '<div class="box__actions"><button class="btn btn--copper" type="submit" value="publicar">' + (live ? 'Atualizar artigo' : 'Publicar') + ' <svg><use href="#i-arrow"/></svg></button>' +
      '<button class="btn btn--line" type="submit" value="rascunho">' + (live ? 'Voltar para rascunho' : 'Salvar rascunho') + '</button>' +
      '<button class="btn btn--line" type="button" id="b-preview"><svg><use href="#i-eye"/></svg> Pré-visualizar</button></div></div>' +
      '<div class="box"><h2>Imagem de capa</h2><label class="cover-drop' + (cover ? ' has-img' : '') + '"><img src="' + e(cover) + '" alt="" id="cover-preview">' +
      '<span class="cover-drop__hint"><svg><use href="#i-plus"/></svg> Escolher imagem<small>JPG, PNG ou WEBP. Ideal: deitada (1600×900).</small></span>' +
      '<input type="file" accept="image/jpeg,image/png,image/webp,image/gif" id="cover-input"></label>' +
      (cover ? '<label class="check check--sm"><input type="checkbox" id="rm-cover"> <span>Remover a capa</span></label>' : '') +
      '<label class="fld"><span>Descrição da imagem <small>(para acessibilidade e Google)</small></span><input name="capa_alt" value="' + e(post.cover_alt) + '" placeholder="Ex.: Consultora revisando a pasta sanitária"></label></div>' +
      '<div class="box"><h2>Tags</h2><div class="tag-picks">' +
      (tags.length ? tags.map(function (t) { return '<label class="tag-pick"><input type="checkbox" name="tags" value="' + t.id + '"' + (post.tags.indexOf(t.id) >= 0 ? ' checked' : '') + '><span>' + e(t.name) + '</span></label>'; }).join("") : '<small class="muted">Nenhuma tag criada ainda.</small>') +
      '</div><label class="fld"><span>Criar tags novas <small>(separe por vírgula)</small></span><input name="novas_tags" placeholder="Ex.: Licença Sanitária, PGRSS"></label>' +
      '<a class="link" href="#/tags">Gerenciar tags</a></div>' +
      (!isNew ? '<div class="box box--danger"><h2>Excluir</h2><p class="muted">Apaga o artigo do site e do painel. Não dá para desfazer.</p><button class="btn btn--danger btn--sm" type="button" id="b-del">Excluir artigo</button></div>' : '') +
      '</aside></div></form>');

    var form = app.querySelector("#post-form");
    var title = form.querySelector("#titulo"), slug = form.querySelector("#slug"), resumo = form.resumo, count = form.querySelector(".fld__count");
    title.addEventListener("input", function () { if (slug.dataset.auto === "1") slug.value = D.slugify(title.value).slice(0, 90); });
    slug.addEventListener("input", function () { slug.dataset.auto = slug.value ? "0" : "1"; });
    slug.addEventListener("blur", function () { if (slug.value) slug.value = D.slugify(slug.value); });
    function upd() { count.textContent = resumo.value.length + " / 300"; }
    resumo.addEventListener("input", upd); upd();

    var coverInput = form.querySelector("#cover-input"), coverPrev = form.querySelector("#cover-preview");
    coverInput.addEventListener("change", function () {
      var f = coverInput.files[0]; if (!f) return;
      readImage(f, function (data) { cover = data; coverPrev.src = data; coverPrev.closest(".cover-drop").classList.add("has-img"); dirty = true; });
    });

    quill = new window.Quill("#quill", {
      theme: "snow", placeholder: "Comece a escrever aqui...",
      modules: { toolbar: { container: [[{ header: [2, 3, false] }], ["bold", "italic", "underline"], [{ list: "ordered" }, { list: "bullet" }], ["blockquote", "link", "image"], ["clean"]],
        handlers: { image: function () {
          var input = document.createElement("input"); input.type = "file"; input.accept = "image/jpeg,image/png,image/webp,image/gif";
          input.onchange = function () {
            if (!input.files[0]) return;
            var range = quill.getSelection(true);
            readImage(input.files[0], function (data) { quill.insertEmbed(range.index, "image", data, "user"); quill.setSelection(range.index + 1); });
          };
          input.click();
        } } } }
    });
    if (post.content) quill.clipboard.dangerouslyPasteHTML(post.content);
    var tips = { ".ql-bold": "Negrito", ".ql-italic": "Itálico", ".ql-underline": "Sublinhado", ".ql-list[value=ordered]": "Lista numerada", ".ql-list[value=bullet]": "Lista com marcadores",
      ".ql-blockquote": "Citação em destaque", ".ql-link": "Inserir link", ".ql-image": "Inserir imagem", ".ql-clean": "Limpar formatação", ".ql-header": "Título / Subtítulo" };
    Object.keys(tips).forEach(function (s) { app.querySelectorAll(".ql-toolbar " + s).forEach(function (b) { b.title = tips[s]; b.setAttribute("aria-label", tips[s]); }); });
    dirty = false;
    quill.on("text-change", function () { dirty = true; });
    form.addEventListener("input", function () { dirty = true; });

    function collect() {
      var html = quill.getText().trim() === "" && !quill.root.querySelector("img") ? "" : D.clean(quill.root.innerHTML);
      var date = form.data.value ? D.toSql(new Date(form.data.value)) : null;
      var tagIds = Array.prototype.map.call(form.querySelectorAll('input[name="tags"]:checked'), function (i) { return +i.value; });
      var rm = form.querySelector("#rm-cover");
      return {
        title: title.value.trim().replace(/\s+/g, " "), slugIn: slug.value.trim(), excerpt: resumo.value.trim().slice(0, 300), content: html,
        cover: rm && rm.checked ? "" : cover, cover_alt: form.capa_alt.value.trim(), date: date, tagIds: tagIds,
        newTags: form.novas_tags.value.split(","), featured: form.destaque.checked
      };
    }
    function showErr(list) {
      var box = form.querySelector("#err");
      box.innerHTML = list.map(e).join("<br>"); box.hidden = !list.length;
      if (list.length) window.scrollTo({ top: 0, behavior: "smooth" });
    }

    form.addEventListener("submit", function (ev) {
      ev.preventDefault();
      var action = ev.submitter && ev.submitter.value === "publicar" ? "publicar" : "rascunho";
      var c = collect(), errs = [];
      if (!c.title) errs.push("Dê um título ao artigo.");
      if (action === "publicar" && !c.content) errs.push("Escreva o texto do artigo antes de publicar.");
      if (errs.length) { showErr(errs); title.focus(); return; }

      var d = D.db(), t = D.now();
      var target = isNew ? { id: d.nextPost++, created_at: t, featured: 0 } : byId(post.id);
      target.title = c.title;
      target.slug = D.uniqueSlug(D.slugify(c.slugIn || c.title).slice(0, 90), target.id);
      target.excerpt = c.excerpt; target.content = c.content; target.cover = c.cover; target.cover_alt = c.cover_alt;
      target.tags = c.tagIds.concat(D.ensureTags(c.newTags)).filter(function (v, i, a) { return a.indexOf(v) === i; });
      target.updated_at = t;
      if (action === "publicar") { target.status = "published"; target.published_at = c.date || target.published_at || t; }
      else { target.status = "draft"; target.published_at = c.date; }
      if (isNew) d.posts.push(target);
      if (c.featured && action === "publicar") D.setFeatured(target.id); else target.featured = 0;

      if (!persist()) { if (isNew) { d.posts.pop(); d.nextPost--; } route(); return; }
      dirty = false;
      var sched = target.status === "published" && target.published_at > D.now();
      flash(action === "publicar" ? (sched ? "Artigo agendado para " + fmt(target.published_at) + "." : "Artigo publicado! Já está no blog desta demonstração.") : "Rascunho salvo. Ele ainda não aparece no site.");
      go("#/editar/" + target.id);
    });

    form.querySelector("#b-preview").addEventListener("click", function () {
      var c = collect();
      var prev = {
        id: post.id || -1, title: c.title || "Artigo sem título", slug: "previa", excerpt: c.excerpt, content: c.content, cover: c.cover, cover_alt: c.cover_alt,
        status: "published", featured: 0, published_at: c.date || D.now(), created_at: D.now(), updated_at: D.now(),
        tags: c.tagIds
      };
      try { localStorage.setItem("proalvara-demo-preview", JSON.stringify(prev)); }
      catch (x) { window.alert("Não deu para abrir a prévia: o espaço do navegador acabou."); return; }
      window.open("/blog/previa", "_blank");
    });

    var del = form.querySelector("#b-del");
    if (del) del.addEventListener("click", function () {
      if (!window.confirm("Excluir o artigo “" + post.title + "”? Essa ação não pode ser desfeita.")) return;
      dirty = false; removePost(post); go("#/");
    });

    document.onkeydown = function (ev) {
      if ((ev.ctrlKey || ev.metaKey) && ev.key === "s" && document.getElementById("post-form")) {
        ev.preventDefault();
        form.querySelector('button[value="' + (live ? "publicar" : "rascunho") + '"]').click();
      }
    };
  }

  /* ---------------- Tags ---------------- */
  function tagsPage() {
    var d = D.db();
    var tags = d.tags.slice().sort(function (a, b) { return a.name.localeCompare(b.name); }).map(function (t) {
      return Object.assign({ total: d.posts.filter(function (p) { return p.tags.indexOf(t.id) >= 0; }).length }, t);
    });
    shell("tags",
      '<header class="adm-head"><div><span class="tag">Organização</span><h1>Suas <em>tags</em></h1>' +
      '<p class="muted">As tags agrupam os artigos por assunto. No blog, o leitor clica numa tag e vê todos os artigos dela.</p></div></header>' +
      '<form class="tag-new box" id="f-new"><label class="fld"><span>Nova tag</span><input name="nome" maxlength="40" placeholder="Ex.: Licença Sanitária" required></label>' +
      '<button class="btn btn--copper btn--sm" type="submit"><svg><use href="#i-plus"/></svg> Criar tag</button></form>' +
      (!tags.length ? '<div class="adm-empty"><span class="ico"><svg><use href="#i-tag"/></svg></span><h2>Nenhuma tag ainda.</h2><p class="muted">Crie aqui ou direto no editor do artigo.</p></div>' :
        '<ul class="tag-list">' + tags.map(function (t) {
          return '<li><form class="tag-row" data-id="' + t.id + '"><input class="tag-row__name" name="nome" value="' + e(t.name) + '" maxlength="40" aria-label="Nome da tag" required>' +
            '<span class="pill pill--line">' + t.total + ' artigo' + (t.total === 1 ? '' : 's') + '</span>' +
            '<a class="link" href="/blog/?tag=' + e(t.slug) + '" target="_blank" rel="noopener">ver no blog</a>' +
            '<button class="btn btn--line btn--sm" type="submit">Salvar nome</button></form>' +
            '<button class="icon-btn icon-btn--danger" data-del="' + t.id + '" title="Excluir tag" aria-label="Excluir tag ' + e(t.name) + '"><svg><use href="#i-recycle"/></svg></button></li>';
        }).join("") + '</ul>'));

    app.querySelector("#f-new").addEventListener("submit", function (ev) {
      ev.preventDefault();
      var name = this.nome.value.trim().replace(/\s+/g, " ");
      if (!name) return;
      if (D.tagBySlug(D.slugify(name))) flash("Já existe uma tag com esse nome.", "erro");
      else { d.tags.push({ id: d.nextTag++, name: name, slug: D.slugify(name) }); persist(); flash("Tag “" + name + "” criada."); }
      route();
    });
    app.querySelectorAll(".tag-row").forEach(function (f) {
      f.addEventListener("submit", function (ev) {
        ev.preventDefault();
        var id = +f.dataset.id, name = f.nome.value.trim().replace(/\s+/g, " "), other = D.tagBySlug(D.slugify(name));
        if (!name) flash("O nome da tag não pode ficar vazio.", "erro");
        else if (other && other.id !== id) flash("Já existe outra tag com esse nome.", "erro");
        else { var t = D.tagById(id); t.name = name; t.slug = D.slugify(name); persist(); flash("Tag atualizada."); }
        route();
      });
    });
    app.querySelectorAll("[data-del]").forEach(function (b) {
      b.addEventListener("click", function () {
        var t = D.tagById(+b.dataset.del);
        if (!window.confirm("Excluir a tag “" + t.name + "”? Os artigos não serão apagados.")) return;
        d.tags = d.tags.filter(function (x) { return x.id !== t.id; });
        d.posts.forEach(function (p) { p.tags = p.tags.filter(function (id) { return id !== t.id; }); });
        persist(); flash("Tag excluída. Os artigos continuam no site, só sem essa tag."); route();
      });
    });
  }

  /* ---------------- Conta ---------------- */
  function account() {
    var u = user();
    shell("conta",
      '<header class="adm-head"><div><span class="tag">Segurança</span><h1>Minha <em>conta</em></h1></div></header>' +
      '<form class="box box--narrow" id="f-acc"><label class="fld"><span>Nome</span><input name="nome" value="' + e(u.name) + '" required></label>' +
      '<label class="fld"><span>E-mail de acesso</span><input type="email" name="email" value="' + e(u.email) + '" required></label><hr>' +
      '<label class="fld"><span>Nova senha <small>(na versão real: mínimo 10 caracteres)</small></span><input type="password" name="senha_nova" autocomplete="new-password"></label>' +
      '<label class="fld"><span>Senha atual <small>(para confirmar as mudanças)</small></span><input type="password" name="senha_atual" autocomplete="current-password"></label>' +
      '<button class="btn btn--copper" type="submit">Salvar <svg><use href="#i-arrow"/></svg></button></form>');
    app.querySelector("#f-acc").addEventListener("submit", function (ev) {
      ev.preventDefault();
      u.name = this.nome.value.trim() || u.name; u.email = this.email.value.trim() || u.email;
      persist(); flash("Dados atualizados. (Na demonstração, a senha não é guardada.)"); route();
    });
  }

  /* ---------------- Rotas ---------------- */
  function route() {
    document.onkeydown = null;
    var h = location.hash.replace(/^#/, "") || "/";
    var parts = h.split("?"), path = parts[0], params = new URLSearchParams(parts[1] || "");
    if (path === "/sair") { D.db().user = null; persist(); return go("#/entrar"); }
    if (!user()) { if (path !== "/entrar") return go("#/entrar"); return login(); }
    if (path === "/entrar") return go("#/");
    var m;
    if (path === "/novo") return editor(0);
    if ((m = path.match(/^\/editar\/(\d+)$/))) return editor(+m[1]);
    if (path === "/tags") return tagsPage();
    if (path === "/conta") return account();
    list(params);
  }
  window.addEventListener("hashchange", function (ev) {
    if (dirty && !window.confirm("Você tem mudanças não salvas neste artigo. Sair mesmo assim?")) {
      dirty = false; history.replaceState(null, "", ev.oldURL); dirty = true; return;
    }
    dirty = false; route();
  });
  route();
})();
