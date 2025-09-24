<?php
  $nome  = $_POST['nome']; //pegando os dados do formulário
  $cell  = $_POST['cell'];
  $email = $_POST['email'];
  $cpf   = $_POST['cpf'];
  $chave = 'abc_dev_WwCJ3R05duTTSXhDPx1uK1N5';

  $curl = curl_init();

  curl_setopt_array($curl, [
    CURLOPT_URL => "https://api.abacatepay.com/v1/customer/create",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => "POST",
    CURLOPT_POSTFIELDS => json_encode([ //alocação das variáveis do formulário para o json
      'name'      => $nome,
      'cellphone' => $cell,
      'email'     => $email,
      'taxId'     => $cpf
    ]),
    CURLOPT_HTTPHEADER => [
      "Authorization: " . $chave,
      "Content-Type: application/json"
    ],
  ]);

  $response = curl_exec($curl); //retorno dos dados do abacatepay
  $err = curl_error($curl); //retorno do erro do abacatepay

  curl_close($curl);
  
  if ($err) {
    echo "cURL Error #:" . $err; //exibição do erro retornado pelo abacate pay
  } else {
$data = json_decode($response, true);
if (isset($data['data']['id'])) {
    $id = $data['data']['id']; //extração do id do cliente
    echo"<h2>Cliente Criado com sucesso</h2>";
    //header("Location: registro.html"); //redirecionar para a proxima pagina

      //inicio cria a cobrança
      $curl = curl_init();

    curl_setopt_array($curl, [
      CURLOPT_URL => "https://api.abacatepay.com/v1/billing/create",
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => "",
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 30,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => "POST",
      CURLOPT_POSTFIELDS => json_encode([
        'frequency' => 'ONE_TIME',
        'methods' => [
            'PIX'
        ],
        'products' => [
            [
                    'externalId' => '479', //id para achar o produto posterioemente em no banco de dados
                    'name' => 'teste',
                    'description' => 'primeiro teste de produto.',
                    'quantity' => 1,
                    'price' => 2000
            ]
        ],
        'returnUrl' => 'http://localhost/EEP/PIC/registro.html', //onde sera direcionado ao clicar em voltar
        'completionUrl' => 'http://localhost/EEP/PIC/final.php', //onde sera direcionado ao finalizar o pagamento
        'customerId' => $id,
        'customer' => [
            'name' => $nome,
            'cellphone' => $cell,
            'email' => $email,
            'taxId' => $cpf
        ],
        'allowCoupons' => null,
        'coupons' => [
            'ABKT10',
            'ABKT5',
            'PROMO10'
        ],
        'externalId' => ''
      ]),
      CURLOPT_HTTPHEADER => [
        "Authorization: " . $chave,
        "Content-Type: application/json"
      ],
    ]);

    $response2 = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);

    if ($err) {
      echo "cURL Error #:" . $err;
    } else {
    $data2 = json_decode($response2,true);
    if(isset($data2['data']['url'])) {
      $url = $data2['data']['url'];
      header('Location: ' . $url);
    }
    }
      //fim da cobrança
} else {
    echo "<h2>Não foi possível recuperar o ID do cliente. Tente novamente!</h2>"; //Ao não conseguir identificar o id do cliente criado
}
  }
  echo "<button onclick='history.back()'>Voltar</button>"; //botão para retorno do site
?>