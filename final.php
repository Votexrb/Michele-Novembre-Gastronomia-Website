<?php
$chave = 'abc_dev_WwCJ3R05duTTSXhDPx1uK1N5'; //chave API do abacatepay
$curl = curl_init();

curl_setopt_array($curl, [
  CURLOPT_URL => "https://api.abacatepay.com/v1/billing/list",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "GET",
  CURLOPT_HTTPHEADER => [
    "Authorization: " . $chave
  ],
]);
$response = curl_exec($curl); //retorno do servidor
$err = curl_error($curl); //verificação de erros
curl_close($curl);
if ($err) {
  echo "cURL Error #:" . $err;
} else {
  $data = json_decode($response, true); //decodificação do array retornado pelo servidor
  //$clientes = [];
  foreach ($data['data'] as $cob) { //formatação do array data para um outro array mais simplificado (clientes)
      if ($cob['status'] == "PAID") {
          $regs = [
              "nome" => $cob['customer']['metadata']['name'],
              "email" => $cob['customer']['metadata']['email'],
              "cpf" => $cob['customer']['metadata']['taxId'],
              "produto_id" => $cob['products'][0]["externalId"]
          ];
          $clientes['data'][] = $regs;
      }
  }
  echo "<h1>PAGAMENTO FEITO COM SUCESSO!</h1>";
  //var_dump($clientes);
  include 'conexao.php';
    foreach($clientes['data'] as $sqlin) //passando as variaveis do array clientes para o banco de dados sql
    {
      $sql = "INSERT INTO clientes (nome, email, cpf, id_prod)
      VALUES ('" . $sqlin['nome'] . "','" . $sqlin['email'] . "','" . $sqlin['cpf'] . "','" . $sqlin['produto_id'] . "')"; // codigo SQL
      $mysqli->query($sql);
    }
}
?>