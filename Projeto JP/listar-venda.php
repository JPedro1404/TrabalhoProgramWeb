<h1>Listar Venda</h1>
<?php
	$sql = "SELECT * FROM venda AS ven INNER JOIN cliente AS cli ON ven.cliente_id_cliente = cli.id_cliente INNER JOIN funcionario AS func ON ven.funcionario_id_funcionario = func.id_funcionario INNER JOIN modelo AS mo ON ven.modelo_id_modelo = mo.id_modelo";

	$res = $conn->query($sql);

	$qtd = $res->num_rows;

	if($qtd > 0){
		print "<p>Encontrou <b>$qtd</b> resultado(s).</p>";
		print "<table class='table table-bordered table-striped table-hover'>";
		print "<tr>";
		print "<th>#</th>";
		print "<th>Cliente</th>";
		print "<th>Funcionário</th>";
		print "<th>Modelo</th>";
		print "<th>Data</th>";
		print "<th>Valor</th>";
		print "<th>Ações</th>";
		print "</tr>";
		while( $row = $res->fetch_object() ){
			print "<tr>";
			print "<td>".$row->id_venda."</td>";
			print "<td>".$row->nome_cliente."</td>";
			print "<td>".$row->nome_funcionario."</td>";
			print "<td>".$row->nome_modelo."</td>";
			print "<td>".$row->data_venda."</td>";
			print "<td>".$row->valor_venda."</td>";
			print "<td>
						<button class='btn btn-success' onclick=\"location.href='?page=editar-venda&id_venda=".$row->id_venda."';\">Editar</button>
						<button class='btn btn-danger' onclick=\"if(confirm('Tem certeza que deseja excluir?')){location.href='?page=salvar-venda&acao=excluir&id_venda=".$row->id_venda."';}else{false;}\">Excluir</button>
					</td>";
			print "</tr>";
		}
		print "</table";
	}else{
		print "<p>Não encontrou resultado.</p>";
	}
?>