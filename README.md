# Pró Alvará — Site + Blog

Site da consultoria sanitária Pró Alvará, com blog e painel para escrever os artigos.

Feito em **PHP + SQLite** (sem framework, sem banco para configurar). Roda em qualquer plano de hospedagem compartilhada da **Hostinger**.

## Estrutura
- `index.php` — página inicial (o mesmo design de antes). A seção **Blog** mostra 1 artigo em destaque + 2 recentes e só aparece quando existe artigo publicado.
- `blog/` — lista de todos os artigos (`/blog/`), com filtro por tag, busca e paginação. Cada artigo fica em `/blog/nome-do-artigo`.
- `admin/` — painel do blog: criar, editar, pré-visualizar, agendar, excluir, escolher o destaque da home e gerenciar tags.
- `inc/` — partes compartilhadas (cabeçalho, rodapé, banco de dados, login). Bloqueada para o navegador.
- `data/` — onde fica o banco do blog (`blog.sqlite`). Bloqueada para o navegador. **Não vai para o GitHub.**
- `uploads/blog/` — imagens enviadas pelo painel. **Não vão para o GitHub.**
- `config.php` — endereço do site, WhatsApp, artigos por página.
- `assets/` — CSS, JS e imagens do site.

## Publicar na Hostinger
1. No hPanel, abra **Arquivos → Gerenciador de arquivos** e envie todo o conteúdo do repositório para `public_html` (inclusive o `.htaccess`, que é um arquivo oculto).
2. Confira em **Avançado → Configuração do PHP** que a versão é 8.1 ou mais nova (as extensões `pdo_sqlite` e `gd` já vêm ativadas).
3. Ajuste `site_url` em `config.php` para o domínio final.
4. Acesse `seudominio.com.br/admin` **logo depois de enviar** e crie a conta (nome, e-mail e senha). Esse cadastro só funciona uma vez: depois disso a página leva para o login.
5. Ative o SSL grátis no hPanel e descomente as duas linhas de HTTPS no `.htaccess`.

**Backup:** o blog inteiro (textos, tags e conta) está no arquivo `data/blog.sqlite`, e as imagens em `uploads/blog/`. Baixar essas duas pastas de vez em quando é suficiente. Os backups automáticos da Hostinger também cobrem as duas.

**Ao atualizar o site** depois, envie os arquivos novos sem apagar `data/` e `uploads/`.

## Testar no computador
```bash
php tools/seed-demo.php            # opcional: cria 4 artigos de exemplo
php -S localhost:8000 router.php   # abra http://localhost:8000
```
O `router.php` só imita o `.htaccess` para testes locais.

## Pendências antes de publicar
- [ ] Trocar os **depoimentos provisórios** (nomes fictícios) por depoimentos reais
- [ ] Confirmar o domínio (hoje `www.proalvara.com.br` está como provisório em `config.php`, `index.php` e `robots.txt`)
- [ ] Confirmar nome da responsável técnica e região de atendimento
- [ ] Usar o logo em SVG/alta resolução, se existir

## Demonstração na Vercel (sem servidor)
Para mostrar o blog antes de subir na Hostinger, existe uma versão de demonstração estática em `demo/`.
Ela usa o mesmo visual e as mesmas telas, mas o painel salva tudo **só no navegador de quem está testando** (localStorage). Nada vai para um servidor.

- A Vercel monta a demonstração sozinha pelo `vercel.json` (roda `tools/build-demo.sh` e publica a pasta `demo-dist/`).
- O painel da demonstração fica em `/admin` e aceita qualquer e-mail e senha.
- Na Hostinger, as pastas `demo/`, `demo-dist/` e o `vercel.json` ficam bloqueados pelo `.htaccess` (pode até não enviar).
