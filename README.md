# BaseDados

Aplicação web académica em PHP/PDO (**HealthCare Center**) para pesquisar pacientes pelo prefixo do nome numa base de dados relacional (originalmente desenvolvida para MySQL no servidor académico `db.ist.utl.pt`).

## Estrutura do repositório

- `index.php` — página inicial com formulário de pesquisa de paciente por nome (`POST` para `search.php`).
- `search.php` — executa a pesquisa por prefixo na tabela `patient` com *prepared statements* e apresenta os resultados num `<select>`.
- `connection.php` — inicializa a ligação PDO a partir de variáveis de ambiente.
- `.env.example` — modelo de variáveis de ambiente necessárias (sem credenciais reais).

## Finalidade e fluxo da pesquisa

1. O utilizador introduz o primeiro nome (ou prefixo do nome) do paciente em `index.php`.
2. O formulário envia o campo `name` via `POST` para `search.php`.
3. `search.php` consulta os registos da tabela `patient` cujo campo `name` começa pelo texto introduzido (`LIKE :prefix ESCAPE '!'`, ordenados alfabeticamente) e apresenta as opções correspondentes.

## Esquema de base de dados (inferido)

O repositório não inclui ficheiros DDL/SQL originais. Com base na consulta executada em `search.php`, o esquema mínimo esperado é uma tabela `patient` com a coluna `name`:

```sql
CREATE TABLE patient (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## Configuração do ambiente

Configure as variáveis de ambiente (ver `.env.example`):

| Variável | Obrigatória | Descrição |
| --- | --- | --- |
| `DB_HOST` | Sim (salvo se `DB_DSN` estiver definido) | Endereço do servidor MySQL/MariaDB |
| `DB_PORT` | Não | Porta do servidor (omissão do driver: `3306`) |
| `DB_NAME` | Sim (salvo se `DB_DSN` estiver definido) | Nome da base de dados |
| `DB_USER` | Sim (salvo se `DB_DSN` estiver definido) | Utilizador da base de dados |
| `DB_PASSWORD` | Não | Palavra-passe da base de dados |
| `DB_DSN` | Não | DSN PDO completo para sobrepor a configuração MySQL (útil para testes locais com SQLite) |

### Execução local

Com PHP (>= 8.0) e extensão `pdo_mysql` (ou `pdo_sqlite` para testes locais):

```bash
DB_HOST=127.0.0.1 DB_PORT=3306 DB_NAME=healthcare DB_USER=healthcare_user DB_PASSWORD=segredo \
  php -S 127.0.0.1:8080
```

Ou via Docker (Linux, macOS e Windows):

```bash
docker run --rm -p 8080:8080 -v "$PWD:/app" -w /app \
  -e DB_HOST=host.docker.internal -e DB_NAME=healthcare -e DB_USER=healthcare_user -e DB_PASSWORD=segredo \
  php:8.3-cli php -S 0.0.0.0:8080
```

## Limitações conhecidas e avisos de segurança

- **Sem autenticação, controlo de acesso nem proteção CSRF:** trata-se de um projeto académico mínimo; antes de qualquer utilização com dados reais de saúde é necessário definir e implementar autenticação, autorização, HTTPS e proteção CSRF.
- **Formulário de seleção em `search.php` sem ação de destino:** o `<form>` em `search.php` apresenta apenas a lista de pacientes encontrados e não aponta para uma página de detalhe/submissão.
- **Histórico Git:** uma versão anterior de `connection.php` continha credenciais em texto limpo no histórico do repositório; caso essa conta ainda esteja ativa, a palavra-passe deve ser rodada e o histórico purgado.