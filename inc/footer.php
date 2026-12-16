<?php
$onHome = $onHome ?? false;
$h = $onHome ? '' : url('/');
?>
<!-- ===================== RODAPÉ ===================== -->
<footer class="footer">
  <div class="container footer__grid">
    <div>
      <img src="<?= url('/assets/img/logo-w.png') ?>" alt="Pró Alvará" width="185" height="26">
      <p>Consultoria sanitária especializada para clínicas, consultórios e estabelecimentos de saúde e estética.</p>
    </div>
    <div>
      <h4>Navegação</h4>
      <ul>
        <li><a href="<?= $h ?>#sobre">Sobre</a></li>
        <li><a href="<?= $h ?>#servicos">Serviços</a></li>
        <li><a href="<?= $h ?>#consultoria">Consultoria</a></li>
        <li><a href="<?= $h ?>#faq">Dúvidas</a></li>
        <li><a href="<?= url('/blog/') ?>">Blog</a></li>
      </ul>
    </div>
    <div>
      <h4>Contato</h4>
      <ul>
        <li><a href="tel:+5531988760149"><svg><use href="#i-phone"/></svg> (31) 98876-0149</a></li>
        <li><a href="https://www.instagram.com/proalvaraconsultoriasanitaria/" target="_blank" rel="noopener"><svg><use href="#i-insta"/></svg> @proalvaraconsultoriasanitaria</a></li>
      </ul>
    </div>
  </div>
  <div class="container footer__bottom">
    <p>© <span id="ano"><?= date('Y') ?></span> Pró Alvará Consultoria Sanitária. Todos os direitos reservados.</p>
  </div>
</footer>

<!-- Botão flutuante do WhatsApp -->
<a class="wa-float" href="https://api.whatsapp.com/send?phone=5531988760149&amp;text=Ol%C3%A1!%20Vim%20pelo%20site%20da%20Pr%C3%B3%20Alvar%C3%A1." target="_blank" rel="noopener" aria-label="Falar com a Pró Alvará no WhatsApp">
  <svg><use href="#i-wa"/></svg>
  <span class="wa-float__tip">Fale com a gente</span>
</a>

<script src="<?= url('/assets/js/main.js') ?>" defer></script>
