# Marketplace de veículos — Bruno e Jean

Projeto da disciplina Desenvolvimento de Aplicações para Internet.

O sistema permite cadastrar vendedores e anunciar veículos. Cada vendedor pode ter vários veículos. As telas usam HTML, CSS e JavaScript, e os dados ficam no MySQL. O JavaScript conversa com a API em PHP usando `fetch` e `async/await`.

## Integrantes

- Bruno
- Jean

## Como rodar com XAMPP

1. Use PHP 8.1 ou mais recente e MySQL ou MariaDB.
2. Coloque a pasta do projeto em `C:/xampp/htdocs/projeto-bruno-e-jean`.
3. Inicie o Apache e o MySQL no XAMPP.
4. Importe `banco.sql` pelo phpMyAdmin. Ele cria o banco `projetosemestre`, as tabelas e cinco exemplos em cada tabela.
5. Confira os dados de conexão em `conexao.php`. O padrão local é servidor `localhost`, porta `3306`, usuário `root` e senha vazia.
6. Abra `http://localhost/projeto-bruno-e-jean/`.

As extensões PHP `pdo_mysql` e `fileinfo` precisam estar habilitadas. O upload usa a pasta `fotos`, criada pelo sistema. Ela precisa ter permissão de escrita. Os limites `upload_max_filesize` e `post_max_size` do PHP devem permitir uma foto de até 3 MB.

O SQL não apaga tabelas nem registros existentes. Os exemplos só são inseridos quando ainda não existem. Para uma instalação nova, use um banco sem tabelas antigas. O arquivo não faz migração de estruturas de versões anteriores.

Também é possível iniciar o servidor pela pasta do projeto:

```bash
php -S 127.0.0.1:8000
```

Nesse caso, abra `http://127.0.0.1:8000/`. O MySQL precisa estar ligado separadamente.

## Configuração

A conexão aceita as variáveis `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` e `DB_PASSWORD`. Os dados do banco ficam somente em `conexao.php`, não no JavaScript.

O token de demonstração é `bruno-jean-aula`. Ele está no `api.js`, e a API usa o mesmo valor quando `API_TOKEN` não foi definida. Se alterar `API_TOKEN`, altere também o valor em `api.js` e o token usado nos testes.

Esse token é público e serve para o exercício. Não é uma senha de usuário, não existe login e não há separação de permissões entre vendedores. Este projeto é uma demonstração para uso local. Não deve ser publicado como um marketplace real sem autenticação, autorização e configuração próprias de segurança.

## Telas

- `index.php`: início com os anúncios em cartões e filtros.
- `listagem.php`: tabela de veículos com detalhes, edição e exclusão.
- `anunciar.php`: cadastro de veículo.
- `editar.php`: edição de veículo.
- `anuncio.php`: detalhes de um anúncio.
- `usuarios.php`: cadastro, listagem, edição e exclusão de vendedores.
- `cabecalho.php` e `rodape.php`: menu e rodapé compartilhados.
- `formulario-veiculo.php`: formulário usado no cadastro e na edição.
- `style.css`: estilos e adaptação para celular.
- `marketplace.js`: carregamento das telas e operações de cadastro, edição e exclusão.
- `api.js`: chamadas à API.
- `tema.js`: troca entre tema claro e escuro.

## API

Todas as requisições precisam do cabeçalho `Authorization: Bearer bruno-jean-aula`. As respostas são JSON.

| Endereço | Método | O que faz |
| --- | --- | --- |
| `api/veiculos.php` | GET | Lista os veículos |
| `api/veiculos.php?id=1` | GET | Busca um veículo |
| `api/veiculos.php` | POST | Cadastra um veículo |
| `api/veiculos.php?id=1` | PUT | Atualiza um veículo |
| `api/veiculos.php?id=1` | DELETE | Exclui um veículo |
| `api/usuarios.php` | GET | Lista os vendedores |
| `api/usuarios.php?id=1` | GET | Busca um vendedor |
| `api/usuarios.php` | POST | Cadastra um vendedor |
| `api/usuarios.php?id=1` | PUT | Atualiza um vendedor |
| `api/usuarios.php?id=1` | DELETE | Exclui um vendedor sem veículos vinculados |
| `api/fotos.php` | POST | Recebe uma foto no campo `foto`, com `multipart/form-data` |

O GET de veículos aceita `busca`, `preco_maximo` e `ordem`. A ordem pode ser `recentes`, `menor` ou `maior`. A busca por marca e modelo é feita no SQL com `LIKE` e parâmetros.

Os códigos usados são `200` para sucesso, `201` para cadastro, `400` para dados inválidos, `401` para token ausente ou inválido, `404` para registro não encontrado e `405` para método não permitido. A exclusão de vendedor com veículos retorna `409`. Uma falha inesperada no banco retorna `500`, sem mostrar os dados da conexão.

## Testes

O script `exemplo.php` testa os dois DAOs com uma transação. Os registros criados por ele são desfeitos no final. Execute pelo terminal:

```bash
php exemplo.php
```

Para testar as rotas, use Bash, cURL e PHP CLI. Com o servidor PHP na porta 8000:

```bash
bash testes-api.sh
```

Com o projeto no XAMPP:

```bash
API_BASE=http://localhost/projeto-bruno-e-jean/api bash testes-api.sh
```

Se o PHP não estiver no PATH, informe o executável:

```bash
PHP_BIN=C:/xampp/php/php.exe API_BASE=http://localhost/projeto-bruno-e-jean/api bash testes-api.sh
```

O script confere os códigos HTTP e o conteúdo JSON. Ele cria seus próprios registros para testar o CRUD e tenta removê-los ao terminar. Não usa os registros de exemplo para testar exclusão.

## Requisitos do projeto

| Requisito | Onde está |
| --- | --- |
| 1. Criação do banco | `banco.sql` |
| 2. Duas tabelas relacionadas por chave estrangeira | `usuarios` e `veiculos` em `banco.sql` |
| 3. Cinco registros de exemplo em cada tabela | `banco.sql` |
| 4. Conexão PDO centralizada | `conexao.php` |
| 5. DAO com inserir, listar, buscarPorId, atualizar e excluir | `UsuarioDAO.php` e `VeiculoDAO.php` |
| 6. SQL com `prepare`, `execute` e parâmetros `?` | Os dois DAOs e as consultas da API |
| 7. API JSON com GET, POST, PUT e DELETE | `api/veiculos.php` |
| 8. Verificação de Bearer token | `api/comum.php` |
| 9. Códigos HTTP | `api/comum.php`, `api/veiculos.php` e `api/usuarios.php` |
| 10. Validação no servidor | `api/veiculos.php`, `api/usuarios.php` e `api/comum.php` |
| 11. Início, listagem, cadastro e edição | `index.php`, `listagem.php`, `anunciar.php` e `editar.php` |
| 12. Menu e rodapé iguais | `cabecalho.php` e `rodape.php` |
| 13. CSS externo, Flexbox/Grid e celular | `style.css` |
| 14. `fetch` com `async/await` consumindo a própria API | `api.js` e `marketplace.js` |
| 15. Tabela montada pelo JS, com Editar e Excluir | `listagem.php` e `marketplace.js` |
| 16. Confirmação antes de excluir | `botaoExcluir` em `marketplace.js` |
| 17. Mensagens de sucesso e erro na página | `mensagem` em `marketplace.js` |
| 18. Select de vendedores carregado pela API | `prepararVeiculo` em `marketplace.js` |
| 19. cURL para rotas e erros | `testes-api.sh` |
| 20. Tema, integrantes, execução e requisitos | Este README |

Recurso extra implementado: filtro com `GET ?busca=` e `LIKE` no SQL.
