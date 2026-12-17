# Tema WordPress — Grupo de Cromatografia (UFC)

Tema customizado para o site do **Grupo de Cromatografia da Universidade Federal do Ceará (UFC)** e seus seis laboratórios: **LabPOA**, **LabCroma**, **LAT**, **Lanagua**, **LabItech** e **LTA**.

## Estrutura do Tema

```text
.
├── assets/
│   ├── css/                # style.css (layout/responsividade) e temas.css (paletas por lab)
│   ├── img/                # Imagens de marca (SVGs), laboratórios, livros, ícones e membros
│   └── js/                 # script.js (carrosséis Swiper da Home) e script-menu.js (menu/filtro/timeline)
├── inc/
│   ├── cpt-membros.php     # CPT Membros + taxonomia Cargos + metabox
│   └── cpt-conteudo.php    # CPTs Livros, Publicações, Equipamentos + taxonomia Laboratórios
├── template-parts/
│   ├── lab-page.php        # Layout compartilhado das 6 páginas de laboratórios
│   └── section-coordenacao.php
├── functions.php           # Enqueue condicional, cache busting e helpers de contexto
├── header.php / footer.php # Cabeçalho/rodapé adaptativos por laboratório
├── front-page.php          # Landing page principal
├── page-*.php              # Templates específicos (croma, labpoa, lat, lanagua, labitech, lta, noticias, publicacoes, equipe)
├── single.php              # Post individual de notícia
├── page.php / 404.php / index.php
└── tools/                  # Scripts auxiliares de migração/importação (bloqueados via .htaccess)
```

## Configuração no WordPress

1. **Instalação do tema:** copie a pasta do tema para `wp-content/themes/grupo-de-cromatografia-wordpress` e ative-o em **Aparência → Temas**.
2. **Páginas obrigatórias (com slugs exatos):** crie em **Páginas → Adicionar Nova**:
   - `inicio` (configure em **Configurações → Leitura → Uma página estática → Página inicial**)
   - `croma` (LabCroma — tema laranja)
   - `labpoa` (LabPOA — tema azul escuro)
   - `lat` (LAT — tema vermelho)
   - `lanagua` (Lanagua — tema azul claro)
   - `labitech` (LabItech — tema verde)
   - `lta` (LTA — tema teal/azul-petróleo)
   - `noticias` (listagem com filtro por ano)
   - `publicacoes` (listagem completa de publicações com filtro por laboratório, ano e busca)
   - `equipe` (listagem dinâmica de membros por cargo)
3. **Links permanentes:** em **Configurações → Links permanentes**, selecione **Nome do post** (`/%postname%/`).
4. **Gerenciamento pelo painel WordPress (sem editar código):**
   - **Membros:** menu **Membros** (foto destacada, descrição, Lattes/ORCID/ResearchGate e taxonomia **Cargos**).
   - **Livros:** menu **Livros** (capa em Imagem destacada, link de download, ano e ordem no carrossel da Home).
   - **Publicações:** menu **Publicações** (título, ano, tipo, link DOI/Repositório e taxonomia **Laboratórios** — marque *Geral (Página Inicial)* e/ou os laboratórios desejados).
   - **Equipamentos:** menu **Equipamentos** (nome, foto em Imagem destacada, descrição técnica e taxonomia **Laboratórios**).
   - *Fallback automático:* enquanto um módulo ou laboratório não tiver itens cadastrados no banco, o tema exibe automaticamente os dados padrão definidos nos templates para que o site nunca fique vazio.
5. **Menu Principal (opcional):** o tema registra a localização `Menu Principal` (`primary`). Caso nenhum menu seja atribuído em **Aparência → Menus**, o menu padrão do grupo é exibido automaticamente.

## Notas de Produção

- A pasta `tools/` contém scripts legados e um arquivo XML de exportação de referência; ela inclui `tools/.htaccess` bloqueando acesso HTTP em servidores Apache, mas recomenda-se **não incluí-la no pacote de produção** (especialmente em servidores Nginx).
- Os assets utilizam versionamento automático via `filemtime()` para invalidar o cache do navegador após atualizações.
