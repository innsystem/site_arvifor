# Etapas de implementação — frente visual ARVIFOR

Plano de execução de `docs/instrucoes-layout.md`. Cada etapa fecha sozinha. A seguinte só começa depois que o aceite desta estiver conferido no navegador.

Conteúdo oficial: `docs/empresa/`. A view não inventa frase, número, cliente, horário nem rede social. O texto fica escrito na própria página.

## Como as páginas se organizam

A raiz já é o site. Não existe URL provisória nem página de manutenção no caminho do visitante.

```
resources/views/site/base.blade.php
resources/views/site/pages/home.blade.php
resources/views/site/pages/sobre.blade.php
resources/views/site/pages/servicos.blade.php
resources/views/site/pages/servico.blade.php
resources/views/site/pages/solucao.blade.php
resources/views/site/pages/projetos.blade.php
resources/views/site/pages/contato.blade.php

resources/views/admin/base.blade.php
```

A página estende a base:

```blade
@extends('site.base')

@section('title', '...')

@section('content')
@endsection
```

`site/base.blade.php` leva a barra, o menu, o rodapé, o WhatsApp e o `@yield('content')`. Cada página em `site/pages/` só traz o miolo.

## CSS e JS separados

O Bootstrap é a base visual dos dois lados. O ajuste da marca fica num arquivo próprio, para o site não herdar o visual do admin e o contrário.

```
resources/css/site/custom_template.css
resources/js/site/custom_template.js

resources/css/admin/custom_template.css
resources/js/admin/custom_template.js
```

O Bootstrap é dependência npm e entra no `custom_template.css` de cada lado. A view carrega o par certo com `@vite`. O CSS do site não entra na base do admin, e o do admin não entra na base do site.

As cores da marca são variáveis no topo de cada `custom_template.css`. O que for espaçamento, tipo, botão e faixa institucional entra nesse arquivo, não em estilo espalhado na view.

Na publicação, `npm run build` gera o manifest que o `@vite` usa. A frente não usa Tailwind.

## Regra de avanço

1. Uma etapa por vez. O que está em "Não entra" fica para a etapa indicada.
2. Página nova só nasce em `site/pages/`, estendendo `site.base`.
3. `/` passa a ser a home na etapa 2. A view de manutenção sai da rota nesse momento.
4. Cada etapa ganha um teste de feature: a URL responde 200 e mostra o texto-chave. A partir da etapa 2, o teste da manutenção deixa de valer para `/`.
5. Conferência no navegador, desktop e celular, antes de marcar a etapa como feita.
6. Admin, banco de conteúdo, upload e e-mail não entram. Na etapa 1 só existem os arquivos vazios de CSS e JS do admin e a base Blade, para o padrão ficar definido.

## Visão das etapas

| Etapa | Entrega | URL |
| --- | --- | --- |
| 1 | Bootstrap local e `custom_template.css` / `.js` do site e do admin | — |
| 2 | Base do site e home no lugar da manutenção | `/` |
| 3 | Sobre | `/sobre` |
| 4 | Listagem e cinco serviços | `/servicos` e `/servicos/{slug}` |
| 5 | Terceirização e fabricação sob medida | `/solucoes/...` |
| 6 | Projetos | `/projetos` |
| 7 | Contato abrindo o WhatsApp | `/contato` |
| 8 | SEO, ALT e revisão mobile | todas |

---

## Etapa 1 — Arquivos de estilo

**Objetivo.** Ter o Bootstrap e o visual próprio separados, antes de qualquer página.

**Entra**

- Bootstrap 5 instalado por npm e importado no CSS de cada lado.
- `resources/css/site/custom_template.css` com as variáveis: azul `#102B50`, laranja `#F36C16`, grafite `#454747`, prata `#C7C9C7`, fundo `#F4F6F8`, branco, azul fechado do rodapé.
- Barlow e Barlow Condensed carregadas pela base, declaradas nesse CSS.
- `resources/js/site/custom_template.js` com o JavaScript do Bootstrap.
- Os mesmos dois arquivos em `resources/css/admin` e `resources/js/admin`, com variáveis próprias do painel, sem página ainda.
- `resources/views/admin/base.blade.php` apontando para o CSS e o JS do admin.
- Cópia das imagens de `docs/` para `public/images/`.

**Não entra.** Home, menu preenchido, troca da rota `/`.

**Aceite**

- [ ] Os quatro arquivos `custom_template` existem.
- [ ] O CSS do site não é referenciado pela base do admin, e o do admin não entra na base do site.
- [ ] `/` ainda é a manutenção, até a etapa 2.
- [ ] As seis imagens abrem por `public/images/`.

---

## Etapa 2 — Base e home em `/`

**Objetivo.** Quem abre o domínio vê a home, dentro da casca do site.

**Entra**

- `resources/views/site/base.blade.php` com barra, navegação, rodapé, WhatsApp flutuante, `@yield('content')`, `@yield('title')`.
- `resources/views/site/pages/home.blade.php` com `@extends('site.base')`.
- Rota `/` apontando para essa home. A manutenção sai da rota.
- Os sete blocos, nesta ordem: banner, duas frentes, serviços, sobre, diferenciais, processos em imagem, chamada de orçamento.
- Textos hardcoded iguais aos de `docs/instrucoes-layout.md`.
- Menu: Início, Sobre, Serviços, Soluções, Processos, Contato, botão Solicitar orçamento. Links das páginas ainda não feitas apontam para a âncora da home ou ficam sem destino até a etapa daquela página. Preferência: o link já nasce com a URL final, e a página correspondente chega na etapa dela.

**Não entra.** Views das páginas internas. Formulário. Carrossel.

**Aceite**

- [ ] `/` mostra a home, não "Site em Construção".
- [ ] O HTML da home estende `site.base` e não repete barra, menu nem rodapé.
- [ ] O título do banner é "Precisão, tecnologia e qualidade em transformação de metais."
- [ ] As duas frentes, os cinco serviços e os quatro diferenciais aparecem na ordem da especificação.
- [ ] O bloco Sobre não diz que a ARVIFOR está há muitos anos no mercado.
- [ ] A grade de fotos fala de processo, não de cliente.
- [ ] O botão de WhatsApp fica no canto inferior esquerdo, com borda pulsante, e o pulso respeita movimento reduzido.
- [ ] Não há rede social, política nem termos.

---

## Etapa 3 — Sobre

**Objetivo.** `/sobre` com o texto integral.

**Entra.** `site/pages/sobre.blade.php`. Os quatro parágrafos de `docs/empresa/04-sobre-a-empresa.md`, o fecho "ARVIFOR. Experiência que transforma, precisão que constrói." e links para as duas frentes.

**Não entra.** História extra, linha do tempo, equipe, números.

**Aceite**

- [ ] A página estende `site.base`.
- [ ] O item Sobre fica ativo no menu.
- [ ] O texto é o da empresa, parágrafo por parágrafo.

---

## Etapa 4 — Serviços

**Objetivo.** Listagem e uma página por processo.

**Entra**

- `site/pages/servicos.blade.php` em `/servicos`.
- `site/pages/servico.blade.php` em `/servicos/{slug}`, com o miolo escolhido pelo slug. Um template só, texto hardcoded num array da rota ou num `@switch` da view. Sem model.
- Slugs: `corte-a-laser`, `solda-a-laser`, `corte-e-dobra`, `polimento`, `pintura-eletrostatica`.
- Cada página: nome, texto completo, imagem, ALT, links das duas frentes e botão de orçamento.
- Slug desconhecido responde 404.

**Não entra.** Uma view copiada para cada serviço. Tabela técnica inventada.

**Aceite**

- [ ] Os cinco textos completos aparecem na página do serviço.
- [ ] A home e a listagem mostram os mesmos cinco nomes, na mesma ordem.
- [ ] Slug inválido responde 404.

---

## Etapa 5 — Soluções

**Objetivo.** As duas formas de contratar em páginas próprias.

**Entra.** `site/pages/solucao.blade.php` (ou duas views, se o miolo ficar mais claro separado) em:

- `/solucoes/terceirizacao-industrial`
- `/solucoes/fabricacao-sob-medida`

Terceirização lista os cinco processos com link. Fabricação lista desenho técnico, peça sob medida, transformação e acabamento, componentes e conjuntos. As duas fecham com o botão de orçamento.

**Não entra.** Terceira modalidade. Tabela de segmentos.

**Aceite**

- [ ] As duas URLs abrem dentro da base.
- [ ] Os cartões da home apontam para elas.

---

## Etapa 6 — Projetos

**Objetivo.** `/projetos` com as cinco fotos maiores.

**Entra.** `site/pages/projetos.blade.php`. Nome, a linha do que a foto mostra, link para o serviço, lightbox em `custom_template.js` e a nota de imagem de referência.

**Não entra.** Nome de cliente, data, categoria de projeto.

**Aceite**

- [ ] As cinco fotos abrem ampliadas.
- [ ] Nenhuma legenda apresenta a foto como trabalho de um cliente.
- [ ] Menu Projetos e o botão Ver projetos da home chegam nesta página.

---

## Etapa 7 — Contato

**Objetivo.** `/contato` utilizável sem banco.

**Entra.** `site/pages/contato.blade.php`. Dados clicáveis, link do Maps e formulário com nome, empresa, telefone, e-mail, interesse e mensagem. O interesse lista os cinco serviços, as duas frentes e "outro". `custom_template.js` valida o vazio e abre o WhatsApp com o texto. Nada é gravado.

**Não entra.** Migration, e-mail, SweetAlert, status de atendimento.

**Aceite**

- [ ] Campo obrigatório vazio não abre o WhatsApp.
- [ ] Envio completo abre `wa.me/5511910473456` com nome, empresa, telefone, e-mail, interesse e mensagem.
- [ ] Recarregar não cria registro.

---

## Etapa 8 — Revisão

**Objetivo.** Fechar SEO e responsivo sem página nova.

**Entra.** `title` e meta description em cada view, `lang="pt-BR"`, Open Graph, ALT em toda imagem, passagem desktop e celular. Ajuste fino só em `custom_template.css` e `custom_template.js`.

**Não entra.** Sitemap, Analytics, página nova, painel.

**Aceite**

- [ ] Cada URL tem title próprio, conforme a especificação.
- [ ] Nenhuma imagem fica sem ALT.
- [ ] No celular, o banner continua legível e os cartões ficam em uma coluna.
- [ ] Não aparece texto de outro site, link externo de imagem, rede social nem "projetos realizados".

## Fora de todas as etapas

Login, CRUD, banners editáveis, upload, gravação de lead, e-mail, permissões e Analytics. A base do admin e os arquivos `resources/css/admin/custom_template.css` e `resources/js/admin/custom_template.js` ficam criados na etapa 1 para o painel entrar depois sem misturar o CSS do site.
