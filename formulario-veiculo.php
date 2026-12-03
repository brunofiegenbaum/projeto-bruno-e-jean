<main class="pagina-formulario" data-pagina="<?php echo $edicao ? 'editar' : 'cadastro'; ?>">
    <a class="link-voltar" href="listagem.php">Voltar aos veículos</a>
    <h1>
        <?php echo $edicao ? 'Editar veículo' : 'Anunciar veículo'; ?>
    </h1>
    <p id="mensagem" role="status" aria-live="polite">
    </p>
    <form id="formulario-veiculo" class="formulario-principal">
        <fieldset id="campos-veiculo" disabled>
            <legend>Informações do veículo</legend>
            <div class="form-grade">
                <div class="campo-largo">
                    <label for="id_usuario">Vendedor</label>
                    <select id="id_usuario" name="id_usuario" required>
                        <option value="">Carregando vendedores...</option>
                    </select>
                    <p>
                        <a href="usuarios.php">Cadastrar vendedor</a>
                    </p>
                </div>
                <div>
                    <label for="marca">Marca</label>
                    <input id="marca" name="marca" required maxlength="50">
                </div>
                <div>
                    <label for="modelo">Modelo</label>
                    <input id="modelo" name="modelo" required maxlength="50">
                </div>
                <div>
                    <label for="ano">Ano</label>
                    <input id="ano" name="ano" type="number" min="1900" step="1" required>
                </div>
                <div>
                    <label for="preco">Preço (R$)</label>
                    <input id="preco" name="preco" type="number" min="0.01" step="0.01" required>
                </div>
                <div class="campo-largo">
                    <label for="quilometragem">Quilometragem</label>
                    <input id="quilometragem" name="quilometragem" type="number" min="0" step="1" required>
                </div>
                <div class="campo-largo">
                    <label for="foto">Foto</label>
                    <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp">
                    <small>JPG, PNG ou WEBP, até 3 MB. Na edição, deixe vazio para manter a foto.</small>
                    <div id="foto-atual">
                    </div>
                </div>
            </div>
            <div class="acoes-formulario">
                <a class="botao-secundario" href="listagem.php">Cancelar</a>
                <button class="botao-primario" type="submit">Salvar anúncio</button>
            </div>
        </fieldset>
    </form>
</main>