# pedroleandro.com.br

Site pessoal de Pedro Leandro — Professor de Tecnologia e Desenvolvedor PHP com blog e CMS próprio.

![PHP](https://img.shields.io/badge/PHP-8.2-blue?logo=php)
![Tailwind CSS](https://img.shields.io/badge/Tailwind-CSS-38bdf8?logo=tailwindcss)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql)
![Docker](https://img.shields.io/badge/Docker-ready-2496ED?logo=docker)
![Status](https://img.shields.io/badge/Status-Em%20Desenvolvimento-yellow)

---

## Sobre o projeto

Site pessoal desenvolvido em PHP puro com arquitetura MVC, construído sobre o mini framework [projeto-senac](https://github.com/seu-usuario/projeto-senac).

Reúne portfólio, blog, trajetória profissional e um CMS próprio para gerenciamento de todo o conteúdo — sem depender de WordPress ou plataformas de terceiros.

---

## Seções do site

| Seção | Descrição |
|---|---|
| **Sobre mim** | Apresentação pessoal e profissional |
| **Experiência** | Trajetória profissional e cargos ocupados |
| **Formações** | Graduações, especializações e certificados |
| **Portfólio** | Projetos desenvolvidos e casos de uso |
| **Blog** | Artigos sobre tecnologia, educação e desenvolvimento |
| **Contato** | Formulário de contato com envio por e-mail |

---

## Tecnologias

| Tecnologia | Uso |
|---|---|
| PHP 8.2 | Backend e renderização server-side |
| MVC em PHP puro | Arquitetura da aplicação |
| MySQL 8.0 | Banco de dados |
| Tailwind CSS | Estilização das views |
| JavaScript | Interações no frontend |
| Docker | Ambiente de desenvolvimento e produção |

---

## Estrutura do projeto

```
pedroleandro.com.br/
├── app/
│   ├── Controllers/
│   │   ├── Admin/          # Controllers do CMS
│   │   └── Web/            # Controllers do site público
│   ├── Core/               # Núcleo do framework
│   ├── Helpers/            # Funções globais
│   ├── Models/             # Models da aplicação
│   │   ├── Post.php
│   │   ├── Project.php
│   │   ├── Experience.php
│   │   ├── Education.php
│   │   └── Role/
│   ├── Services/           # Lógica de negócio
│   └── Views/
│       ├── Admin/          # Views do CMS
│       ├── Web/            # Views do site público
│       └── partials/       # Componentes reutilizáveis
├── config/
│   └── app.php
├── docker/
│   ├── nginx/
│   │   └── default.conf
│   └── php/
│       ├── Dockerfile
│       └── php.ini
├── public/
│   ├── css/
│   ├── js/
│   └── uploads/            # Imagens enviadas pelo CMS
├── routes/
│   └── web.php
├── storage/
│   ├── sessions/
│   └── logs/
├── .env
├── .env.docker
├── .env.example
├── docker-compose.yml
├── composer.json
└── index.php
```

---

## Como instalar

### Requisitos

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) — Windows e Mac
- Docker Engine — Linux

### Passo a passo

**1. Clone o repositório**
```bash
git clone https://github.com/seu-usuario/pedroleandro.com.br.git
cd pedroleandro.com.br
```

**2. Configure o ambiente**
```bash
cp .env.docker .env
```

**3. Suba os containers**
```bash
docker-compose up -d
```

**4. Instale as dependências**
```bash
docker-compose exec app composer install
```

**5. Acesse no navegador**

| Endereço | O quê |
|---|---|
| `http://localhost:8080` | Site público |
| `http://localhost:8080/admin` | CMS — área administrativa |
| `http://localhost:8081` | phpMyAdmin |

---

**Comandos úteis**

```bash
# Ver status dos containers
docker-compose ps

# Parar os containers
docker-compose down

# Ver logs em tempo real
docker-compose logs -f

# Entrar no container PHP
docker-compose exec app bash

# Reiniciar o Nginx
docker-compose restart nginx
```

---

## CMS — Área administrativa

Acesso restrito ao administrador. Gerencia todo o conteúdo do site:

- Posts do blog — criar, editar, publicar e remover
- Projetos do portfólio — adicionar e atualizar casos
- Experiências profissionais — manter histórico atualizado
- Formações e certificados — registrar cursos e conquistas
- Mensagens de contato — visualizar mensagens recebidas

---

## Padrão de commits

```
feat: adicionar nova funcionalidade
fix: corrigir comportamento incorreto
refactor: reorganizar código sem mudar comportamento
docs: atualizar documentação
style: ajustes visuais e de estilização
```

---

## Autor

**Pedro Leandro Gomes da Silva**
Professor de Tecnologia — Senac Maranhão

---

## Licença

MIT — use, estude, modifique e compartilhe.