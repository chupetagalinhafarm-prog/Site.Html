

<?php

session_start();

// Array com todos os produtos disponíveis
$todosOsProdutos = [
    'Doritos' => 5.99, 
    'Coca Cola' => 3.99, 
    'Batata Chips' => 4.99, 
    'Pipoca' => 2.99, 
    'Pepsi' => 3.99,
    'Pão' => 2.99,
    'ContraFile' => 19.99,
    'Maça' => 3.99,
    'Banana' => 2.99,
    'Leite' => 4.99,
    'Queijo' => 8.99,
    'Detergente' => 2.99,
    'Sabão' => 3.99,
    'Desinfetante' => 4.99,
    'Água Sanitaria' => 2.99
];

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

function AdicionarCarrinho($nomeProduto) {
    global $todosOsProdutos;
    $_SESSION['carrinho'][] = $nomeProduto;
}

function ListaComum($lista, $titulo) {


    echo '<h3>' . $titulo . ':</h3>';

    echo '<ul>';

    foreach($lista as $item) {
        echo '<li>' . $item['nome'] . ' - R$ ' . number_format($item['preço'], 2, ',', '.') . '</li>';
        echo ' <form method="POST" style="display:inline;">
                        <input type="hidden" name="produto" value="' . $item['nome'] . '">
                        <button type="submit" name="add">Adicionar ao carrinho</button>
                </form>';       
                    
    }       
    echo '</ul>';
}

if ($_SERVER['REQUEST_METHOD']=='POST') {
        if (isset($_POST ['Petiscos'])) {
            
            $Petiscos = [
            ['nome' => 'Doritos', 'preço' => 5.99], 
            ['nome' => 'Coca Cola', 'preço' => 3.99], 
            ['nome' => 'Batata Chips', 'preço' => 4.99] , 
            ['nome' => 'Pipoca', 'preço' => 2.99], 
            ['nome' => 'Pepsi', 'preço' => 3.99]
            ];

            function VerPetiscos($Petiscos) {
                ListaComum($Petiscos, 'Petiscos');
            }

            VerPetiscos($Petiscos);
        }
        elseif (isset($_POST['Perecíveis'])) {
            $Pereciveis = [
                ['nome' => 'Pão', 'preço' => 2.99],
                ['nome' => 'ContraFile', 'preço' => 19.99],
                ['nome' => 'Maça', 'preço' => 3.99],
                ['nome' => 'Banana', 'preço' => 2.99],
                ['nome' => 'Leite', 'preço' => 4.99],
                ['nome' => 'Queijo', 'preço' => 8.99]
            ];
            
            function VerPereciveis($Pereciveis) {
                ListaComum($Pereciveis, 'Perecíveis');
            }
            VerPereciveis($Pereciveis);
        }   
        elseif (isset($_POST['Limpeza'])) {
            $Limpeza = [
                ['nome' => 'Detergente', 'preço' => 2.99],
                ['nome' => 'Sabão', 'preço' => 3.99],
                ['nome' => 'Desinfetante', 'preço' => 4.99],
                ['nome' => 'Água Sanitaria', 'preço' => 2.99]
            ];

            function VerLimpeza($Limpeza) {
                ListaComum($Limpeza, 'Limpeza');
            }
            VerLimpeza($Limpeza);
        }
        elseif (isset($_POST['Carrinho'])) {
            global $todosOsProdutos;
            echo '<h3>Carrinho:</h3>';

            if (empty($_SESSION['carrinho'])) {
                echo '<p>O carrinho está vazio.</p>';
            } else {
                echo '<ul>';
                $total = 0;
                foreach ($_SESSION['carrinho'] as $nomeProduto) {
                    $preco = $todosOsProdutos[$nomeProduto];
                    $total += $preco;
                    echo '<li>' . $nomeProduto . ' - R$ ' . number_format($preco, 2, ',', '.') .
                        ' <form method="POST" style="display:inline;">
                            <input type="hidden" name="produto" value="' . $nomeProduto . '">
                            <button type="submit" name="remover">Remover</button>
                        </form></li>';       
                }
                echo '</ul>';
                
                echo '<h3>Total: R$ ' . number_format($total, 2, ',', '.') . '</h3>';
            }

        }
        elseif (isset($_POST['add'])) {
            $produto = $_POST['produto'];
            AdicionarCarrinho($produto);
            echo '<p>Produto adicionado ao carrinho: ' . $produto . '</p>';
        }
        elseif (isset($_POST['remover'])) {
            $produto = $_POST['produto'];
            if (($key = array_search($produto, $_SESSION['carrinho'])) !== false) {
                unset($_SESSION['carrinho'][$key]);
                echo '<p>Produto removido do carrinho: ' . $produto . '</p>';
            }
        }
       
}

?>
    
</body>
</html>

