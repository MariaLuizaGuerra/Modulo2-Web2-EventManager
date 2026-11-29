# Gestor de Eventos Acadêmicos (EventManager)

Sistema web desenvolvido em **Laravel** para a avaliação final (3ª etapa) da disciplina de **Desenvolvimento Web 2** .


## Sobre o Projeto
O **EventManager** é uma plataforma acadêmica que permite o gerenciamento completo de eventos científicos e a submissão de trabalhos/artigos pelos participantes, contando com controle de permissões por papéis (Administrador e Usuário comum), gerenciamento de lixeira (Soft Deletes), validações avançadas (Form Requests) e geração de comprovantes em PDF.

---

## Funcionalidades e Requisitos Atendidos (Módulo 1 & Módulo 2)
- **CRUD Completo:** Cadastro, listagem, atualização e remoção de Eventos e Submissões de Trabalhos.
- **Upload de Arquivos:** Suporte a upload de imagens de capa para os eventos e arquivos PDF para os trabalhos submetidos.
- **Validação de Dados:** Uso de *Form Requests* para garantir a consistência e segurança dos dados enviados.
- **Soft Deletes (Lixeira):** Sistema de lixeira integrado tanto para eventos quanto para submissões, permitindo restaurar ou excluir registros permanentemente.
- **Controle de Acessos (Policies/Gates):** 
  - **Administrador:** Gerencia eventos, visualiza todas as submissões e tem acesso à lixeira geral.
  - **Usuário Comum:** Envia trabalhos e edita apenas as suas próprias submissões.
- **Módulo 1:** Geração de comprovante/relatório em PDF da submissão utilizando a biblioteca `barryvdh/laravel-dompdf`.
- **Interface Responsiva:** Desenvolvida com componentes **Blade** customizados, mensagens *Flash* para feedback dinâmico e estilização moderna com **Tailwind CSS**.

1. Administrador Mestre (master) — Nível Máximo
Gerenciamento de Usuários e Permissões: Possui acesso exclusivo à área de gestão de usuários, podendo visualizar todos os cadastrados e alterar seus níveis de acesso (promover usuários comuns a administradores ou rebaixar administradores).

Cadastro de Novos Administradores: É o único perfil autorizado a conceder privilégios administrativos no sistema.

Controle Total de Conteúdo: Pode criar, editar, excluir e restaurar eventos, categorias, locais e submissões.

2. Administradores (admin)
Gestão de Eventos: Podem cadastrar novos eventos, editar informações, gerenciar categorias e locais, além de enviar eventos para a lixeira ou restaurá-los.

Gestão de Submissões: Podem visualizar todas as submissões enviadas pelos participantes, avaliar trabalhos, gerar relatórios/PDFs e gerenciar exclusões.

Restrição de Hierarquia: Não possuem permissão para acessar o painel de usuários nem cadastrar outros administradores.

3. Usuários Comuns (user)
Visualização de Eventos: Podem navegar pelo sistema e visualizar todos os eventos disponíveis e seus detalhes.

Envio de Submissões: Podem submeter trabalhos/propostas para os eventos ativos, além de visualizar, editar ou excluir apenas as suas próprias submissões.

Restrição Administrativa: Não possuem acesso às áreas de criação/edição de eventos ou gerenciamento do sistema.

Acessos:

admin@teste - master
user@teste1.com - administrador
user@teste1.com - usuario comum

senha: password

## Como rodar o projeto localmente

Abra o terminal (Prompt de Comando / PowerShell) na pasta raiz do projeto e execute os comandos abaixo em sequência:

# 1. Instalar as dependências do PHP e do Frontend
composer install
npm install

# 2. Criar o arquivo de configuração de ambiente (.env)
# No Windows (CMD/PowerShell):
copy .env.example .env

# 3. Gerar a chave de segurança da aplicação
php artisan key:generate

# 4. Criar as tabelas no banco de dados (lembre-se de configurar o .env antes)
php artisan migrate

# 6. Compilar os arquivos de frontend (Vite) e iniciar o servidor
npm run build
php artisan serve

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=event_manager
DB_USERNAME=root
DB_PASSWORD=root

## Alterar versao php caso nescessario
arquivo : composer.json
"require": {
    "php": "^8.2",

Caso o arquivo composer.lock impeça a instalação, exclua-o e atualize as dependências "compser update"
