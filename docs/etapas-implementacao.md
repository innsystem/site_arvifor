# Etapas de implementação — frente visual ARVIFOR

Plano de execução de `docs/instrucoes-layout.md`. Cada etapa fecha sozinha. A seguinte só começa depois que o aceite desta estiver conferido no navegador.

Conteúdo oficial: `docs/empresa/`. A view não inventa frase, número, cliente, horário nem rede social.

## Regra de avanço

1. Uma etapa por vez. O que está na coluna "Não entra" fica para a etapa indicada.
2. Texto, telefone, endereço e lista de serviços vêm de `config/site.php`, preenchido na etapa 1. As views só leem essa config.
3. A URL `/` continua a página de manutenção até a etapa 10. Um `git pull` no meio do trabalho não tira do ar o que já está publicado.
4. A home nova fica em `/inicio` durante a construção. Links usam o nome da rota `site.home`, para a troca de `/inicio` por `/` ser uma alteração só.
5. As outras URLs já nascem as finais da especificação (`/sobre`, `/servicos/...`, `/solucoes/...`, `/processos`, `/contato`).
6. Cada etapa ganha um teste de feature estreito: a página responde 200 e mostra o texto-chave daquela entrega. O teste da manutenção em `/` permanece verde até a etapa 10.
7. Conferência visual no navegador, desktop e celular, antes de marcar a etapa como feita. Teste verde não substitui olhar a página.
8. Admin, banco de conteúdo, upload e e-mail não entram em nenhuma destas etapas.

## Visão das etapas

| Etapa | Entrega | Depende de |
| --- | --- | --- |
| 1 | Base: cores, tipo, imagens e `config/site.php` | — |
| 2 | Casca: barra, menu, rodapé e WhatsApp | 1 |
| 3 | Home em `/inicio` | 2 |
| 4 | Sobre | 2 |
| 5 | Serviços: listagem e cinco páginas | 2 |
| 6 | Terceirização e fabricação sob medida | 2 |
| 7 | Processos | 2 |
| 8 | Contato com abertura do WhatsApp | 2 |
| 9 | SEO, ALT e passagem mobile de todas as páginas | 3 a 8 |
| 10 | Publicação: `/` deixa de ser a manutenção | 9 e pedido explícito |

---

## Etapa 1 — Base

**Objetivo.** Deixar cor, tipo, arquivo de imagem e texto prontos para as páginas só montarem o layout.

**Entra**

- Tokens no `@theme` de `resources/css/app.css`: azul `#102B50`, laranja `#F36C16`, grafite `#454747`, prata `#C7C9C7`, fundo `#F4F6F8`, branco, e o azul fechado do rodapé.
- Barlow e Barlow Condensed como fontes da frente.
- Cópia das imagens de `docs/` para `public/images/` com nome estável (logo, corte a laser, solda a laser, corte e dobra, polimento, pintura eletrostática).
- `config/site.php` com contato, mensagem de WhatsApp, serviços (nome, slug, chamada, texto completo, imagem, ALT), duas frentes, diferenciais, textos da home, textos de sobre e nota de que as fotos são referência de processo.

**Não entra.** Nenhuma página nova. Nenhuma rota além da manutenção.

**Aceite**

- [ ] `/` continua "Site em Construção".
- [ ] `config/site.php` contém os cinco serviços nesta ordem: corte a laser, solda a laser, corte e dobra, polimento, pintura eletrostática.
- [ ] Telefone do site é `(11) 91047-3456`, CEP `06912-000`, e-mail `contato@arvifor.com.br`.
- [ ] Não há rede social, horário, cliente, certificação nem ano de fundação.
- [ ] As seis imagens abrem direto pela URL em `public/images/`.

---

## Etapa 2 — Casca global

**Objetivo.** Header, rodapé e WhatsApp iguais em todas as páginas futuras.

**Entra**

- `resources/views/site/layouts/app.blade.php`
- Componentes: barra superior, navegação, rodapé, botão flutuante de WhatsApp.
- Rota `/preview` só para revisar a casca, com `noindex`. Sai na etapa 10.
- Menu: Início, Sobre, Serviços (cinco itens), Soluções (duas frentes), Processos, Contato, botão Solicitar orçamento.
- Links de telefone, e-mail, endereço (Maps) e WhatsApp saindo da config.
- Menu mobile. Item da página atual em laranja.
- Logo oficial, sem recriação. Em fundo azul, logo sobre faixa clara se o azul do arquivo sumir.

**Não entra.** Seções da home, formulário, páginas internas.

**Aceite**

- [ ] `/preview` mostra barra, menu, rodapé e botão no canto inferior esquerdo.
- [ ] `/` segue a manutenção.
- [ ] Não há ícone de rede social nem links de política e termos.
- [ ] No celular, telefone e e-mail permanecem na barra; o endereço fica no rodapé.
- [ ] O pulso do WhatsApp para quando o sistema pede movimento reduzido.
- [ ] Clicar no WhatsApp abre `wa.me/5511910473456` com a mensagem da config.

---

## Etapa 3 — Home

**Objetivo.** A página inicial completa em `/inicio`, na ordem da especificação.

**Ordem dos blocos**

1. Banner
2. Duas frentes
3. Serviços
4. Sobre
5. Diferenciais
6. Processos em imagem
7. Chamada de orçamento

**Entra.** Uma view `site.home` montada com a config. Banner estático com a foto de corte a laser. Cartões de serviço apontando para as URLs finais, mesmo que a etapa 5 ainda não tenha as páginas. Chamada de orçamento com o título "Seu projeto merece precisão e qualidade."

**Não entra.** Trocar `/`. Carrossel. Página interna além do link. Formulário.

**Aceite**

- [ ] `/inicio` mostra os sete blocos, nessa ordem.
- [ ] O título do banner é "Precisão, tecnologia e qualidade em transformação de metais."
- [ ] As duas frentes aparecem com os nomes e as listas da especificação.
- [ ] São cinco serviços, na ordem da etapa 1.
- [ ] O bloco Sobre diz que a marca é nova e que a experiência é do setor. Não diz que a ARVIFOR está há muitos anos no mercado.
- [ ] A grade de fotos se chama processo, não projeto realizado e não cliente.
- [ ] Há a nota de que as imagens são referência até chegarem as fotos da operação.
- [ ] `/` segue a manutenção.

---

## Etapa 4 — Sobre

**Objetivo.** Página `/sobre` com o texto integral.

**Entra.** Os quatro parágrafos de `docs/empresa/04-sobre-a-empresa.md`, o fecho "ARVIFOR. Experiência que transforma, precisão que constrói." e um bloco com links para as duas frentes.

**Não entra.** História extra, linha do tempo, equipe, números de produção.

**Aceite**

- [ ] O texto visível é o da config, parágrafo por parágrafo.
- [ ] Os links das duas frentes estão na página.
- [ ] A casca da etapa 2 envolve a página e o item Sobre fica ativo.

---

## Etapa 5 — Serviços

**Objetivo.** Listagem e uma página por processo, com um único template.

**Entra**

- `/servicos` com os cinco cartões.
- `/servicos/corte-a-laser`
- `/servicos/solda-a-laser`
- `/servicos/corte-e-dobra`
- `/servicos/polimento`
- `/servicos/pintura-eletrostatica`
- Em cada página: nome, texto completo, imagem, ALT, links das duas frentes e botão de orçamento.
- Slug desconhecido responde 404.

**Não entra.** Página escrita à mão para cada serviço. Galeria extra. Tabela técnica inventada.

**Aceite**

- [ ] Os cinco textos completos da especificação aparecem na página correspondente, não um resumo no lugar deles.
- [ ] A listagem e a home usam a mesma config, na mesma ordem.
- [ ] Um slug inválido não cai numa página em branco.

---

## Etapa 6 — Soluções

**Objetivo.** Deixar explícitas as duas formas de contratar.

**Entra**

- `/solucoes/terceirizacao-industrial`
- `/solucoes/fabricacao-sob-medida`
- Texto da frente, lista com links para os processos (na terceirização) ou para os quatro itens de fabricação, e botão de orçamento.

**Não entra.** Terceira modalidade. Tabela de segmentos na página, salvo uma frase de público.

**Aceite**

- [ ] As duas URLs abrem.
- [ ] Terceirização lista os cinco processos com link.
- [ ] Fabricação lista desenho técnico, peça sob medida, transformação e acabamento, componentes e conjuntos.
- [ ] Os cartões da home apontam para estas URLs.

---

## Etapa 7 — Processos

**Objetivo.** Página `/processos` com as cinco fotos em tamanho maior.

**Entra.** Nome do processo, a linha do que a foto mostra (`docs/empresa/11-midias.md`), link para o serviço e lightbox simples. A nota de imagem de referência continua visível.

**Não entra.** Nome de cliente, data, categoria de projeto, depoimento.

**Aceite**

- [ ] As cinco fotos abrem ampliadas.
- [ ] Nenhuma legenda apresenta a imagem como trabalho entregue a um cliente.
- [ ] O link "Ver os processos" da home chega nesta página.

---

## Etapa 8 — Contato

**Objetivo.** `/contato` utilizável sem banco.

**Entra**

- Dados institucionais clicáveis e link para o Maps.
- Campos: nome, empresa, telefone, e-mail, interesse, mensagem.
- Interesse lista os cinco serviços, terceirização, fabricação sob medida e outro.
- Envio valida o que estiver vazio e abre o WhatsApp com os dados preenchidos. Nada é gravado.

**Não entra.** Migration de contatos, e-mail, SweetAlert, status de atendimento.

**Aceite**

- [ ] Enviar com um campo obrigatório vazio não abre o WhatsApp.
- [ ] Enviar completo abre `wa.me/5511910473456` e o texto inclui nome, empresa, telefone, e-mail, interesse e mensagem.
- [ ] Recarregar a página não cria registro.

---

## Etapa 9 — Revisão

**Objetivo.** Fechar SEO e responsivo sem página nova.

**Entra**

- `title` e meta description de cada URL, conforme a tabela da especificação.
- `lang="pt-BR"`, Open Graph, ALT em toda imagem.
- Passagem desktop e celular em home, sobre, um serviço, uma solução, processos e contato.
- Menu, banner, cartões, formulário e botão flutuante sem sobrepor conteúdo.
- `prefers-reduced-motion` na entrada suave dos blocos e no pulso do WhatsApp.

**Não entra.** Sitemap, dados estruturados, Analytics, página nova.

**Aceite**

- [ ] Cada URL da seção 4 da especificação tem title próprio.
- [ ] Nenhuma imagem fica sem ALT.
- [ ] No celular, o banner continua legível e os cartões ficam em uma coluna.
- [ ] A busca visual não acha texto de outro site, link `images.openai.com`, rede social ou "projetos realizados".

---

## Etapa 10 — Publicação

Só com pedido explícito de publicar. Até lá, `/` permanece a manutenção.

**Entra**

- `site.home` passa a responder em `/`.
- `/inicio` redireciona para `/` ou deixa de existir.
- `/preview` sai.
- A view de manutenção deixa de ser a home. O arquivo pode permanecer no repositório.

**Aceite**

- [ ] `/` é a home nova.
- [ ] O teste antigo da manutenção é atualizado para a home.
- [ ] Não sobra rota de preview.
- [ ] Contato, serviços e soluções seguem no lugar.

## Fora de todas as etapas

Login, `/admin`, CRUD, banners editáveis, upload, gravação de lead, e-mail, permissões e Analytics. Isso começa depois que o cliente aprovar a frente.
