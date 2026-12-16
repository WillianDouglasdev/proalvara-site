/* =========================================================
   Pró Alvará — DEMONSTRAÇÃO do blog (sem servidor)
   Tudo o que for criado no painel fica salvo só neste navegador (localStorage).
   A versão de verdade (PHP + SQLite, para a Hostinger) está no resto do repositório.
   ========================================================= */
(function () {
  "use strict";
  var KEY = "proalvara-demo-blog-v1";

  function pad(n) { return (n < 10 ? "0" : "") + n; }
  function toSql(d) {
    return d.getFullYear() + "-" + pad(d.getMonth() + 1) + "-" + pad(d.getDate()) + " " + pad(d.getHours()) + ":" + pad(d.getMinutes()) + ":00";
  }
  function parse(s) { return s ? new Date(s.replace(" ", "T")) : null; }
  function now() { return toSql(new Date()); }

  function seed() {
    var s = window.PA_SEED;
    var posts = s.posts.map(function (p) {
      var d = new Date(); d.setDate(d.getDate() - p.daysAgo); d.setHours(9, 0, 0, 0);
      var when = toSql(d);
      return {
        id: p.id, title: p.title, slug: p.slug, excerpt: p.excerpt, content: p.content, cover: p.cover, cover_alt: p.cover_alt,
        status: "published", featured: p.featured, published_at: when, created_at: when, updated_at: when, tags: p.tags.slice()
      };
    });
    var data = { posts: posts, tags: s.tags.slice(), nextPost: 100, nextTag: 100, user: null };
    save(data);
    return data;
  }

  function load() {
    try {
      var raw = localStorage.getItem(KEY);
      if (raw) return JSON.parse(raw);
    } catch (e) { /* armazenamento bloqueado */ }
    return seed();
  }
  var memory = null;
  function save(data) {
    memory = data;
    try { localStorage.setItem(KEY, JSON.stringify(data)); return true; }
    catch (e) { return false; }
  }
  function db() { return memory || (memory = load()); }

  /* ---------- Textos ---------- */
  var MESES = ["janeiro", "fevereiro", "março", "abril", "maio", "junho", "julho", "agosto", "setembro", "outubro", "novembro", "dezembro"];
  function dateBr(s, long) {
    var d = parse(s); if (!d) return "";
    var m = MESES[d.getMonth()];
    return long === false ? pad(d.getDate()) + " " + m.slice(0, 3) + " " + d.getFullYear() : d.getDate() + " de " + m + " de " + d.getFullYear();
  }
  function slugify(s) {
    return (s || "").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "")
      .replace(/[^a-z0-9]+/g, "-").replace(/^-+|-+$/g, "") || "artigo";
  }
  function esc(s) {
    return String(s == null ? "" : s).replace(/[&<>"']/g, function (c) { return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]; });
  }
  function textOf(html) { var d = document.createElement("div"); d.innerHTML = html || ""; return (d.textContent || "").replace(/\s+/g, " ").trim(); }
  function minutes(html) { var w = textOf(html).split(" ").filter(Boolean).length; return Math.max(1, Math.ceil(w / 200)); }
  function excerptFrom(html, len) {
    len = len || 180; var t = textOf(html);
    if (t.length <= len) return t;
    t = t.slice(0, len); t = t.slice(0, t.lastIndexOf(" "));
    return t.replace(/[ ,.;:]+$/, "") + "…";
  }

  /* Mesma limpeza do servidor: só tags seguras no texto */
  var ALLOWED = { P: [], BR: [], STRONG: [], B: [], EM: [], I: [], U: [], S: [], H2: [], H3: [], H4: [], BLOCKQUOTE: [], UL: [], OL: [], LI: ["data-list"], A: ["href", "target", "rel"], IMG: ["src", "alt"], FIGURE: [], FIGCAPTION: [], HR: [], SPAN: [], PRE: [], CODE: [] };
  function clean(html) {
    var doc = new DOMParser().parseFromString("<div>" + (html || "") + "</div>", "text/html");
    var root = doc.body.firstChild;
    (function walk(node) {
      for (var i = node.childNodes.length - 1; i >= 0; i--) {
        var c = node.childNodes[i];
        if (c.nodeType === 8) { node.removeChild(c); continue; }
        if (c.nodeType !== 1) continue;
        var tag = c.tagName;
        if (/^(SCRIPT|STYLE|IFRAME|OBJECT|EMBED|FORM|INPUT|BUTTON|SVG|MATH)$/.test(tag)) { node.removeChild(c); continue; }
        walk(c);
        if (!ALLOWED[tag]) { while (c.firstChild) node.insertBefore(c.firstChild, c); node.removeChild(c); continue; }
        Array.prototype.slice.call(c.attributes).forEach(function (a) {
          var n = a.name.toLowerCase();
          if (ALLOWED[tag].indexOf(n) < 0) { c.removeAttribute(a.name); return; }
          if ((n === "href" || n === "src") && !/^(https?:\/\/|\/|#|mailto:|tel:|data:image\/)/i.test(a.value.trim())) c.removeAttribute(a.name);
        });
        if (tag === "A" && /^https?:\/\//i.test(c.getAttribute("href") || "")) { c.setAttribute("target", "_blank"); c.setAttribute("rel", "noopener"); }
        if (tag === "IMG") c.setAttribute("loading", "lazy");
        if (tag === "SPAN" && !c.hasChildNodes()) { node.removeChild(c); continue; }
        if (tag === "OL") {
          var lis = c.querySelectorAll("li"), b = 0;
          lis.forEach(function (li) { if (li.getAttribute("data-list") === "bullet") b++; });
          if (lis.length && b === lis.length) {
            var ul = doc.createElement("ul");
            while (c.firstChild) ul.appendChild(c.firstChild);
            node.replaceChild(ul, c);
          }
        }
      }
    })(root);
    return root.innerHTML.replace(/(<p><br><\/p>\s*)+$/, "").trim();
  }

  /* ---------- Consultas ---------- */
  function tagById(id) { return db().tags.filter(function (t) { return t.id === id; })[0]; }
  function tagBySlug(slug) { return db().tags.filter(function (t) { return t.slug === slug; })[0]; }
  function isLive(p) { return p.status === "published" && p.published_at && p.published_at <= now(); }
  function hydrate(p) {
    var o = Object.assign({}, p);
    o.tagList = p.tags.map(tagById).filter(Boolean).sort(function (a, b) { return a.name.localeCompare(b.name); });
    o.minutes = minutes(p.content);
    o.url = "/blog/" + p.slug;
    o.summary = p.excerpt || excerptFrom(p.content);
    o.coverUrl = p.cover || "/assets/img/dona-documentos.webp";
    return o;
  }
  function byDateDesc(a, b) { return (b.published_at || "").localeCompare(a.published_at || ""); }
  function published() { return db().posts.filter(isLive).sort(byDateDesc).map(hydrate); }

  function homePosts() {
    var list = published();
    if (!list.length) return { featured: null, recent: [] };
    var f = list.filter(function (p) { return p.featured; })[0] || list[0];
    return { featured: f, recent: list.filter(function (p) { return p.id !== f.id; }).slice(0, 2) };
  }
  function findPost(slug) { var p = db().posts.filter(function (x) { return x.slug === slug; })[0]; return p && isLive(p) ? hydrate(p) : null; }
  function related(post, n) {
    var list = published().filter(function (p) { return p.id !== post.id; });
    list.forEach(function (p) { p._s = p.tags.filter(function (t) { return post.tags.indexOf(t) >= 0; }).length; });
    return list.sort(function (a, b) { return b._s - a._s || byDateDesc(a, b); }).slice(0, n || 3);
  }
  function publicTags() {
    var live = published();
    return db().tags.map(function (t) {
      return Object.assign({ total: live.filter(function (p) { return p.tags.indexOf(t.id) >= 0; }).length }, t);
    }).filter(function (t) { return t.total; }).sort(function (a, b) { return b.total - a.total || a.name.localeCompare(b.name); });
  }

  /* ---------- Escrita (painel) ---------- */
  function uniqueSlug(slug, ignoreId) {
    var base = slug, i = 2;
    while (db().posts.some(function (p) { return p.slug === slug && p.id !== ignoreId; })) slug = base + "-" + i++;
    return slug;
  }
  function ensureTags(names) {
    var d = db(), ids = [];
    names.forEach(function (n) {
      n = n.trim().replace(/\s+/g, " ").slice(0, 40); if (!n) return;
      var t = tagBySlug(slugify(n));
      if (!t) { t = { id: d.nextTag++, name: n, slug: slugify(n) }; d.tags.push(t); }
      ids.push(t.id);
    });
    return ids;
  }
  function setFeatured(id) { db().posts.forEach(function (p) { p.featured = p.id === id ? 1 : 0; }); }

  window.PA_DEMO = {
    db: db, save: function () { return save(db()); }, reset: function () { try { localStorage.removeItem(KEY); } catch (e) {} memory = null; return seed(); },
    now: now, toSql: toSql, parse: parse, dateBr: dateBr, slugify: slugify, esc: esc, clean: clean, minutes: minutes, excerptFrom: excerptFrom,
    tagById: tagById, tagBySlug: tagBySlug, isLive: isLive, hydrate: hydrate, published: published, homePosts: homePosts,
    findPost: findPost, related: related, publicTags: publicTags, uniqueSlug: uniqueSlug, ensureTags: ensureTags, setFeatured: setFeatured
  };
})();
