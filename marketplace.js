function elemento(tipo, texto = '', classe = '') {
    const novo = document.createElement(tipo);
    novo.textContent = texto;
    novo.className = classe;
    return novo;
}

function mensagem(texto, erro = false) {
    const aviso = document.getElementById('mensagem');
    aviso.textContent = texto;
    aviso.className = erro ? 'mensagem-erro' : 'mensagem-status';
}

function idDaUrl(obrigatorio = true) {
    const valor = new URLSearchParams(location.search).get('id');
    if (valor === null && !obrigatorio) return null;
    if (!/^[1-9]\d*$/.test(valor || '') || !Number.isSafeInteger(Number(valor))) {
        throw new Error('ID inválido. Volte à lista e escolha um registro.');
    }
    return Number(valor);
}

function link(texto, pagina, id) {
    const novo = elemento('a', texto);
    novo.href = pagina + '?id=' + encodeURIComponent(id);
    return novo;
}

function fotoVeiculo(caminho, classe) {
    if (!/^fotos\/[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$/i.test(caminho || '')) {
        return elemento('div', 'Sem foto', classe === 'foto-detalhe' ? 'foto-detalhe-vazia' : 'foto-sem-imagem');
    }
    const foto = elemento('img', '', classe);
    foto.src = caminho;
    foto.alt = 'Foto do veículo';
    foto.loading = 'lazy';
    foto.addEventListener('error', () => foto.replaceWith(elemento('div', 'Foto indisponível', 'foto-sem-imagem')), { once: true });
    return foto;
}

function dinheiro(valor) {
    return Number(valor).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}

function botaoExcluir(recurso, id, remover) {
    const botao = elemento('button', 'Excluir', 'botao-perigo');
    botao.type = 'button';
    botao.addEventListener('click', async () => {
        if (botao.disabled || !confirm('Deseja realmente excluir este registro?')) return;
        botao.disabled = true;
        botao.textContent = 'Excluindo...';
        try {
            const resultado = await chamarApi(recurso, 'DELETE', null, { id });
            remover();
            mensagem(resultado.mensagem || 'Registro excluído com sucesso.');
        } catch (erro) {
            mensagem(erro.message, true);
        } finally {
            botao.disabled = false;
            botao.textContent = 'Excluir';
        }
    });
    return botao;
}

async function carregarVeiculos(tabela) {
    const formulario = document.getElementById('filtros');
    const destino = document.getElementById('veiculos');
    let carregando = false;
    async function carregar() {
        if (carregando) return;
        carregando = true;
        const botoes = formulario.querySelectorAll('button');
        botoes.forEach(botao => botao.disabled = true);
        destino.setAttribute('aria-busy', 'true');
        destino.replaceChildren();
        mensagem('Carregando veículos...');
        try {
            const parametros = Object.fromEntries(new FormData(formulario));
            const veiculos = await chamarApi('veiculos', 'GET', null, parametros);
            for (const veiculo of veiculos) {
                const nome = veiculo.marca + ' ' + veiculo.modelo;
                if (tabela) {
                    const linha = elemento('tr');
                    for (const valor of [nome, veiculo.ano, dinheiro(veiculo.preco), veiculo.quilometragem + ' km', veiculo.nome]) {
                        linha.append(elemento('td', valor));
                    }
                    const acoes = elemento('td', '', 'acoes-veiculo');
                    acoes.append(link('Detalhes', 'anuncio.php', veiculo.id_veiculo), link('Editar', 'editar.php', veiculo.id_veiculo));
                    acoes.append(botaoExcluir('veiculos', veiculo.id_veiculo, () => {
                        linha.remove();
                        if (!destino.children.length) estadoVazioTabela(destino, 6, 'Nenhum veículo encontrado.');
                    }));
                    linha.append(acoes);
                    destino.append(linha);
                } else {
                    const cartao = elemento('article', '', 'cartao-veiculo');
                    const detalhe = link('', 'anuncio.php', veiculo.id_veiculo);
                    detalhe.className = 'link-cartao';
                    detalhe.append(fotoVeiculo(veiculo.foto, 'foto-anuncio'));
                    const dados = elemento('div', '', 'dados-anuncio');
                    dados.append(elemento('strong', dinheiro(veiculo.preco), 'preco-anuncio'), elemento('h3', nome), elemento('p', veiculo.ano + ' • ' + veiculo.quilometragem + ' km'), elemento('p', 'Vendedor: ' + veiculo.nome, 'vendedor-cartao'));
                    detalhe.append(dados);
                    const acoes = elemento('div', '', 'rodape-cartao');
                    acoes.append(link('Detalhes', 'anuncio.php', veiculo.id_veiculo), link('Editar', 'editar.php', veiculo.id_veiculo));
                    cartao.append(detalhe, acoes);
                    destino.append(cartao);
                }
            }
            mensagem(veiculos.length ? veiculos.length + ' anúncio(s) encontrado(s).' : 'Nenhum veículo encontrado. Experimente outros filtros.');
            if (tabela && !veiculos.length) estadoVazioTabela(destino, 6, 'Nenhum veículo encontrado.');
        } catch (erro) {
            mensagem(erro.message, true);
        } finally {
            carregando = false;
            botoes.forEach(botao => botao.disabled = false);
            destino.setAttribute('aria-busy', 'false');
        }
    }
    formulario.addEventListener('submit', evento => { evento.preventDefault(); carregar(); });
    formulario.addEventListener('reset', () => setTimeout(carregar, 0));
    await carregar();
}

function estadoVazioTabela(destino, colunas, texto) {
    const linha = elemento('tr');
    const celula = elemento('td', texto);
    celula.colSpan = colunas;
    linha.append(celula);
    destino.append(linha);
}

async function prepararVeiculo(edicao) {
    const formulario = document.getElementById('formulario-veiculo');
    const campos = document.getElementById('campos-veiculo');
    const id = edicao ? idDaUrl() : null;
    let fotoAtual = null;
    let salvando = false;
    mensagem('Carregando formulário...');
    const usuarios = await chamarApi('usuarios');
    const selecao = formulario.elements.id_usuario;
    selecao.replaceChildren(elemento('option', 'Selecione um vendedor'));
    selecao.firstChild.value = '';
    for (const usuario of usuarios) {
        const opcao = elemento('option', usuario.nome);
        opcao.value = usuario.id_usuario;
        selecao.append(opcao);
    }
    if (edicao) {
        const veiculo = await chamarApi('veiculos', 'GET', null, { id });
        for (const nome of ['id_usuario', 'marca', 'modelo', 'ano', 'preco', 'quilometragem']) formulario.elements[nome].value = veiculo[nome];
        fotoAtual = veiculo.foto || null;
        if (fotoAtual) document.getElementById('foto-atual').append(fotoVeiculo(fotoAtual, 'miniatura'));
    }
    if (!usuarios.length) {
        mensagem('Cadastre um vendedor antes de anunciar um veículo.', true);
        return;
    }
    campos.disabled = false;
    mensagem('');
    formulario.addEventListener('submit', async evento => {
        evento.preventDefault();
        if (salvando || !formulario.reportValidity()) return;
        const dados = {
            id_usuario: Number(selecao.value),
            marca: formulario.elements.marca.value.trim(),
            modelo: formulario.elements.modelo.value.trim(),
            ano: Number(formulario.elements.ano.value),
            preco: Number(formulario.elements.preco.value),
            quilometragem: Number(formulario.elements.quilometragem.value),
            foto: fotoAtual
        };
        const arquivo = formulario.elements.foto.files[0];
        if (!dados.marca || !dados.modelo) { mensagem('Informe marca e modelo.', true); return; }
        if (arquivo && (arquivo.size > 3000000 || !['image/jpeg', 'image/png', 'image/webp'].includes(arquivo.type))) {
            mensagem('Use uma foto JPG, PNG ou WEBP de até 3 MB.', true);
            return;
        }
        salvando = true;
        campos.disabled = true;
        mensagem('Salvando anúncio...');
        let salvo = false;
        try {
            if (arquivo) {
                const envio = new FormData();
                envio.append('foto', arquivo);
                const resultadoFoto = await chamarApi('fotos', 'POST', envio);
                fotoAtual = resultadoFoto.foto;
                dados.foto = fotoAtual;
                formulario.elements.foto.value = '';
                document.getElementById('foto-atual').replaceChildren(fotoVeiculo(fotoAtual, 'miniatura'));
            }
            const resultado = await chamarApi('veiculos', edicao ? 'PUT' : 'POST', dados, edicao ? { id } : {});
            salvo = true;
            mensagem(resultado.mensagem || 'Anúncio salvo com sucesso.');
            document.getElementById('mensagem').append(document.createTextNode(' '), link('Ver anúncio', 'anuncio.php', resultado.id_veiculo || id));
        } catch (erro) {
            mensagem(erro.message, true);
        } finally {
            salvando = false;
            campos.disabled = salvo;
        }
    });
}

async function carregarDetalhes() {
    const id = idDaUrl();
    mensagem('Carregando anúncio...');
    const veiculo = await chamarApi('veiculos', 'GET', null, { id });
    const painelFoto = elemento('section', '', 'painel-foto');
    painelFoto.append(fotoVeiculo(veiculo.foto, 'foto-detalhe'));
    const painel = elemento('section', '', 'painel-detalhes');
    painel.append(elemento('h2', veiculo.marca + ' ' + veiculo.modelo), elemento('strong', dinheiro(veiculo.preco), 'preco-detalhe'));
    for (const texto of ['Ano: ' + veiculo.ano, 'Quilometragem: ' + veiculo.quilometragem + ' km', 'Vendedor: ' + veiculo.nome, 'E-mail: ' + veiculo.email]) painel.append(elemento('p', texto));
    const acoes = elemento('div', '', 'acoes-veiculo');
    acoes.append(link('Editar', 'editar.php', id), botaoExcluir('veiculos', id, () => {
        document.getElementById('detalhes').replaceChildren();
        document.getElementById('mensagem').append(document.createTextNode(' '));
    }));
    painel.append(acoes);
    document.getElementById('detalhes').append(painelFoto, painel);
    mensagem('');
}

async function prepararUsuarios() {
    const id = idDaUrl(false);
    const formulario = document.getElementById('formulario-usuario');
    const campos = document.getElementById('campos-usuario');
    const destino = document.getElementById('usuarios');
    let salvando = false;
    async function listar() {
        const usuarios = await chamarApi('usuarios');
        destino.replaceChildren();
        for (const usuario of usuarios) {
            const linha = elemento('tr');
            linha.append(elemento('td', usuario.nome), elemento('td', usuario.email));
            const acoes = elemento('td', '', 'acoes-veiculo');
            acoes.append(link('Editar', 'usuarios.php', usuario.id_usuario), botaoExcluir('usuarios', usuario.id_usuario, () => {
                linha.remove();
                if (id === Number(usuario.id_usuario)) campos.disabled = true;
                if (!destino.children.length) estadoVazioTabela(destino, 3, 'Nenhum vendedor cadastrado.');
            }));
            linha.append(acoes);
            destino.append(linha);
        }
        if (!usuarios.length) estadoVazioTabela(destino, 3, 'Nenhum vendedor cadastrado.');
    }
    mensagem('Carregando vendedores...');
    await listar();
    if (id !== null) {
        const usuario = await chamarApi('usuarios', 'GET', null, { id });
        formulario.elements.nome.value = usuario.nome;
        formulario.elements.email.value = usuario.email;
        document.getElementById('titulo-usuario').textContent = 'Editar vendedor';
    }
    campos.disabled = false;
    mensagem('');
    formulario.addEventListener('submit', async evento => {
        evento.preventDefault();
        if (salvando || !formulario.reportValidity()) return;
        const dados = { nome: formulario.elements.nome.value.trim(), email: formulario.elements.email.value.trim() };
        if (!dados.nome || !dados.email) { mensagem('Preencha nome e e-mail.', true); return; }
        salvando = true;
        campos.disabled = true;
        mensagem('Salvando vendedor...');
        try {
            const resultado = await chamarApi('usuarios', id === null ? 'POST' : 'PUT', dados, id === null ? {} : { id });
            if (id === null) formulario.reset();
            mensagem(resultado.mensagem || 'Vendedor salvo com sucesso.');
            try { await listar(); } catch (erro) { mensagem('Vendedor salvo, mas a lista não pôde ser atualizada. Recarregue a página.', true); }
        } catch (erro) {
            mensagem(erro.message, true);
        } finally {
            salvando = false;
            campos.disabled = false;
        }
    });
}

async function iniciarPagina() {
    const pagina = document.querySelector('[data-pagina]')?.dataset.pagina;
    try {
        if (pagina === 'inicio' || pagina === 'listagem') await carregarVeiculos(pagina === 'listagem');
        if (pagina === 'cadastro' || pagina === 'editar') await prepararVeiculo(pagina === 'editar');
        if (pagina === 'detalhes') await carregarDetalhes();
        if (pagina === 'usuarios') await prepararUsuarios();
    } catch (erro) {
        mensagem(erro.message, true);
    }
}

iniciarPagina();
