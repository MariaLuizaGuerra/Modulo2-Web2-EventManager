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

