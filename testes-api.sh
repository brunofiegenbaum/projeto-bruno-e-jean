set -euo pipefail
BASE="${API_BASE:-http://localhost:8000/api}"
BASE="${BASE%/}"
TOKEN="${API_TOKEN:-bruno-jean-aula}"
PHP="${PHP_BIN:-php}"
command -v "$PHP" >/dev/null || { printf 'PHP CLI não encontrado. Defina PHP_BIN.\n'; exit 1; }
ARQUIVO=$(mktemp)
if command -v cygpath >/dev/null; then ARQUIVO=$(cygpath -m "$ARQUIVO"); fi
USUARIO=""
VEICULO=""
TOTAL=0
limpar() {
    if [ -n "$VEICULO" ]; then curl -sS -o /dev/null -X DELETE -H "Authorization: Bearer $TOKEN" "$BASE/veiculos.php?id=$VEICULO" || true; fi
    if [ -n "$USUARIO" ]; then curl -sS -o /dev/null -X DELETE -H "Authorization: Bearer $TOKEN" "$BASE/usuarios.php?id=$USUARIO" || true; fi
    rm -f "$ARQUIVO"
}
trap limpar EXIT
json() {
    "$PHP" -r '$d=json_decode(file_get_contents($argv[1]),true); if(json_last_error()!==JSON_ERROR_NONE){fwrite(STDERR,"JSON inválido\n");exit(1);} $v=$d; foreach(explode(".",$argv[2]) as $k){if(!is_array($v)||!array_key_exists($k,$v)){exit(1);} $v=$v[$k];} if(is_array($v)||is_object($v)||$v===null){exit(1);} echo $v;' "$ARQUIVO" "$1"
}
conferir() {
    "$PHP" -r '$d=json_decode(file_get_contents($argv[1]),true); if(json_last_error()!==JSON_ERROR_NONE){exit(1);} $tipo=$argv[2]; if($tipo==="lista"){if(!is_array(json_decode(file_get_contents($argv[1])))){exit(1);}} elseif($tipo==="erro"){if(!isset($d["erro"])||!is_string($d["erro"])){exit(1);}} elseif(!isset($d[$tipo])){exit(1);}' "$ARQUIVO" "$1"
}
testar() {
    ESPERADO="$1"
    TIPO="$2"
    shift 2
    STATUS=$(curl -sS -o "$ARQUIVO" -w '%{http_code}' "$@")
    if [ "$STATUS" != "$ESPERADO" ]; then printf 'FALHOU: esperado %s, recebido %s\n' "$ESPERADO" "$STATUS"; "$PHP" -r 'echo file_get_contents($argv[1]);' "$ARQUIVO"; exit 1; fi
    conferir "$TIPO" || { printf 'FALHOU: JSON inesperado\n'; exit 1; }
    TOTAL=$((TOTAL + 1))
}
autorizado() {
    ESPERADO="$1"; TIPO="$2"; shift 2
    testar "$ESPERADO" "$TIPO" -H "Authorization: Bearer $TOKEN" -H 'Content-Type: application/json' "$@"
}
for RECURSO in usuarios veiculos; do
    testar 401 erro "$BASE/$RECURSO.php"
    testar 401 erro -H 'Authorization: Bearer errado' "$BASE/$RECURSO.php"
    autorizado 200 lista "$BASE/$RECURSO.php"
    autorizado 400 erro "$BASE/$RECURSO.php?id=abc"
    autorizado 400 erro "$BASE/$RECURSO.php?id%5B%5D=1"
    autorizado 404 erro "$BASE/$RECURSO.php?id=2147483647"
    autorizado 405 erro -X PATCH "$BASE/$RECURSO.php"
    autorizado 400 erro -X POST -d '{}' "$BASE/$RECURSO.php"
    autorizado 400 erro -X POST -d '{' "$BASE/$RECURSO.php"
    autorizado 400 erro -X PUT -d '{}' "$BASE/$RECURSO.php"
done
EMAIL="api-$(date +%s)-$RANDOM@exemplo.com"
DADOS="{\"nome\":\"Teste API\",\"email\":\"$EMAIL\"}"
autorizado 201 usuario -X POST -d "$DADOS" "$BASE/usuarios.php"
USUARIO=$(json usuario.id_usuario)
[[ "$USUARIO" =~ ^[1-9][0-9]*$ ]] || exit 1
autorizado 200 nome "$BASE/usuarios.php?id=$USUARIO"
[ "$(json nome)" = 'Teste API' ] || exit 1
autorizado 400 erro -X POST -d '{"nome":[],"email":"a@b.com"}' "$BASE/usuarios.php"
autorizado 400 erro -X POST -d "$DADOS" "$BASE/usuarios.php"
autorizado 200 usuario -X PUT -d "{\"nome\":\"Teste Editado\",\"email\":\"$EMAIL\"}" "$BASE/usuarios.php?id=$USUARIO"
[ "$(json usuario.nome)" = 'Teste Editado' ] || exit 1
DADOS="{\"id_usuario\":$USUARIO,\"marca\":\"Fiat\",\"modelo\":\"Teste API\",\"ano\":2020,\"preco\":12345.67,\"quilometragem\":100,\"foto\":null}"
autorizado 201 veiculo -X POST -d "$DADOS" "$BASE/veiculos.php"
VEICULO=$(json id_veiculo)
[[ "$VEICULO" =~ ^[1-9][0-9]*$ ]] || exit 1
autorizado 200 modelo "$BASE/veiculos.php?id=$VEICULO"
[ "$(json nome)" = 'Teste Editado' ] || exit 1
autorizado 409 erro -X DELETE "$BASE/usuarios.php?id=$USUARIO"
autorizado 400 erro -X POST -d '{"id_usuario":{},"marca":[],"modelo":"X","ano":2020,"preco":10}' "$BASE/veiculos.php"
autorizado 400 erro -X POST -d "{\"id_usuario\":$USUARIO,\"marca\":\"X\",\"modelo\":\"X\",\"ano\":2020,\"preco\":10,\"foto\":\"javascript:alert(1)\"}" "$BASE/veiculos.php"
autorizado 400 erro -X POST -d '{"id_usuario":2147483647,"marca":"X","modelo":"X","ano":2020,"preco":10}' "$BASE/veiculos.php"
autorizado 200 lista "$BASE/veiculos.php?busca=Teste%20API&preco_maximo=13000&ordem=menor"
"$PHP" -r '$d=json_decode(file_get_contents($argv[1]),true);foreach($d as $v){if($v["id_veiculo"]==$argv[2])exit(0);}exit(1);' "$ARQUIVO" "$VEICULO"
autorizado 200 lista "$BASE/veiculos.php?busca=Teste%20API&preco_maximo=1"
"$PHP" -r '$d=json_decode(file_get_contents($argv[1]),true);if($d!==[])exit(1);' "$ARQUIVO"
autorizado 400 erro "$BASE/veiculos.php?ordem=DROP"
autorizado 200 veiculo -X PUT -d "{\"id_usuario\":$USUARIO,\"marca\":\"Fiat\",\"modelo\":\"Atualizado\",\"ano\":2021,\"preco\":20000,\"quilometragem\":90}" "$BASE/veiculos.php?id=$VEICULO"
[ "$(json veiculo.modelo)" = 'Atualizado' ] || exit 1
autorizado 200 mensagem -X DELETE "$BASE/veiculos.php?id=$VEICULO"
autorizado 404 erro "$BASE/veiculos.php?id=$VEICULO"
VEICULO=""
autorizado 200 mensagem -X DELETE "$BASE/usuarios.php?id=$USUARIO"
autorizado 404 erro "$BASE/usuarios.php?id=$USUARIO"
USUARIO=""
testar 401 erro "$BASE/fotos.php"
autorizado 405 erro "$BASE/fotos.php"
autorizado 400 erro -X POST "$BASE/fotos.php"
printf '%s verificações HTTP e JSON passaram.\n' "$TOTAL"

