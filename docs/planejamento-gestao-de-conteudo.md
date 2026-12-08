# Planejamento da gestão de conteúdo

O site público ainda tem textos, fotos e contatos escritos direto nas páginas. O painel já guarda as configurações gerais. Este plano separa a gestão em etapas, uma por página, depois da estrutura que se repete em todas elas.

O painel continua no visual atual: Bootstrap, identidade azul e laranja, e SweetAlert nas confirmações. Cada etapa pode ser usada no celular e no computador.

Enquanto uma etapa não entra no ar, a página segue com o conteúdo atual. Cores, tipografia, recorte da foto, animação dos diferenciais, máscara de telefone, validação do formulário e o envio pela SendPulse permanecem no código.

## Etapa 1 — Estrutura comum a todas as páginas

Status: concluída. O site público lê as configurações salvas no painel.

Tudo o que aparece no topo, no rodapé e nos botões de contato, em qualquer endereço do site.

- Título, palavras-chave e descrição padrão
- Scripts de head e body
- Telefone, telefone de contato, e-mail, WhatsApp e endereço
- Horário de funcionamento
- Redes sociais, com o ícone da rede escolhida
- Logo, menu, botão Solicitar Orçamento e WhatsApp flutuante
- Mensagem inicial do WhatsApp

No celular o topo mostra o telefone, o e-mail entra a partir de 768 px e o endereço a partir de 992 px. O menu abre em painel lateral. No computador o menu fica horizontal.

O painel desta etapa já existe em Configurações. A etapa termina quando o site público passa a ler esses valores.

## Etapa 2 — Página inicial `/`

Status: parcial. A abertura (hero) é editável no painel; demais seções próprias da inicial ainda podem entrar depois. Cartões de serviço, frentes, projetos e orçamento já leem os cadastros das etapas seguintes.

1. Abertura: rótulo, título, botão e imagem de fundo — concluída. No celular a faixa fica mais baixa.
2. Nossos serviços: rótulo, título, texto e botão na inicial; os cartões vêm dos serviços publicados.
3. Duas formas de contratar: foto lateral no Sobre; os dois cartões vêm do cadastro de Soluções.
4. Diferenciais: título e quatro itens com ícone, título e frase. Quatro colunas no computador largo, duas no tablet, uma no celular.
5. Nossos Projetos: textos e botão Ver projetos; as fotos vêm dos serviços marcados para a inicial.
6. Chamada: imagem, título, texto e botão de WhatsApp. No celular o botão desce para a linha de baixo.
7. Orçamento: rótulo, título, texto e formulário. Os rótulos dos campos ficam no código. A lista de interesse passa a sair dos serviços e das soluções publicados.

SEO próprio da inicial. Pré-visualização em 390 px e 1280 px antes de publicar.

## Etapa 3 — Sobre `/sobre`

Status: concluída. A página Sobre é editável no painel e o bloco Duas formas de contratar também alimenta a inicial.

- SEO, imagem de abertura e foto do texto
- Título e os parágrafos, inclusive a frase de assinatura
- A seção Duas formas de contratar, compartilhada com a página inicial
- Botões Solicite um orçamento e Falar pelo WhatsApp

No computador a foto e o texto ficam lado a lado. No celular a foto fica acima, com altura menor.

## Etapa 4 — Serviços `/servicos` e cada processo `/servicos/{slug}`

Status: concluída. Os processos têm cadastro único no painel; a lista, as páginas internas, a home e o campo Interesse leem os publicados.

Cadastro único dos processos. Hoje são Corte a Laser, Solda a Laser, Corte e Dobra, Polimento e Pintura Eletrostática.

Cada ficha tem nome, endereço, ordem, SEO, foto, texto alternativo, legenda, resumo, texto, ícone e situação: rascunho, publicado ou oculto.

A lista `/servicos` mostra foto, nome e resumo dos publicados. Duas colunas no tablet, uma no celular. O texto de abertura e as duas formas de contratar também ficam editáveis.

A página interna mostra foto, texto e os links das duas soluções. No computador a foto fica ao lado do texto. No celular, acima.

O campo Interesse do formulário passa a usar os nomes publicados, mais Outro.

## Etapa 5 — Soluções `/solucoes/{slug}`

Status: concluída. As duas fichas alimentam a inicial, Sobre, Serviços e as páginas `/solucoes/{slug}`; a frase final e os botões são compartilhados.

Duas fichas, editadas uma vez e usadas na inicial, em Sobre e em Serviços.

- Serviços industriais terceirizados: lista automaticamente os serviços publicados.
- Fabricação sob medida: lista os itens próprios, hoje quatro.

Campos comuns: nome, endereço, SEO, imagem, texto de abertura, público, frase final e botões de orçamento. A frase final é a mesma nas duas páginas e se edita uma vez.

## Etapa 6 — Projetos `/projetos`

Status: concluída. Página pública `/projetos` (menu Projetos, botão Ver projetos e seção Nossos Projetos). As fotos vêm do cadastro único de Serviços (etapa 4); `/processos` redireciona para `/projetos`.

O painel edita os textos de `/projetos` (SEO, abertura e aviso de referência). Cada serviço publicado alimenta a página; a flag “Mostrar na fileira da inicial” define quais fotos entram em Nossos Projetos.

- Título, texto de abertura e SEO
- Cartões com foto, nome, legenda, Ampliar e Ver o processo (lidos de Serviços)
- Lightbox com foto, legenda e Fechar
- Destaque no serviço de quais fotos entram na fileira da inicial

Quando entrarem as fotos reais da operação, o aviso de imagem de referência sai. Duas colunas no tablet, uma no celular.

## Etapa 7 — Contato `/contato`

Status: concluída. A página Contato e o bloco de orçamento da inicial são editáveis; a lista de canais lê Configurações (etapa 1) e o formulário é o mesmo componente nas duas telas.

- Título, texto de apoio e SEO
- Lista de telefone de contato, WhatsApp, e-mail, endereço e horário, lendo a etapa 1
- O mesmo formulário da inicial
- Textos do bloco de orçamento na home (rótulo, título e texto)

No computador a lista ocupa cinco colunas e o formulário sete. No celular a lista vem primeiro.

## Etapa 8 — Orçamentos, páginas legais e mídia

- Caixa de orçamentos no painel: novo, em atendimento e respondido
- Política de Privacidade e Termos de Uso, hoje só texto no rodapé
- Biblioteca de fotos para trocar logo, aberturas e imagens das seções, com texto alternativo obrigatório e versão leve para o celular

## Recursos usados em todas as etapas

| Recurso | Uso |
| --- | --- |
| Configurações já existentes | Contatos, redes, SEO padrão e scripts |
| Biblioteca de mídia | Fotos com texto alternativo e recorte leve |
| SortableJS | Ordenar seções, serviços e fotos, com alça de pelo menos 44 px |
| Seletor de ícones | Diferenciais e cartões de serviço |
| SweetAlert | Confirmar exclusão, publicação e erro |
| Pré-visualização | Ver 390 px e 1280 px antes de publicar |

No celular o painel usa o menu lateral, campos em uma coluna e tabelas em cartões. No computador o menu fica fixo e a pré-visualização pode ficar ao lado do formulário.

## Responsivo que não muda

- Até 575 px: uma coluna em serviços, diferenciais, projetos, listas e cartões.
- De 576 px a 991 px: menu lateral; serviços da inicial em três colunas; projetos, diferenciais e listas em duas.
- A partir de 992 px: menu horizontal, foto da Sobre até o centro, projetos em cinco colunas até a borda.
- A partir de 1200 px: diferenciais em quatro colunas.

O conteúdo novo entra nesses mesmos espaços.
