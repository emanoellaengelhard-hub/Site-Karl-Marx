# Marxzão da Massa — Site sobre Karl Marx

**Universidade Tuiuti do Paraná | 2026**

![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat&logo=php&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=flat&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat&logo=css3&logoColor=white)

## Sobre o trabalho

Projeto desenvolvido como atividade acadêmica da disciplina de **Programação Web**, do curso de Análise e Desenvolvimento de Sistemas da Universidade Tuiuti do Paraná (UTP).

O trabalho consiste em um site informativo sobre **Karl Marx**, chamado **Marxzão da Massa**. A aplicação foi desenvolvida utilizando PHP, HTML e CSS, sem uso de banco de dados.

## Objetivos

Desenvolver uma aplicação web capaz de:

- Apresentar a biografia, as obras e a linha do tempo de Karl Marx;
- Manter navegação entre páginas por meio de um menu;
- Receber dados enviados por formulário;
- Calcular a pontuação de um quiz no servidor.

## Tecnologias utilizadas

- PHP
- HTML5
- CSS3

## Implementação

O projeto contempla:

- Páginas separadas para início, biografia, obras, linha do tempo, contato e quiz;
- Menu de navegação na página inicial;
- Estilos CSS próprios para cada página;
- Linha do tempo com os principais acontecimentos de 1818 a 1883;
- Lista com as principais obras e seus anos de publicação;
- Quiz com 3 perguntas, pontuação calculada em PHP e mensagem conforme o resultado;
- Formulário de contato com os campos nome, e-mail e mensagem.

## Como executar

Requer **PHP** instalado.

```bash
git clone https://github.com/USUARIO/site-marx.git
cd site-marx
php -S localhost:8000
```

Em seguida, acessar `http://localhost:8000` no navegador.

## Estrutura do projeto

```text
index.php          página inicial
biografia.php      biografia de Karl Marx
obras.php          principais obras
linhadotempo.php   linha do tempo
quiz.php           quiz sobre Karl Marx
contato.php        formulário de contato

css/               estilos por página
img/               imagens do site
```

Cada pasta possui seu próprio README: [css](css/README.md) · [img](img/README.md)

## Limitações

- O formulário de contato não valida nem envia os dados;
- O quiz possui apenas 3 perguntas, definidas diretamente no código;
- Não há banco de dados.

## Autora

- Emanoella Engelhard

## Informações acadêmicas

| Informação | Detalhes |
|---|---|
| Instituição | Universidade Tuiuti do Paraná (UTP) |
| Curso | Análise e Desenvolvimento de Sistemas |
| Disciplina | Programação Web |
| Professor | Luiz Adolpho Baroni |
| Período | Segundo Semestre de 2026 |
| Tipo | Trabalho acadêmico individual |

---

**Observação:** Este repositório tem finalidade acadêmica e documental, reunindo os arquivos desenvolvidos para a atividade proposta na disciplina.
