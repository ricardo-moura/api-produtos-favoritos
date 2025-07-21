# API de Produtos favoritos

API RESTful robusta e escalável, para gerenciar os produtos favoritos de clientes.

A solução permite registrar os produtos favoritos de cada cliente, garantindo que um mesmo produto não seja duplicado para o mesmo cliente.

## Arquitetura da API

### Padrões arquiteturais

A API foi desenvolvida seguindo uma **arquitetura em camadas** com separação de responsabilidades:

- **Controllers**: Responsáveis por receber requisições HTTP e orquestrar as operações
- **Services**: Contêm a lógica de negócio e integração com APIs externas
- **Repositories**: Abstraem o acesso aos dados, implementando o padrão Repository
- **Models**: Representam as entidades do domínio com relacionamentos Eloquent
- **Resources**: Formatam as respostas da API de forma consistente
- **Requests**: Validam e sanitizam dados de entrada

### Tecnologias utilizadas
- **Laravel**: Framework PHP robusto e elegante
- **MySQL**: Banco de dados relacional
- **Docker/Sail**: Containerização e ambiente de desenvolvimento
- **Eloquent ORM**: Mapeamento objeto-relacional
- **Laravel Resources**: Transformação de dados para API
- **Form Request Validation**: Validação robusta de dados

### Estrutura do Projeto

```
app/
├── Http/
│   ├── Controllers/Api/     # Controllers da API
│   ├── Requests/           # Validação de requisições
│   └── Resources/          # Formatação de respostas
├── Models/                 # Modelos Eloquent
├── Repositories/           # Padrão Repository
│   ├── Interfaces/         # Contratos dos repositórios
│   └── Eloquent/          # Implementações Eloquent
└── Services/              # Lógica de negócio
    └── Integracoes/       # Integrações externas
```

## Modelagem de Dados

### Entidades Principais

#### Cliente
- `id`: Identificador único
- `nome`: Nome do cliente
- `email`: Email único do cliente
- `created_at/updated_at`: Timestamps automáticos

#### Produto
- `id`: Identificador único
- `produto_externo_id`: ID do produto na API externa
- `titulo`: Nome do produto
- `preco`: Preço do produto
- `descricao`: Descrição detalhada
- `categoria`: Categoria do produto
- `image`: URL da imagem
- `taxa_avaliacao`: Avaliação média
- `quantidade_avaliacao`: Número de avaliações
- `created_at/updated_at`: Timestamps automáticos

### Relacionamentos

- **Cliente ↔ Produto**: Relacionamento Many-to-Many através da tabela pivot `cliente_produto`
- Permite que um cliente tenha múltiplos produtos favoritos
- Um produto pode ser favorito de múltiplos clientes

## Padrão RESTful

A API segue os princípios REST:

### Recursos e Endpoints

| Método | Endpoint | Descrição | Status Code |
|--------|----------|-----------|-------------|
| `GET` | `/api/clientes` | Lista todos os clientes | 200 |
| `POST` | `/api/clientes` | Cria um novo cliente | 201 |
| `GET` | `/api/clientes/{id}` | Exibe um cliente específico | 200/404 |
| `PUT` | `/api/clientes/{id}` | Atualiza um cliente | 200/404 |
| `DELETE` | `/api/clientes/{id}` | Remove um cliente | 204/404 |
| `GET` | `/api/clientes/{id}/produtos-favoritos` | Lista produtos favoritos | 200 |
| `POST` | `/api/clientes/{id}/produtos-favoritos` | Adiciona produto favorito | 201 |
| `GET` | `/api/clientes/{id}/produtos-favoritos/{produto}` | Exibe produto favorito | 200/404 |
| `DELETE` | `/api/clientes/{id}/produtos-favoritos/{produto}` | Remove produto favorito | 204/404 |

## Performance e escalabilidade

### Por que esta API é performática?

1. **Repository pattern**: Abstração do acesso a dados permite otimizações futuras
3. **Paginação nativa**: Implementada com `BasePaginationRequest` (1-100 itens por página)
4. **Validação eficiente**: Request classes validam dados antes do processamento
5. **Resources**: Formatação de dados otimizada e consistente

### Por que é escalável?

1. **Arquitetura em camadas**: Facilita manutenção e evolução
2. **Injeção de dependência**: Baixo acoplamento entre componentes
3. **Interfaces**: Permite troca de implementações sem impacto
6. **API Stateless**: Não mantém estado entre requisições

## Testando a API

### Pré-requisitos
Certifique-se de que a API esteja rodando em `http://localhost` (porta padrão do Sail).

### 1. Gerenciamento de clientes

#### Listar todos os clientes
```bash
curl -X GET "http://localhost/api/clientes" \
  -H "Accept: application/json"
```

#### Criar um novo cliente
```bash
curl -X POST "http://localhost/api/clientes" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "nome": "João Silva",
    "email": "joao@exemplo.com"
  }'
```

#### Buscar cliente específico
```bash
curl -X GET "http://localhost/api/clientes/1" \
  -H "Accept: application/json"
```

#### Atualizar cliente
```bash
curl -X PUT "http://localhost/api/clientes/1" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "nome": "João Santos",
    "email": "joao.santos@exemplo.com"
  }'
```

#### Deletar cliente
```bash
curl -X DELETE "http://localhost/api/clientes/1" \
  -H "Accept: application/json"
```

### 2. Gerenciamento de produtos favoritos

#### Listar produtos favoritos de um cliente
```bash
curl -X GET "http://localhost/api/clientes/1/produtos-favoritos" \
  -H "Accept: application/json"
```

#### Listar com paginação
```bash
curl -X GET "http://localhost/api/clientes/1/produtos-favoritos?per_page=10&page=1" \
  -H "Accept: application/json"
```

#### Adicionar produto aos favoritos
```bash
curl -X POST "http://localhost/api/clientes/1/produtos-favoritos" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "produto_externo_id": "123"
  }'
```

#### Buscar produto favorito específico
```bash
curl -X GET "http://localhost/api/clientes/1/produtos-favoritos/1" \
  -H "Accept: application/json"
```

#### Remover produto dos favoritos
```bash
curl -X DELETE "http://localhost/api/clientes/1/produtos-favoritos/1" \
  -H "Accept: application/json"
```

### 3. Exemplos de respostas

#### Sucesso - Lista de clientes
```json
{
  "data": [
    {
      "id": 1,
      "nome": "João Silva",
      "email": "joao@exemplo.com",
      "created_at": "2025-07-21T14:30:00.000000Z",
      "updated_at": "2025-07-21T14:30:00.000000Z"
    }
  ],
  "links": {
    "first": "http://localhost/api/clientes?page=1",
    "last": "http://localhost/api/clientes?page=1",
    "prev": null,
    "next": null
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 1,
    "per_page": 15,
    "to": 1,
    "total": 1
  }
}
```

#### Erro de Validação
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": [
      "The email field is required."
    ]
  }
}
```

## Como rodar o projeto

### Pré-requisitos

- [Docker](https://www.docker.com/products/docker-desktop) instalado e em execução
- **Windows:** É necessário instalar o [Docker Desktop](https://www.docker.com/products/docker-desktop) e o [WSL2](https://learn.microsoft.com/pt-br/windows/wsl/install)
- [Composer](https://getcomposer.org/) instalado

### Passo a Passo

1. **Clone o repositório**
   ```bash
   git clone https://github.com/ricardo-moura/api-produtos-favoritos
   cd api-produtos-favoritos
   ```

2. **Instale as dependências do Composer**
   ```bash
   composer install
   ```

3. **Copie o arquivo de ambiente**
   ```bash
   cp .env.example .env
   ```

4. **Configure as variáveis de ambiente do banco de dados no `.env`**

   Certifique-se de que as seguintes variáveis estejam configuradas:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=mysql
   DB_PORT=3306
   DB_DATABASE=laravel
   DB_USERNAME=sail
   DB_PASSWORD=password
   ```

5. **Instale o Laravel Sail (caso não exista)**
   ```bash
   composer require laravel/sail --dev
   ```

6. **Suba os containers do Sail**
   No terminal do WSL2 (Linux) ou terminal compatível, execute:
   ```bash
   ./vendor/bin/sail up -d
   ```

7. **Gere a chave da aplicação**
   ```bash
   ./vendor/bin/sail artisan key:generate
   ```

8. **Execute as migrações do banco de dados**
   ```bash
   ./vendor/bin/sail artisan migrate
   ```

9. **Execute os seeders (opcional)**
   ```bash
   ./vendor/bin/sail artisan db:seed
   ```

### Comandos Úteis
- **Parar os containers**: `./vendor/bin/sail down`
- **Ver logs**: `./vendor/bin/sail logs`
- **Acessar container**: `./vendor/bin/sail shell`
- **Executar testes**: `./vendor/bin/sail test`

### Acessos
- **API**: http://localhost
- **MySQL**: localhost:3306 (usuário: `sail`, senha: `password`)


## Próximos Passos

- Implementar autenticação com Laravel Sanctum
- Adicionar documentação Swagger/OpenAPI
- Implementar cache Redis
- Adicionar testes automatizados
---
