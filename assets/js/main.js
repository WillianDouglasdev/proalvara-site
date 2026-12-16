/* Pró Alvará — interações leves (sem bibliotecas) */
(function () {
  "use strict";
  var doc = document.documentElement;
  var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* Cabeçalho muda ao rolar */
  var header = document.querySelector(".header");
  function onScroll() { header.classList.toggle("is-scrolled", window.scrollY > 30); }
  onScroll();
  window.addEventListener("scroll", onScroll, { passive: true });

  /* Menu mobile */
  var burger = document.querySelector(".burger");
  var nav = document.querySelector(".nav");
  function closeMenu() {
    nav.classList.remove("is-open");
    burger.setAttribute("aria-expanded", "false");
    burger.setAttribute("aria-label", "Abrir menu");
    document.body.style.overflow = "";
    document.body.classList.remove("menu-open");
  }
  burger.addEventListener("click", function () {
    var open = !nav.classList.contains("is-open");
    nav.classList.toggle("is-open", open);
    burger.setAttribute("aria-expanded", String(open));
    burger.setAttribute("aria-label", open ? "Fechar menu" : "Abrir menu");
    document.body.style.overflow = open ? "hidden" : "";
    document.body.classList.toggle("menu-open", open);
  });
  nav.querySelectorAll("a").forEach(function (a) { a.addEventListener("click", closeMenu); });
  document.addEventListener("keydown", function (e) { if (e.key === "Escape") closeMenu(); });

  /* Animação de entrada + contadores */
  function countUp(el) {
    var to = +el.dataset.to, start = null, dur = 1600;
    if (reduce) { el.textContent = to; return; }
    function step(t) {
      if (!start) start = t;
      var p = Math.min((t - start) / dur, 1);
      el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3)));
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }

  if ("IntersectionObserver" in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        en.target.classList.add("is-in");
        en.target.querySelectorAll(".count").forEach(countUp);
        io.unobserve(en.target);
      });
    }, { threshold: 0.15, rootMargin: "0px 0px -40px 0px" });
    document.querySelectorAll(".reveal").forEach(function (el) { io.observe(el); });
  } else {
    doc.classList.add("no-js");
    document.querySelectorAll(".count").forEach(function (el) { el.textContent = el.dataset.to; });
  }

  /* Menu: destaca a seção visível */
  var links = document.querySelectorAll(".nav__list a");
  if ("IntersectionObserver" in window) {
    var spy = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        links.forEach(function (l) { l.classList.toggle("is-active", l.getAttribute("href") === "#" + en.target.id); });
      });
    }, { rootMargin: "-45% 0px -50% 0px" });
    links.forEach(function (l) {
      var href = l.getAttribute("href");
      if (href.charAt(0) !== "#") return; // links para outras páginas (ex.: Blog)
      var s = document.querySelector(href);
      if (s) spy.observe(s);
    });
  }

  /* Marquee de clientes: duplica a faixa para rolar sem fim */
  var track = document.querySelector(".marquee__track");
  if (track) {
    Array.prototype.slice.call(track.children).forEach(function (img) {
      var c = img.cloneNode(true); c.alt = ""; c.setAttribute("aria-hidden", "true"); track.appendChild(c);
    });
  }

  /* Parallax suave na foto do hero (só desktop) */
  var heroImg = document.querySelector(".arch img");
  if (heroImg && !reduce && window.matchMedia("(min-width: 921px)").matches) {
    var ticking = false;
    window.addEventListener("scroll", function () {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(function () {
        var y = Math.min(window.scrollY, 800);
        heroImg.style.transform = "scale(1.06) translateY(" + (y * 0.06) + "px)";
        ticking = false;
      });
    }, { passive: true });
  }

  /* Depoimentos: setas + troca automática */
  var slider = document.querySelector(".slider");
  if (slider) {
    var move = function (dir) {
      var card = slider.querySelector(".quote");
      var w = card.getBoundingClientRect().width + 22;
      var max = slider.scrollWidth - slider.clientWidth - 4;
      if (dir > 0 && slider.scrollLeft >= max) slider.scrollTo({ left: 0 });
      else slider.scrollBy({ left: dir * w });
    };
    document.querySelectorAll(".slider-btn").forEach(function (b) {
      b.addEventListener("click", function () { move(+b.dataset.dir); });
    });
    if (!reduce) {
      var timer = setInterval(function () { move(1); }, 6000);
      ["pointerdown", "focusin", "mouseenter"].forEach(function (ev) {
        slider.addEventListener(ev, function () { clearInterval(timer); }, { once: true });
      });
    }
  }

  /* FAQ: abre uma pergunta por vez */
  var details = document.querySelectorAll(".faq details");
  details.forEach(function (d) {
    d.addEventListener("toggle", function () {
      if (d.open) details.forEach(function (o) { if (o !== d) o.open = false; });
    });
  });

  /* WhatsApp: mostra o balão uma vez, depois de alguns segundos */
  var wa = document.querySelector(".wa-float");
  if (wa) {
    setTimeout(function () { wa.classList.add("show-tip"); }, 4000);
    setTimeout(function () { wa.classList.remove("show-tip"); }, 9000);
  }

  /* Blog: botão "copiar link" do artigo */
  document.querySelectorAll(".js-copy").forEach(function (b) {
    b.addEventListener("click", function () {
      var done = function () { b.classList.add("is-copied"); setTimeout(function () { b.classList.remove("is-copied"); }, 2000); };
      if (navigator.clipboard) navigator.clipboard.writeText(b.dataset.url).then(done);
      else { window.prompt("Copie o link:", b.dataset.url); }
    });
  });

  var ano = document.getElementById("ano");
  if (ano) ano.textContent = new Date().getFullYear();
})();
