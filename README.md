# PayFlow Systems

Sistema web simples para gestão e pagamento de ordens de compra, desenvolvido como parte do projeto acadêmico de Gerência de Projetos.

## 📋 Sobre o Projeto

O **PayFlow Systems** é um sistema web desenvolvido para automatizar o fluxo de pagamento de ordens de compra, desde a criação até a liquidação. O projeto atende aos requisitos da disciplina de Gerência de Projetos e implementa os 6 requisitos funcionais definidos no escopo.

### Equipe #5
- **Gerente do Projeto:** Vinicius
- **Desenvolvedor/Documentação:** Misael
- **Desenvolvedor:** Paulo
- **Documentação:** Josué

### Patrocinador
- **Prof. M.e Sandro Alencar Fernandes**

## 🎯 Objetivos

- Implementar um sistema web para gestão e pagamento de ordens de compra
- Automatizar o fluxo desde a criação até a liquidação
- Reduzir riscos operacionais e acelerar pagamentos
- Melhorar a rastreabilidade e governança do processo

## ✨ Funcionalidades Implementadas

### RF01: Módulo de Cadastro e Gestão de Fornecedores
- Listagem de fornecedores cadastrados
- Formulário de cadastro/edição com validação
- Visualização de dados dos fornecedores (Nome, CNPJ, Email)
- Edição de fornecedores existentes
- Exclusão de fornecedores (com confirmação e exclusão em cascata de ordens de compra associadas)

### RF02: Formulário de Criação e Submissão de Ordens de Compra
- Criação de novas ordens de compra
- Seleção de fornecedor
- Definição de valor e descrição
- Campo de observações

### RF03: Workflow de Aprovação Multinível (Simulado)
- Visualização de status das ordens
- Função de aprovação de ordens pendentes
- Acompanhamento do fluxo de aprovação

### RF04: Integração com ERP (Simulado)
- Endpoint simulado para lançamento de pagamentos
- Estrutura preparada para integração futura

### RF05: Painel Visual (Dashboard) de Status das Ordens
- Estatísticas gerais (total de ordens, fornecedores, valor total)
- Gráfico de barras com status das ordens
- Listagem de ordens recentes
- Cards informativos com métricas principais

### RF06: Geração de Relatórios de Compras por Período
- Filtros por data (início e fim)
- Filtro por status
- Resumo do período com métricas
- Detalhamento por fornecedor
- Opções de exportação (PDF, Excel) e impressão

## 🛠️ Tecnologias Utilizadas

- **PHP 7.4+** - Backend e lógica de negócio (com extensão `php-pgsql`)
- **JavaScript (ES6+)** - Interatividade e funcionalidades do frontend
- **CSS3** - Estilização e design responsivo
- **HTML5** - Estrutura das páginas

## 📁 Estrutura do Projeto

```
payflow-systems/
├── index.php              # Arquivo principal com roteamento
├── css/
│   └── style.css         # Estilos globais do sistema
├── js/
│   └── main.js           # Funcionalidades JavaScript
├── includes/
│   ├── db_connection.php # Configuração de conexão com o banco de dados
│   ├── dashboard.php     # Página do dashboard
│   ├── fornecedores.php  # Gestão de fornecedores
│   ├── ordens.php        # Gestão de ordens de compra
│   └── relatorios.php    # Geração de relatórios
├── database.sql          # Script SQL para criação do banco de dados e tabelas
└── README.md             # Documentação do projeto
```

## 🚀 Como Executar

### Requisitos
- PHP 7.4 ou superior
- Servidor web (Apache, Nginx) ou PHP built-in server
- Servidor PostgreSQL (com o módulo `php-pgsql` instalado e habilitado)

### Configuração do Banco de Dados

1.  **Instale o módulo PHP para PostgreSQL:** Certifique-se de que a extensão `php-pgsql` está instalada e habilitada no seu PHP. No Ubuntu, por exemplo, você pode instalar com `sudo apt install php-pgsql` e reiniciar o servidor web.
2.  **Crie o banco de dados:** No seu servidor PostgreSQL (via `psql`, pgAdmin, ou linha de comando), crie um banco de dados chamado `payflow_db`.
3.  **Importe o script SQL:** Conecte-se ao banco de dados `payflow_db` e execute o conteúdo do arquivo `database.sql`. Isso criará as tabelas `fornecedores` e `ordens_compra` e as preencherá com dados iniciais.
    *   Exemplo via `psql`:
        ```bash
        psql -U seu_usuario -d payflow_db -f caminho/para/database.sql
        ```
4.  **Verifique as credenciais:** No arquivo `includes/db_connection.php`, certifique-se de que as credenciais do banco de dados (`$user`, `$password`) estão corretas para sua instalação PostgreSQL (padrão do PostgreSQL: usuário `postgres`, senha pode ser vazia ou definida durante a instalação).

### Instalação

1. Clone ou baixe o projeto para seu servidor web:
```bash
cd /var/www/html/
# ou copie os arquivos para o diretório do seu servidor
```

2. Execute o servidor PHP built-in (para desenvolvimento):
```bash
cd payflow-systems
php -S localhost:8000
```

3. Acesse no navegador:
```
http://localhost:8000
```

## 💡 Características Técnicas

### Armazenamento de Dados
- **PostgreSQL:** Os dados são persistidos em um banco de dados PostgreSQL.
- **Script SQL:** Um arquivo `database.sql` é fornecido para criar as tabelas e popular com dados iniciais.
- **Conexão:** Utiliza a extensão `pg_connect` do PHP para conexão e operações com o banco de dados.

### Design e UX
- **Responsivo:** Layout adaptável para desktop, tablet e mobile
- **Moderno:** Design clean com gradientes e sombras suaves
- **Interativo:** Animações e transições suaves
- **Acessível:** Cores contrastantes e hierarquia visual clara

### Funcionalidades JavaScript
- Modais dinâmicos para formulários
- Notificações toast para feedback ao usuário
- Filtros em tempo real
- Formatação automática de campos (CNPJ, valores)
- Validação de formulários

## 📊 Dados de Exemplo

O sistema será inicializado com dados de exemplo ao importar o `database.sql` para o seu banco de dados MySQL.

## 🔒 Segurança

**Nota:** Este é um protótipo acadêmico sem implementação de:
- Autenticação de usuários
- Criptografia de dados
- Proteção contra SQL Injection (implementação básica com `pg_escape_string` e `pg_query_params`)
- Proteção contra XSS (implementação básica com `htmlspecialchars`)

## 📝 Limitações Conhecidas

- Não possui autenticação de usuários
- Exportação de PDF/Excel não implementada (apenas simulada)
- Integração com ERP simulada

## 🎓 Contexto Acadêmico

Este projeto foi desenvolvido como parte da disciplina de **Gerência de Projetos** com os seguintes marcos:

- **Iniciação:** Termo de Abertura do Projeto (16/09/2025)
- **Planejamento:** Plano de Gerenciamento aprovado (23/09/2025)
- **Execução:** Status Reports e desenvolvimento (14/10/2025)
- **Encerramento:** Projeto entregue (21/10/2025)

### Orçamento Simulado
- **Total:** R$ 150.000,00
- Desenvolvimento de Software: R$ 90.000,00
- Licenças e Integrações: R$ 30.000,00
- Treinamentos: R$ 15.000,00
- Reserva de contingência: R$ 15.000,00

## 📄 Licença

Projeto acadêmico desenvolvido para fins educacionais.
Paulo vitor Ricken 
Vinícius Macedo 
Josué Mass
Misael Sardá
---

**Equipe #5** | Projeto de Gerência de Projetos | 2025

