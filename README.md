<div align="center">

<img src="docs/images/logo.jpg" alt="AlergTO" width="60">

# AlergTO

**Informação que protege vidas e apoia a tomada de decisão clínica.**

Consulta e registro de alergias para uma assistência mais segura nas unidades de saúde do Tocantins.

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?logo=php&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-4169E1?logo=postgresql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.4-06B6D4?logo=tailwindcss&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-2496ED?logo=docker&logoColor=white)
![Status](https://img.shields.io/badge/Status-MVP-16865C)

[**Conheça o AlergTO**](https://alergto.onrender.com)

</div>

## Sobre o projeto

O AlergTO é uma aplicação web destinada à consulta e ao registro de históricos de alergias de pacientes, desenvolvida com a proposta de contribuir para a segurança assistencial nas unidades de saúde do Tocantins.

O projeto surgiu a partir da observação de desafios presentes no ambiente hospitalar relacionados à obtenção de informações sobre o histórico de alergias dos pacientes. Essas dificuldades podem estar associadas ao desconhecimento das próprias alergias, a barreiras linguísticas e culturais, a limitações cognitivas ou comunicacionais e a condições clínicas que dificultam ou impossibilitam a comunicação durante o atendimento, como situações de inconsciência ou desorientação.

Desenvolvido no contexto acadêmico do curso de Bacharelado em Sistemas de Informação do Instituto Federal do Tocantins (IFTO) - Campus Paraíso do Tocantins, o projeto integra conhecimentos de desenvolvimento web, engenharia de software, banco de dados e segurança da informação.

## Problemática e solução proposta

A dependência exclusiva do relato do paciente, a fragmentação de informações entre unidades e a falta de padronização dos registros podem dificultar a continuidade do cuidado e a identificação de riscos associados a alergias.

O AlergTO propõe centralizar informações previamente registradas em uma plataforma de acesso restrito, permitindo que profissionais autorizados consultem e atualizem o histórico de alergias de maneira organizada e rastreável. O sistema não substitui a avaliação clínica nem garante que todas as alergias estejam identificadas.

## Objetivos

- Facilitar o acesso ao histórico de alergias dos pacientes.
- Padronizar o registro de alergias e outras reações adversas.
- Apoiar a continuidade das informações entre unidades de saúde.
- Promover a rastreabilidade e o controle de acesso.
- Contribuir para uma assistência mais segura, acessível e inclusiva.

## Demonstração

Acesse: **[alergto.onrender.com](https://alergto.onrender.com)**.

> [!IMPORTANT]
> Projeto acadêmico em estágio de Produto Mínimo Viável (MVP). O ambiente demonstrativo utiliza dados fictícios e não deve ser utilizado para atendimento clínico ou armazenamento de dados reais de pacientes. O acesso às funcionalidades requer autorização.

> [!NOTE]
> O primeiro acesso pode apresentar tempo adicional de carregamento devido à hospedagem no Render.

## Interfaces do sistema

As capturas apresentam as interfaces do ambiente demonstrativo, com foco na organização das informações e na dinâmica de trabalho dos profissionais de saúde.

### Autenticação

Acesso restrito aos usuários autorizados.

<div align="center">
  <img src="docs/images/login.png" alt="Autenticação" width="900">
</div>

### Pesquisa de pacientes

Consulta por nome, CPF ou CNS.

<div align="center">
  <img src="docs/images/pacientes.png" alt="Pesquisa de pacientes" width="900">
</div>

### Histórico de alergias

Visualização da situação do histórico e dos registros associados ao paciente.

<div align="center">
  <img src="docs/images/historico-alergias.png" alt="Histórico de alergias" width="900">
</div>

### Registro de alergias

Registro padronizado de substância, reação, gravidade, confirmação e fonte da informação.

<div align="center">
  <img src="docs/images/registro-alergia.png" alt="Registro de alergias" width="900">
</div>

<details>
<summary><strong>Visualizar demais interfaces do sistema</strong></summary>


### Cadastro de pacientes

Inclusão de informações cadastrais.

<div align="center">
  <img src="docs/images/cadastro-paciente.png" alt="Cadastro de pacientes" width="900">
</div>

### Detalhes do registro

Consulta das manifestações e informações complementares.

<div align="center">
  <img src="docs/images/detalhes-alergia.png" alt="Detalhes do registro" width="900">
</div>

### Catálogo de substâncias

Gerenciamento das substâncias cadastradas.

<div align="center">
  <img src="docs/images/substancias.png" alt="Catálogo de substâncias" width="900">
</div>

### Unidades de saúde

Gerenciamento das unidades.

<div align="center">
  <img src="docs/images/unidades.png" alt="Unidades de saúde" width="900">
</div>

### Usuários

Gerenciamento de perfis e acessos.

<div align="center">
  <img src="docs/images/usuarios.png" alt="Usuários" width="900">
</div>

### Auditoria

Consulta das operações registradas.

<div align="center">
  <img src="docs/images/auditoria.png" alt="Auditoria" width="900">
</div>

</details>

## Funcionalidades

| Módulo | Recursos |
| --- | --- |
| Pacientes | Cadastro, pesquisa, consulta, atualização e inativação justificada |
| Alergias | Registro de alergias, intolerâncias e outras reações adversas; manifestações, gravidade, confirmação, fonte e observações |
| Substâncias | Catálogo, categorias, cadastro, edição e inativação |
| Unidades de saúde | Cadastro e atualização de unidades |
| Usuários | Cadastro, perfis, vínculo com unidade, redefinição de senha e controle de ativação |
| Auditoria | Consulta de operações, responsáveis, datas e alterações, quando aplicável |

## Perfis de acesso

| Funcionalidade | Profissional de saúde | Administrador |
| --- | :---: | :---: |
| Gestão de pacientes | Sim | Sim |
| Gestão de alergias | Sim | Sim |
| Gestão de substâncias | Sim | Sim |
| Gestão de unidades | Não | Sim |
| Gestão de usuários | Não | Sim |
| Consulta de auditoria | Não | Sim |

## Regras de negócio

- O CNS é obrigatório e único por paciente. O CPF, quando informado, também é único.
- Não é permitido mais de um registro ativo por paciente e substância.
- A inativação de pacientes, alergias e substâncias exige justificativa.
- Somente usuários ativos e autenticados acessam as funcionalidades restritas.
- Cada usuário está vinculado a uma unidade de saúde.
- As operações administrativas são restritas ao perfil de administrador.
- A situação do histórico deve ser compatível com os registros ativos, distinguindo ausência de alergias conhecidas de histórico não investigado ou desconhecido.
- Os registros de auditoria não podem ser editados ou excluídos pela interface do sistema.

## Tecnologias utilizadas

<div align="center">
<img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/php/php-original.svg" width="48" alt="PHP" title="PHP">
<img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/laravel/laravel-original.svg" width="48" alt="Laravel" title="Laravel">
<img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/tailwindcss/tailwindcss-original.svg" width="48" alt="Tailwind CSS" title="Tailwind CSS">
<img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/alpinejs/alpinejs-original.svg" width="48" alt="Alpine.js" title="Alpine.js">
<img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/postgresql/postgresql-original.svg" width="48" alt="PostgreSQL" title="PostgreSQL">
<img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/docker/docker-original.svg" width="48" alt="Docker" title="Docker">
<img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/vitejs/vitejs-original.svg" width="48" alt="Vite" title="Vite">
<img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/git/git-original.svg" width="48" alt="Git" title="Git">
<img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/vscode/vscode-original.svg" width="48" alt="VS Code" title="VS Code">
</div>

| Camada | Tecnologias |
| --- | --- |
| Back-end | PHP, Laravel, Eloquent ORM, Composer |
| Front-end | Blade, HTML, Tailwind CSS, Alpine.js, JavaScript, Vite, npm |
| Banco de dados | PostgreSQL, Neon |
| Infraestrutura | Docker, Apache, Render |
| Desenvolvimento | Visual Studio Code, Git, GitHub |

## Arquitetura

O sistema utiliza MVC (Model-View-Controller), separando a representação dos dados, as interfaces e o processamento das requisições. Utiliza recursos do Laravel como migrations, seeders, Form Requests, middlewares, observers, Eloquent e exclusão lógica.

```mermaid
flowchart LR
    A[Usuário] --> B[Rotas e middlewares]
    B --> C[Controller]
    C <--> D[Model]
    D <--> E[(PostgreSQL)]
    C --> F[View Blade]
    F --> A
```

## Modelagem do banco de dados

| Entidade | Finalidade |
| --- | --- |
| `health_units` | Unidades de saúde |
| `users` | Usuários e perfis |
| `patients` | Pacientes |
| `substances` | Catálogo de substâncias |
| `allergy_records` | Registros de alergias |
| `audit_logs` | Auditoria |

```mermaid
erDiagram
    HEALTH_UNITS ||--o{ USERS : vincula
    HEALTH_UNITS o|--o{ PATIENTS : referencia
    PATIENTS ||--o{ ALLERGY_RECORDS : possui
    SUBSTANCES ||--o{ ALLERGY_RECORDS : identifica
    USERS ||--o{ ALLERGY_RECORDS : registra
    USERS ||--o{ AUDIT_LOGS : realiza
    PATIENTS o|--o{ AUDIT_LOGS : associa
```

Diagrama simplificado dos principais relacionamentos. A estrutura utiliza chaves primárias e estrangeiras, restrições de unicidade, integridade referencial e exclusão lógica nas entidades aplicáveis.

## Segurança da informação

- Autenticação individual e controle de acesso por perfil.
- Armazenamento de senhas com hash.
- Proteção CSRF e validação de dados no servidor.
- Comunicação HTTPS no ambiente publicado.
- Gerenciamento de sessões autenticadas.
- Exclusão lógica e rastreabilidade das operações.
- Restrições de alteração dos registros de auditoria.

Esses mecanismos não representam certificação de segurança, homologação clínica ou comprovação de conformidade integral com a LGPD.

## Estrutura do projeto

```text
AlergTO/
├── app/             # Models, controllers, middlewares e observers
├── bootstrap/
├── config/
├── database/        # Migrations e seeders
├── docs/images/     # Imagens da documentação
├── public/
├── resources/       # Views Blade, CSS e JavaScript
├── routes/
├── storage/
├── tests/
├── .env.example
├── .gitignore
├── composer.json
├── Dockerfile
├── package.json
└── README.md
```

## Instalação e execução local

### Pré-requisitos

PHP 8.5 com as extensões exigidas pelo projeto, Composer, Node.js e npm compatíveis com Vite, PostgreSQL e Git.

### 1. Clonar e instalar dependências

```bash
git clone https://github.com/biancacrso/AlergTO.git
cd AlergTO
composer install
npm ci
```

### 2. Configurar o ambiente

Linux/macOS:

```bash
cp .env.example .env
```

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

```bash
php artisan key:generate
```

Crie um banco PostgreSQL exclusivo para desenvolvimento e ajuste o `.env`:

```dotenv
APP_NAME=AlergTO
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=alergto
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

Configure também as variáveis exigidas pelo seeder do usuário inicial, consultando `.env.example` e `database/seeders/UserSeeder.php`. Use credenciais próprias e uma senha forte.

### 3. Preparar o banco e executar

```bash
php artisan migrate
php artisan db:seed
npm run build
php artisan serve
```

Acesse `http://localhost:8000`.

> [!WARNING]
> Nunca versione arquivos `.env`, senhas, tokens ou chaves de acesso. Utilize exclusivamente dados fictícios em ambientes demonstrativos.

## Implantação

```mermaid
flowchart LR
    A[GitHub] --> B[Render]
    B --> C[Docker / Apache / Laravel]
    C <--> D[(Neon PostgreSQL)]
    E[Navegador] <-->|HTTPS| B
```

A aplicação é hospedada no Render em um contêiner Docker, com banco PostgreSQL hospedado no Neon. O ambiente demonstrativo utiliza uma base separada do ambiente de desenvolvimento.

## Testes e validação

Foram realizados testes manuais das principais funcionalidades, abrangendo autenticação, pacientes, alergias, substâncias, funcionalidades administrativas e auditoria, além da demonstração da aplicação publicada. A ampliação dos testes automatizados e as avaliações adicionais de segurança permanecem como etapas futuras.

## Documentação

O projeto conta com documento de especificação de requisitos, regras de negócio, modelagem, manual do usuário e apresentação acadêmica. A disponibilização pública desses materiais depende de revisão das informações e autorização dos responsáveis.

## Etapas de desenvolvimento

1. Identificação da problemática e definição da solução.
2. Levantamento de requisitos e regras de negócio.
3. Modelagem do banco de dados.
4. Implementação da aplicação e das interfaces.
5. Testes manuais e refinamento.
6. Implantação em nuvem.
7. Documentação e apresentação acadêmica.

## Melhorias futuras

- [ ] Ampliar a cobertura de testes automatizados.
- [ ] Aprimorar a acessibilidade das interfaces.
- [ ] Avaliar indicadores gerenciais e mecanismos adicionais de autenticação.
- [ ] Estudar interoperabilidade com sistemas de saúde e HL7 FHIR.
- [ ] Realizar avaliações adicionais de segurança, privacidade e requisitos legais e assistenciais.

## Contexto acadêmico

Instituto Federal do Tocantins (IFTO) - Campus Paraíso do Tocantins  
Bacharelado em Sistemas de Informação  
Linguagem e Técnicas de Programação III - 2026

## Desenvolvimento e créditos

Projeto desenvolvido em contexto acadêmico.

**Bianca Pereira Cardoso** - acadêmica de Sistemas de Informação e profissional de TI com atuação no ambiente hospitalar.

[GitHub](https://github.com/biancacrso)

## Licença

O código-fonte do AlergTO é disponibilizado publicamente para fins de transparência, estudo e avaliação técnica. Sua utilização, modificação e redistribuição estão condicionadas aos termos de licenciamento aplicáveis ao projeto.

---

<div align="center">

**AlergTO - Tecnologia a favor da segurança assistencial.**

Tocantins, Brasil - 2026.

</div>
