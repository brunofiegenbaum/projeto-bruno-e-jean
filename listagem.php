<?php require __DIR__ . '/cabecalho.php'; ?>
<div class="layout-marketplace">
    <aside class="menu-lateral">
        <h2>Filtros</h2>
        <form id="filtros" class="filtros">
            <label for="busca">Pesquisar veículos</label>
            <input id="busca" name="busca" type="search" placeholder="Marca ou modelo">
            <label for="preco_maximo">Preço máximo</label>
            <input id="preco_maximo" name="preco_maximo" type="number" min="0.01" step="0.01">
            <label for="ordem">Ordenar por</label>
            <select id="ordem" name="ordem">
                <option value="recentes">Mais recentes</option>
                <option value="menor">Menor preço</option>
                <option value="maior">Maior preço</option>
            </select>
            <button class="botao-primario" type="submit">Aplicar filtros</button>
            <button class="botao-secundario" type="reset">Limpar filtros</button>
        </form>
    </aside>
    <main class="conteudo-marketplace" data-pagina="listagem">
        <h1>Lista de veículos</h1>
        <p>
            <a href="anunciar.php">Cadastrar veículo</a>
        </p>
        <p id="mensagem" role="status" aria-live="polite">
        </p>
        <div class="tabela-responsiva">
            <table>
                <caption>Veículos anunciados</caption>
                <thead>
                    <tr>
                        <th>Veículo</th>
                        <th>Ano</th>
                        <th>Preço</th>
                        <th>Quilometragem</th>
                        <th>Vendedor</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody id="veiculos">
                </tbody>
            </table>
        </div>
    </main>
</div>
<?php require __DIR__ . '/rodape.php'; ?>