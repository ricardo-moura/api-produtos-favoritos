# Produtos Favoritos API

Esta API foi criada para exibir os produtos favoritos dos clientes.  
O projeto utiliza o framework **Laravel** (na versão definida no `composer.json`), com **Laravel Sail** para ambiente de desenvolvimento e **MySQL** como banco de dados.

## Pré-requisitos

- [Docker](https://www.docker.com/products/docker-desktop) instalado e em execução
- **Windows:** É necessário instalar o [Docker Desktop](https://www.docker.com/products/docker-desktop) e o [WSL2](https://learn.microsoft.com/pt-br/windows/wsl/install)
- [Composer](https://getcomposer.org/) instalado

## Como rodar o projeto

1. **Clone o repositório**
   ```sh
   git clone https://github.com/ricardo-moura/api-produtos-favoritos
   cd api-produtos-favoritos
   ```

2. **Instale as dependências do Composer**
   ```sh
   composer install
   ```

3. **Copie o arquivo de ambiente**
   ```sh
   cp .env.example .env
   ```

4. **Configure as variáveis de ambiente do banco de dados no `.env`**
   
   Certifique-se de que as seguintes variáveis estejam configuradas:
   ```
   DB_CONNECTION=mysql
   DB_HOST=mysql
   DB_PORT=3306
   DB_DATABASE=laravel
   DB_USERNAME=sail
   DB_PASSWORD=password
   ```

5. **Instale o Laravel Sail (caso não exista)**
   ```sh
   composer require laravel/sail --dev
   ```

6. **Suba os containers do Sail**  
   No terminal do WSL2 (Linux) ou terminal compatível, execute:
   ```sh
   ./vendor/bin/sail up -d
   ```

7. **Gere a chave da aplicação**
   ```sh
   ./vendor/bin/sail artisan key:generate
   ```

8. **Acesse o projeto**  
   O projeto estará disponível em [http://localhost](http://localhost).
