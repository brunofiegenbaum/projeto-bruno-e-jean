const tokenApi = 'bruno-jean-aula';

async function chamarApi(recurso, metodo = 'GET', dados = null, parametros = {}) {
    const endereco = new URL('api/' + recurso + '.php', window.location.href);
    for (const [nome, valor] of Object.entries(parametros)) {
        if (valor !== '' && valor !== null) endereco.searchParams.set(nome, valor);
    }
    const opcoes = {
        method: metodo,
        headers: { Accept: 'application/json', Authorization: 'Bearer ' + tokenApi }
    };
    if (dados instanceof FormData) {
        opcoes.body = dados;
    } else if (dados !== null) {
        opcoes.headers['Content-Type'] = 'application/json';
        opcoes.body = JSON.stringify(dados);
    }
    let resposta;
    try {
        resposta = await fetch(endereco, opcoes);
    } catch (erro) {
        throw new Error('Não foi possível conectar à API. Tente novamente.');
    }
    let resultado;
    try {
        resultado = await resposta.json();
    } catch (erro) {
        throw new Error('A API não retornou uma resposta JSON válida.');
    }
    if (!resposta.ok) throw new Error(resultado.mensagem || resultado.erro || 'Não foi possível realizar a operação.');
    return resultado;
}
