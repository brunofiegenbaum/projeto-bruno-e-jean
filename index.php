<?php require __DIR__ . '/cabecalho.php'; ?>
<div class="layout-marketplace">
    <aside class="menu-lateral">
        <h2>Marketplace</h2>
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
    <main class="conteudo-marketplace" data-pagina="inicio">
        <h1>Veículos à venda</h1>
        <p>
            <a href="listagem.php">Ver todos os veículos</a>
        </p>
        <p id="mensagem" role="status" aria-live="polite">
        </p>
        <div id="veiculos" class="grade-veiculos">
        </div>
    </main>
</div>
<?php require __DIR__ . '/rodape.php'; ?>