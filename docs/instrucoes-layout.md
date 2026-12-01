# Especificação visual — site público ARVIFOR INDUSTRIAL

Este arquivo orienta a construção da **interface pública**. O conteúdo oficial está em `docs/empresa/`. O briefing bruto permanece em `docs/informacoes-complementares.md` e não deve ser copiado para o site: ele traz links temporários de geração de imagem, blocos repetidos e uma pergunta que o próprio material já respondeu.

## Fase atual

1. **Agora:** toda a frente visual do site, com os textos e as imagens já reunidos, para o cliente aprovar.
2. **Depois da aprovação:** área administrativa para gerenciar o que a frente exibe. O painel não faz parte desta entrega.

A home nova entra direto em `/` e substitui a página provisória. O arquivo `resources/views/maintenance.blade.php` deixa de ser a rota raiz assim que a home existir.

O texto fica escrito nas próprias views. O admin, quando existir, passa a editar esse conteúdo sem precisar refazer o HTML da frente.

## O que este documento corrige no rascunho anterior

- Remove referências visuais de outros sites e links `images.openai.com`. Esses endereços não são arquivos do projeto.
- Fecha as duas frentes comerciais como decisão, não como sugestão: terceirização industrial e fabricação sob medida.
- Troca textos inventados pelos textos de `docs/empresa/`.
- Tira do escopo imediato login, CRUD, banco de conteúdo, banners administráveis e SweetAlert no painel.
- A frente usa Laravel, Blade e Bootstrap 5. O visual próprio fica em `custom_template.css`, separado do admin.

# 1. Identidade

Fonte: `docs/empresa/02-marca-e-identidade-visual.md` e `docs/empresa/03-posicionamento.md`.

## 1.1. Posicionamento

A ARVIFOR é uma empresa de **soluções industriais em caldeiraria e transformação de metais**. A frase oficial é:

**ARVIFOR INDUSTRIAL — Soluções em transformação de metais e fabricação industrial.**

A marca é nova. A experiência a comunicar é a do setor e de quem fundou a empresa, não a idade deste nome. Não escrever "há muitos anos no mercado", "tradição de décadas" nem número de anos da ARVIFOR.

O visitante deve concluir: a empresa fabrica o que ele precisa e também pode assumir parte da produção dele.

Tom: curto, objetivo e técnico, sem jargão de engenharia.

## 1.2. Logo

Arquivo oficial: `docs/logo-arvifor.png`.

Usar o arquivo como está. Não redesenhar o monograma, não trocar cores do arquivo e não recriar a assinatura em texto no lugar do logo.

O logo já traz:

- monograma AF
- wordmark ARVIFOR INDUSTRIAL
- assinatura **Da matéria-prima à peça pronta**

No header, a versão horizontal completa. Em fundo azul-marinho, conferir contraste: se o azul do logo sumir no fundo, usar o logo sobre faixa clara, não aplicar filtro que altere as cores.

## 1.3. Cores

Azul e laranja são as cores da marca. Grafite e prata são apoio.

| Nome | Pantone | Papel | HEX de trabalho |
| --- | --- | --- | --- |
| ARVIFOR Azul | 534 C | Fundos institucionais, títulos, header escuro, rodapé | `#102B50` |
| ARVIFOR Laranja | 158 C | Botões, ícones, linhas, estado ativo | `#F36C16` |
| ARVIFOR Grafite | 447 C | Texto secundário | `#454747` |
| ARVIFOR Prata | 428 C | Divisórias, bordas, faixas claras | `#C7C9C7` |
| Branco | — | Texto sobre azul, cartões | `#FFFFFF` |
| Fundo de página | — | Base clara | `#F4F6F8` |

Os HEX são aproximação para tela. Não há conversão oficial Pantone no briefing. Registrar as quatro cores como variáveis em `resources/css/site/custom_template.css` e usar só esses tokens. Não espalhar outros azuis e laranjas.

Significado visual, sem virar texto solto no site:

- Azul: confiança, tecnologia, solidez.
- Laranja: energia, produtividade, precisão.
- Grafite: indústria.
- Prata: metal e acabamento.

## 1.4. Tipografia

O briefing não define família. Para a fase visual, usar uma sans industrial já carregada pelo projeto de manutenção, substituível se o cliente indicar outra:

- Títulos: **Barlow Condensed**, caixa alta quando o bloco for institucional.
- Texto: **Barlow**.

Não usar a Instrument Sans padrão do skeleton do Laravel na frente pública.

## 1.5. O que não inventar

Não criar no layout, mesmo como exemplo:

- certificações, normas ou selos
- lista de máquinas além do que a foto de referência mostra
- clientes, cases com nome de empresa ou depoimentos
- horário de atendimento
- redes sociais
- anos de fundação
- política de privacidade e termos, enquanto não houver texto aprovado

# 2. Tecnologia da frente

| Peça | Uso nesta fase |
| --- | --- |
| Laravel | Rotas |
| Blade | `site/base.blade.php` e `site/pages/*.blade.php` |
| Bootstrap 5 | Grade, navbar, cartões, formulário e menu mobile |
| `custom_template.css` | Cores, tipo e o que o Bootstrap não resolve |
| `custom_template.js` | WhatsApp do formulário, lightbox e o que o Bootstrap não cobre |

O texto de cada página fica hardcoded na view. Não há `config/site.php` nesta fase.

Arquivos:

```
resources/views/site/base.blade.php
resources/views/site/pages/home.blade.php
resources/views/site/pages/sobre.blade.php
resources/views/admin/base.blade.php

resources/css/site/custom_template.css
resources/js/site/custom_template.js
resources/css/admin/custom_template.css
resources/js/admin/custom_template.js
```

A página estende a base:

```blade
@extends('site.base')

@section('content')
@endsection
```

`site/base.blade.php` carrega, via Vite, o CSS e o JS do site. `admin/base.blade.php` carrega os arquivos do admin. O Bootstrap entra por npm dentro de cada `custom_template.css`. Um lado não usa o CSS do outro.

Na KingHost, publicar a frente inclui `npm run build`, para o `@vite` achar o manifest. A frente pública não usa Tailwind.

Não criar tabelas, models de conteúdo, upload nem autenticação nesta fase.

# 3. Dados fixos de contato

Fonte: `docs/empresa/01-dados-institucionais.md`.

| Campo | Valor |
| --- | --- |
| Razão social | ARVIFOR INDUSTRIAL LTDA |
| Site | https://arvifor.com.br |
| E-mail | contato@arvifor.com.br |
| Telefone / WhatsApp | (11) 91047-3456 |
| WhatsApp (link) | `https://wa.me/5511910473456` |
| Endereço | Estrada Mary Angels Vieira de Souza, 555 — Filipinho — Embu-Guaçu/SP — CEP 06912-000 |
| Maps | busca desse endereço completo |

O telefone escrito com espaço `(11) 9 1047-3456` é o mesmo número. No site, usar `(11) 91047-3456`. O CEP no site é `06912-000`.

Mensagem inicial do WhatsApp:

`Olá! Vim pelo site da ARVIFOR e gostaria de solicitar um orçamento.`

# 4. Mapa do site público

| Página | URL | Conteúdo |
| --- | --- | --- |
| Início | `/` | Home descrita na seção 6 |
| Sobre | `/sobre` | Texto integral de `docs/empresa/04-sobre-a-empresa.md` |
| Serviços | `/servicos` | Os cinco processos |
| Corte a laser | `/servicos/corte-a-laser` | Texto e imagem do processo |
| Solda a laser | `/servicos/solda-a-laser` | Texto e imagem do processo |
| Corte e dobra | `/servicos/corte-e-dobra` | Texto e imagem do processo |
| Polimento | `/servicos/polimento` | Texto e imagem do processo |
| Pintura eletrostática | `/servicos/pintura-eletrostatica` | Texto e imagem do processo |
| Terceirização | `/solucoes/terceirizacao-industrial` | Frente 1 |
| Fabricação sob medida | `/solucoes/fabricacao-sob-medida` | Frente 2 |
| Processos | `/processos` | As fotos de referência, identificadas como processos, não como clientes |
| Contato | `/contato` | Dados institucionais e formulário |

A página de processos existe no lugar de um portfólio de trabalhos. Não há projeto real documentado. Não publicar galeria com título de cliente fictício. Quando houver fotos da fábrica, essa página passa a ser a galeria; o admin, na fase seguinte, poderá trocar as imagens.

# 5. Componentes globais

## 5.1. Barra superior

Faixa fina, fundo azul, texto branco, ícones laranja.

- Telefone, link `tel:+5511910473456`
- E-mail, link `mailto:contato@arvifor.com.br`
- Endereço curto com link para o Maps
- Sem ícones de rede social

No celular, manter telefone e e-mail. O endereço pode ir só para o rodapé e a página de contato.

## 5.2. Navegação

Fundo branco, logo à esquerda, sticky no scroll.

Itens:

- Início
- Sobre
- Serviços (submenu com os cinco, nesta ordem)
- Soluções (submenu: Terceirização industrial, Fabricação sob medida)
- Processos
- Contato
- Botão **Solicitar orçamento** → `/contato`

Menu ativo em laranja. No mobile, painel em tela cheia ou gaveta, com área de toque confortável. O botão de orçamento continua visível.

## 5.3. Rodapé

Fundo azul escuro (`#0B1E38` ou o azul da marca um passo mais fechado).

- Coluna identidade: logo sobre faixa clara, ou versão que preserve o desenho, mais a frase "Soluções em transformação de metais e fabricação industrial."
- Coluna contato: telefone, WhatsApp, e-mail, endereço completo
- Coluna navegação: as páginas da seção 4
- Linha final: © ARVIFOR INDUSTRIAL LTDA. Todos os direitos reservados.

Sem coluna de redes. Sem Política de Privacidade e Termos até existir texto.

## 5.4. WhatsApp flutuante

Botão redondo fixo no canto **inferior esquerdo**, em todas as páginas públicas.

- Fundo verde WhatsApp `#25D366`, ícone branco
- Borda pulsante nas cores da marca (laranja e azul), no mesmo espírito da página de manutenção
- Link com a mensagem inicial da seção 3
- Não cobrir o botão de orçamento nem o conteúdo no mobile; respeitar `prefers-reduced-motion` desligando o pulso

# 6. Página inicial

Ordem obrigatória. Textos longos ficam nas páginas internas; a home usa o recorte abaixo.

## 6.1. Banner

Imagem de corte a laser (`docs/corte_laser.jfif`) em largura total, overlay azul para o texto continuar legível. Texto à esquerda. Filete vertical laranja junto ao título.

- Linha: ARVIFOR INDUSTRIAL
- Título: **Precisão, tecnologia e qualidade em transformação de metais.**
- Texto: Soluções industriais em corte a laser, solda, corte e dobra, polimento e pintura eletrostática.
- Botão primário: **Solicite um orçamento** → `/contato`
- Botão secundário: **Conheça nossos serviços** → `/servicos`

Banner estático. Não construir carrossel agora.

No celular, a imagem não pode cortar o texto. Reduzir título e empilhar os botões.

## 6.2. Duas frentes

Esta seção não estava no rascunho visual e é obrigatória. Fonte: `docs/empresa/06-frentes-comerciais.md` e `docs/empresa/09-textos-da-home.md`.

Título: **Soluções industriais do projeto à fabricação.**

Texto:

A ARVIFOR oferece serviços de transformação de metais e fabricação de peças sob medida, atendendo empresas que buscam qualidade, precisão e eficiência em seus processos produtivos.

Trabalhamos com corte a laser, solda a laser, corte e dobra, polimento e pintura eletrostática, oferecendo soluções tanto para serviços terceirizados quanto para projetos completos de fabricação.

Fecho: Da execução de um processo específico à fabricação de um componente completo, estamos preparados para transformar seu projeto em realidade.

Dois cartões lado a lado (empilhados no mobile):

**Serviços industriais terceirizados**

Para empresas que precisam ampliar a capacidade produtiva, otimizar processos ou terceirizar etapas específicas da fabricação.

- Corte a laser
- Solda a laser
- Corte e dobra
- Polimento
- Pintura eletrostática

Link: `/solucoes/terceirizacao-industrial`

**Fabricação sob medida**

Para empresas que possuem projetos, desenhos técnicos ou necessidades específicas e procuram um parceiro para fabricar peças, componentes e conjuntos metálicos personalizados.

- Fabricação conforme desenho técnico
- Desenvolvimento de peças sob medida
- Transformação e acabamento de metais
- Fabricação de componentes e conjuntos

Link: `/solucoes/fabricacao-sob-medida`

## 6.3. Serviços

Fundo claro. Introdução à esquerda, cinco cartões à direita em telas largas; no mobile, introdução e depois a lista.

- Título: Tecnologia e qualidade para o seu projeto.
- Texto: Processos para atender às demandas da indústria, do corte ao acabamento.
- Link: Ver todos os serviços → `/servicos`

Ordem e chamada curta de cada cartão (o texto completo fica na página do serviço):

| Serviço | Chamada no cartão | Imagem |
| --- | --- | --- |
| Corte a laser | Corte de chapas com precisão, geometrias complexas e bom acabamento. | `docs/corte_laser.jfif` |
| Solda a laser | União de metais com precisão, acabamento e baixa deformação térmica. | `docs/solda_laser.jfif` |
| Corte e dobra | Peças e estruturas na medida e no ângulo do projeto. | `docs/corte_e_dobra.jfif` |
| Polimento | Acabamento, uniformidade e aparência das superfícies metálicas. | `docs/polimento.jfif` |
| Pintura eletrostática | Revestimento uniforme, proteção e durabilidade. | `docs/pintura_eletrostatica.jfif` |

Cartão: foto, faixa azul, nome em branco, hover com leve zoom. Clique vai para a URL do serviço.

## 6.4. Sobre

Duas colunas. Foto industrial à esquerda (pode repetir uma imagem de processo nesta fase). À direita:

- Rótulo: Sobre a ARVIFOR
- Título: **Experiência que transforma, precisão que constrói.**
- Parágrafo: A ARVIFOR INDUSTRIAL nasce com o propósito de oferecer soluções em caldeiraria e transformação de metais, unindo conhecimento técnico, experiência de mercado e compromisso com a qualidade.
- Segundo parágrafo, curto: Uma nova marca, construída sobre anos de experiência no setor industrial.
- Botão: Saiba mais sobre nós → `/sobre`

Não usar aqui o texto que fala em "anos de atuação" como se fosse a idade da marca. Esse cuidado está em `docs/empresa/04-sobre-a-empresa.md`.

## 6.5. Diferenciais

Faixa azul. Quatro colunas, ícone laranja, título branco, texto em prata. Fonte: `docs/empresa/07-diferenciais.md`.

| Diferencial | Texto |
| --- | --- |
| Precisão nos processos | Atenção às especificações técnicas e aos detalhes de cada projeto. |
| Experiência no setor | Conhecimento adquirido ao longo de anos de atuação no segmento industrial. |
| Soluções industriais | Diferentes processos de transformação de metais para atender às demandas dos clientes. |
| Compromisso com o cliente | Relacionamentos baseados em transparência, responsabilidade e confiança. |

"Experiência no setor" fica com esse texto. Não trocar por "anos de empresa".

## 6.6. Processos em imagem

Título: **Qualidade em cada detalhe.**

Texto: Corte, solda, dobra, polimento e pintura — os processos com os quais a ARVIFOR trabalha.

Grade com as cinco imagens de `docs/empresa/11-midias.md`, cada uma com o nome do processo e link para a página do serviço. Legenda honesta: são referências visuais dos processos até chegarem as fotos da operação.

Não chamar esta grade de "projetos realizados" nem de "clientes".

Link: Ver os processos → `/processos`

## 6.7. Chamada de orçamento

Faixa azul, imagem industrial discreta ao fundo.

- Título: **Seu projeto merece precisão e qualidade.**
- Texto: Na ARVIFOR, cada projeto é tratado com atenção às suas especificações e necessidades. Entre em contato com nossa equipe e solicite um orçamento para seu próximo projeto industrial.
- Linha: ARVIFOR INDUSTRIAL — Soluções em transformação de metais.
- Botão: **Falar pelo WhatsApp** (mensagem da seção 3)
- Link secundário: Preferir o formulário → `/contato`

Não usar o título "Vamos transformar seu projeto em realidade?" no lugar deste bloco. A frase de transformação já entra na seção das duas frentes.

## 6.8. Público

Não criar uma seção "para quem é" com tabela de segmentos na home, a menos que o cliente peça. O público de `docs/empresa/08-publico-alvo.md` orienta o tom (empresa que compra processo ou peça, não consumidor final) e os textos das páginas de solução. Segmentos: indústrias metalúrgicas, fabricantes de máquinas, indústria automotiva, fabricantes de equipamentos, comunicação visual, móveis e manutenção industrial.

# 7. Páginas internas

Todas usam o mesmo layout (barra, navegação, rodapé, WhatsApp).

## 7.1. Sobre

Título: Sobre a ARVIFOR

Os quatro parágrafos de `docs/empresa/04-sobre-a-empresa.md`, na íntegra, e o fecho **ARVIFOR. Experiência que transforma, precisão que constrói.**

Abaixo, um bloco curto apontando as duas frentes, com links, porque o texto de Sobre não as nomeia e o site precisa nomeá-las.

## 7.2. Serviços e página de cada serviço

`/servicos` lista os cinco com imagem, chamada e link.

Cada página de serviço tem:

- nome
- texto completo de `docs/empresa/05-servicos.md`
- imagem do processo, com ALT descrevendo o processo (não um cliente)
- lembrete de que o processo atende terceirização e fabricação sob medida, com os dois links
- botão Solicite um orçamento

Textos completos:

**Corte a laser.** Tecnologia de alta precisão para o corte de chapas metálicas, permitindo a fabricação de peças com geometrias complexas, excelente acabamento e elevado padrão dimensional. Ideal para projetos que exigem agilidade, precisão e aproveitamento de material.

**Solda a laser.** Processo de união de metais que proporciona soldas precisas, com excelente acabamento e baixa deformação térmica. Uma solução eficiente para aplicações que exigem qualidade visual, resistência e precisão nos detalhes.

**Corte e dobra.** Processos fundamentais na transformação de chapas metálicas, realizados conforme as especificações de cada projeto. Permitem produzir peças, componentes e estruturas com medidas precisas, ângulos definidos e excelente padronização.

**Polimento.** Tratamento de superfícies metálicas para proporcionar melhor acabamento, uniformidade e aparência. O polimento contribui para a valorização das peças, atendendo às exigências estéticas e funcionais de diferentes aplicações industriais.

**Pintura eletrostática.** Aplicação de revestimento em pó por meio de processo eletrostático, proporcionando acabamento uniforme, excelente aderência e proteção das superfícies metálicas. Ideal para aumentar a durabilidade e a resistência das peças.

## 7.3. Terceirização industrial

Título: Serviços industriais terceirizados

Usar o texto da frente 1 da seção 6.2. Lista dos cinco processos com links. Fechar com o botão de orçamento.

Público em uma frase, sem tabela: empresas que precisam ampliar capacidade, otimizar uma etapa ou terceirizar parte da fabricação.

## 7.4. Fabricação sob medida

Título: Fabricação sob medida

Usar o texto da frente 2 da seção 6.2. Lista:

- Fabricação conforme desenho técnico
- Desenvolvimento de peças sob medida
- Transformação e acabamento de metais
- Fabricação de componentes e conjuntos

Esta página existe por causa da busca e da clareza comercial (`docs/empresa/10-seo.md`), não só como bloco da home.

## 7.5. Processos

As cinco imagens, maiores, com o nome do processo e uma linha do que a foto mostra (`docs/empresa/11-midias.md`):

- Corte a laser: cabeçote sobre chapa, com faíscas e peças vazadas na mesa.
- Solda a laser: operador com tocha manual unindo chapas de inox em ângulo.
- Corte e dobra: dobradeira CNC conformando uma chapa.
- Polimento: politriz orbital sobre chapa de inox em bancada.
- Pintura eletrostática: cabine de pintura a pó, revestimento aplicado em peças suspensas.

Nota visível, discreta: imagens de referência dos processos. As fotos da operação da ARVIFOR entram no lugar delas quando o cliente enviar.

Lightbox simples ao clicar. Sem categoria de "projeto", sem data falsa, sem nome de cliente.

## 7.6. Contato

Duas colunas: dados institucionais e formulário.

Campos:

- Nome
- Empresa
- Telefone
- E-mail
- Interesse (lista: os cinco serviços, terceirização, fabricação sob medida, outro)
- Mensagem

Nesta fase o envio **não grava no banco**. O botão monta a mensagem e abre o WhatsApp. Validar campos vazios no navegador antes de abrir. E-mail e telefone da página também ficam clicáveis. Mapa: link para o Google Maps, sem embed obrigatório.

# 8. SEO já na fase visual

Fonte: `docs/empresa/10-seo.md`.

Cada página tem `<title>` e meta description próprios. Não concentrar o site na palavra "caldeiraria". Ela entra como uma das buscas, não como título geral.

Títulos de trabalho:

| Página | Title |
| --- | --- |
| Home | ARVIFOR Industrial — Transformação de metais e fabricação |
| Corte a laser | Corte a laser em chapas metálicas — ARVIFOR |
| Solda a laser | Solda a laser industrial — ARVIFOR |
| Corte e dobra | Corte e dobra de chapas — ARVIFOR |
| Polimento | Polimento de metais — ARVIFOR |
| Pintura eletrostática | Pintura eletrostática industrial — ARVIFOR |
| Fabricação sob medida | Fabricação de peças metálicas sob medida — ARVIFOR |
| Terceirização | Terceirização de serviços metalúrgicos — ARVIFOR |
| Sobre | Sobre a ARVIFOR Industrial |
| Contato | Contato e orçamento — ARVIFOR |

Também: URLs da seção 4, ALT em toda imagem, Open Graph com o logo ou uma foto de processo, `lang="pt-BR"`. Sitemap e dados estruturados podem esperar a publicação definitiva, mas as URLs já nascem as finais para não mudar depois da aprovação.

# 9. Comportamento visual

- Desktop, notebook, tablet e celular.
- Hero legível no celular.
- Cartões em uma coluna no celular.
- Botões com altura mínima confortável para toque.
- Animação só de entrada suave (opacity e um deslocamento curto) quando o bloco entra na tela.
- Respeitar `prefers-reduced-motion`.
- Não usar aparência de template genérico.
- Azul domina superfície institucional. Laranja fica em ação e destaque.
- Espaço generoso, foto grande, pouco enfeite.

# 10. Arquivos de mídia

Copiar de `docs/` para `public/images/` com nome estável:

| Origem | Uso |
| --- | --- |
| `docs/logo-arvifor.png` | Logo. Já existe cópia em `public/images/logo-arvifor.png` |
| `docs/corte_laser.jfif` | Corte a laser |
| `docs/solda_laser.jfif` | Solda a laser |
| `docs/corte_e_dobra.jfif` | Corte e dobra |
| `docs/polimento.jfif` | Polimento |
| `docs/pintura_eletrostatica.jfif` | Pintura eletrostática |

Não publicar URL externa de imagem. Antes da versão definitiva, pedir ao cliente fotos reais de equipamento, fábrica, peça e acabamento. Elas substituem as referências; o layout não muda.

# 11. Ordem de implementação desta fase

A execução está em `docs/etapas-implementacao.md`, com aceite verificável em cada etapa. Resumo:

| Etapa | Entrega |
| --- | --- |
| 1 | Bootstrap, `custom_template.css` e `custom_template.js` do site e do admin |
| 2 | `site/base.blade.php` no lugar da manutenção, home em `/` |
| 3 | Sobre |
| 4 | Serviços |
| 5 | Terceirização e fabricação sob medida |
| 6 | Processos |
| 7 | Contato |
| 8 | SEO e revisão mobile |

`/` deixa de ser a manutenção na etapa 2, junto com a home.

# 12. Fora desta fase

Registrar para não perder, e não construir agora:

- login e painel em `/admin`
- CRUD de serviços, processos, imagens, banners e textos
- gravação dos contatos e status de atendimento
- e-mail automático de orçamento
- usuários e permissões
- Google Analytics

Quando essa fase começar, o texto hardcoded nas views passa a ser editável pelo painel. O HTML da frente e os arquivos `custom_template.css` permanecem.

# 13. Critério de pronto da frente

O cliente consegue percorrer o site e:

- entender em segundos o que a ARVIFOR faz
- ver as duas formas de contratar (terceirizar uma etapa ou pedir a peça)
- abrir cada um dos cinco processos
- achar telefone, e-mail, endereço e WhatsApp
- enviar um pedido de orçamento pelo formulário, que abre o WhatsApp com os dados preenchidos
- usar o site no celular

Sem painel, sem dado inventado e sem foto apresentada como trabalho de um cliente que não existe.
