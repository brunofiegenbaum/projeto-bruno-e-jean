<?php require __DIR__ . '/cabecalho.php'; ?>
<main class="pagina-interna" data-pagina="usuarios">
    <h1>Vendedores</h1>
    <p id="mensagem" role="status" aria-live="polite">
    </p>
    <div class="usuarios-layout">
        <section class="painel-formulario">
            <h2 id="titulo-usuario">Novo vendedor</h2>
            <form id="formulario-usuario">
                <fieldset id="campos-usuario" disabled>
                    <legend>Dados do vendedor</legend>
                    <label for="nome">Nome</label>
                    <input id="nome" name="nome" required maxlength="100">
                    <label for="email">E-mail</label>
                    <input id="email" name="email" type="email" required maxlength="100">
                    <div class="acoes-formulario">
                        <button type="submit" class="botao-primario">Salvar vendedor</button>
                        <a class="botao-secundario" href="usuarios.php">Novo / cancelar</a>
                    </div>
                </fieldset>
            </form>
        </section>
        <section class="painel-usuarios">
            <h2>Vendedores cadastrados</h2>
            <div class="tabela-responsiva">
                <table>
                    <caption>Lista de vendedores</caption>
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody id="usuarios">
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</main>
<?php require __DIR__ . '/rodape.php'; ?>