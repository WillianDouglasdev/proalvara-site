/* Painel do blog — interações */
(function () {
  "use strict";

  /* Confirmação antes de excluir */
  document.querySelectorAll("form[data-confirm]").forEach(function (f) {
    f.addEventListener("submit", function (e) {
      if (!window.confirm(f.dataset.confirm)) e.preventDefault();
    });
  });

  /* Menu lateral no celular */
  var burger = document.querySelector(".adm-burger");
  if (burger) {
    burger.addEventListener("click", function () {
      var open = document.body.classList.toggle("adm-menu-open");
      burger.setAttribute("aria-expanded", String(open));
    });
  }

  /* Some a mensagem de sucesso depois de um tempo */
  var flash = document.querySelector(".adm-flash--ok");
  if (flash) setTimeout(function () { flash.classList.add("is-hidden"); }, 5000);

  /* Contador de caracteres */
  document.querySelectorAll("[data-count]").forEach(function (el) {
    var out = el.parentNode.querySelector(".fld__count");
    var max = +el.getAttribute("maxlength");
    function upd() { if (out) out.textContent = el.value.length + " / " + max; }
    el.addEventListener("input", upd); upd();
  });

  /* ---------------- Editor de artigo ---------------- */
  var form = document.getElementById("post-form");
  if (!form) return;

  // Endereço do artigo gerado a partir do título (até a pessoa mexer nele)
  var title = document.getElementById("titulo");
  var slug = document.getElementById("slug");
  function slugify(s) {
    return s.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "")
      .replace(/[^a-z0-9]+/g, "-").replace(/^-+|-+$/g, "").slice(0, 90);
  }
  title.addEventListener("input", function () { if (slug.dataset.auto === "1") slug.value = slugify(title.value); });
  slug.addEventListener("input", function () { slug.dataset.auto = slug.value ? "0" : "1"; });
  slug.addEventListener("blur", function () { slug.value = slugify(slug.value); });

  // Prévia da capa
  var coverInput = document.getElementById("cover-input");
  var coverPrev = document.getElementById("cover-preview");
  coverInput.addEventListener("change", function () {
    var f = coverInput.files[0];
    if (!f) return;
    coverPrev.src = URL.createObjectURL(f);
    coverPrev.closest(".cover-drop").classList.add("has-img");
  });

  // Editor de texto (Quill)
  var hidden = document.getElementById("conteudo");
  var quill = new window.Quill("#quill", {
    theme: "snow",
    placeholder: "Comece a escrever aqui...",
    modules: {
      toolbar: {
        container: [
          [{ header: [2, 3, false] }],
          ["bold", "italic", "underline"],
          [{ list: "ordered" }, { list: "bullet" }],
          ["blockquote", "link", "image"],
          ["clean"]
        ],
        handlers: { image: uploadImage }
      }
    }
  });
  // Textos dos botões em português (aparecem ao passar o mouse)
  var tips = {
    ".ql-bold": "Negrito", ".ql-italic": "Itálico", ".ql-underline": "Sublinhado",
    ".ql-list[value=ordered]": "Lista numerada", ".ql-list[value=bullet]": "Lista com marcadores",
    ".ql-blockquote": "Citação em destaque", ".ql-link": "Inserir link", ".ql-image": "Inserir imagem",
    ".ql-clean": "Limpar formatação", ".ql-header": "Título / Subtítulo"
  };
  Object.keys(tips).forEach(function (sel) {
    document.querySelectorAll(".ql-toolbar " + sel).forEach(function (b) { b.title = tips[sel]; b.setAttribute("aria-label", tips[sel]); });
  });

  function uploadImage() {
    var input = document.createElement("input");
    input.type = "file";
    input.accept = "image/jpeg,image/png,image/webp,image/gif";
    input.onchange = function () {
      var file = input.files[0];
      if (!file) return;
      var data = new FormData();
      data.append("imagem", file);
      data.append("csrf", window.PA.csrf);
      var range = quill.getSelection(true);
      quill.insertText(range.index, "Enviando imagem...", { italic: true });
      fetch(window.PA.uploadUrl, { method: "POST", body: data, credentials: "same-origin" })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          quill.deleteText(range.index, "Enviando imagem...".length);
          if (res.url) {
            quill.insertEmbed(range.index, "image", res.url, "user");
            quill.setSelection(range.index + 1);
          } else {
            window.alert(res.error || "Não foi possível enviar a imagem.");
          }
        })
        .catch(function () {
          quill.deleteText(range.index, "Enviando imagem...".length);
          window.alert("Não foi possível enviar a imagem. Confira a internet e tente de novo.");
        });
    };
    input.click();
  }

  // Avisa se sair sem salvar
  var dirty = false;
  quill.on("text-change", function () { dirty = true; });
  form.addEventListener("input", function () { dirty = true; });
  window.addEventListener("beforeunload", function (e) { if (dirty) { e.preventDefault(); e.returnValue = ""; } });

  form.addEventListener("submit", function (e) {
    var html = quill.root.innerHTML;
    hidden.value = quill.getText().trim() === "" && !quill.root.querySelector("img") ? "" : html;
    var action = e.submitter && e.submitter.value;
    if (action !== "previa") dirty = false;
    if (!title.value.trim()) {
      e.preventDefault();
      title.focus();
      title.classList.add("is-error");
      setTimeout(function () { title.classList.remove("is-error"); }, 1500);
    }
  });

  // Ctrl+S salva rascunho / atualiza
  document.addEventListener("keydown", function (e) {
    if ((e.ctrlKey || e.metaKey) && e.key === "s") {
      e.preventDefault();
      var btn = form.querySelector('button[value="rascunho"]');
      var live = form.querySelector('button[value="publicar"]');
      (live && /Atualizar/.test(live.textContent) ? live : btn).click();
    }
  });
})();
