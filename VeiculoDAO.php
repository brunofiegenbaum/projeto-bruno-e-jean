<?php
class VeiculoDAO
{
    private $conexao;

    function __construct($conexao)
    {
        $this->conexao = $conexao;
    }

    function listar($busca = '', $precoMaximo = null, $ordem = 'recentes')
    {
        $sql = 'SELECT veiculos.*, usuarios.nome FROM veiculos INNER JOIN usuarios ON veiculos.id_usuario = usuarios.id_usuario WHERE 1 = 1';
        $valores = [];
        if ($busca !== '') {
            $sql .= " AND CONCAT(veiculos.marca, ' ', veiculos.modelo) LIKE ?";
            $valores[] = '%' . $busca . '%';
        }
        if ($precoMaximo !== null) {
            $sql .= ' AND veiculos.preco <= ?';
            $valores[] = $precoMaximo;
        }
        $ordens = [
            'recentes' => 'veiculos.id_veiculo DESC',
            'menor' => 'veiculos.preco ASC, veiculos.id_veiculo DESC',
            'maior' => 'veiculos.preco DESC, veiculos.id_veiculo DESC'
        ];
        $sql .= ' ORDER BY ' . ($ordens[$ordem] ?? $ordens['recentes']);
        $comando = $this->conexao->prepare($sql);
        $comando->execute($valores);
        return $comando->fetchAll();
    }

    function buscarPorId($id)
    {
        $comando = $this->conexao->prepare('SELECT veiculos.*, usuarios.nome, usuarios.email FROM veiculos INNER JOIN usuarios ON veiculos.id_usuario = usuarios.id_usuario WHERE veiculos.id_veiculo = ?');
        $comando->execute([$id]);
        return $comando->fetch();
    }

    function inserir($id_usuario, $marca, $modelo, $ano, $preco, $quilometragem, $foto)
    {
        $comando = $this->conexao->prepare('INSERT INTO veiculos (id_usuario, marca, modelo, ano, preco, quilometragem, foto) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $comando->execute([$id_usuario, $marca, $modelo, $ano, $preco, $quilometragem, $foto]);
        return (int) $this->conexao->lastInsertId();
    }

    function atualizar($id, $id_usuario, $marca, $modelo, $ano, $preco, $quilometragem, $foto)
    {
        $comando = $this->conexao->prepare('UPDATE veiculos SET id_usuario = ?, marca = ?, modelo = ?, ano = ?, preco = ?, quilometragem = ?, foto = ? WHERE id_veiculo = ?');
        $comando->execute([$id_usuario, $marca, $modelo, $ano, $preco, $quilometragem, $foto, $id]);
        return $comando->rowCount();
    }

    function excluir($id)
    {
        $comando = $this->conexao->prepare('DELETE FROM veiculos WHERE id_veiculo = ?');
        $comando->execute([$id]);
        return $comando->rowCount();
    }
}

