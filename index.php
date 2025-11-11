<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Calculadora mini</title>
	<style>
		* {
			margin: 0;
			padding: 0;
			box-sizing: border-box;
		}
		body {
			font-family: 'Segoe UI', system-ui, sans-serif;
			background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
			min-height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 20px;
		}
		article {
			background: rgba(255, 255, 255, 0.05);
			backdrop-filter: blur(20px);
			border: 1px solid rgba(255, 255, 255, 0.1);
			border-radius: 24px;
			padding: 40px;
			box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
			max-width: 700px;
			width: 100%;
		}
		h1 {
			color: #00d4ff;
			margin-bottom: 30px;
			text-align: center;
			font-size: 2rem;
			text-shadow: 0 0 20px rgba(0, 212, 255, 0.5);
		}
		form {
			display: flex;
			flex-direction: column;
			gap: 12px;
			margin-bottom: 30px;
		}
		.inputs-row {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 12px;
		}
		input {
			padding: 14px 18px;
			background: rgba(0, 212, 255, 0.08);
			border: 1px solid rgba(0, 212, 255, 0.3);
			border-radius: 12px;
			font-size: 1.1rem;
			color: #e0f7ff;
			transition: all 0.3s;
		}
		input:focus {
			outline: none;
			border-color: #00d4ff;
			box-shadow: 0 0 20px rgba(0, 212, 255, 0.3);
		}
		input::placeholder {
			color: rgba(224, 247, 255, 0.4);
		}
		button {
			width: 100%;
			background: linear-gradient(135deg, #00d4ff 0%, #0099cc 100%);
			color: #0f2027;
			border: none;
			padding: 14px 30px;
			border-radius: 12px;
			font-size: 1.1rem;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.3s;
			box-shadow: 0 4px 20px rgba(0, 212, 255, 0.3);
		}
		button:hover {
			transform: translateY(-2px);
			box-shadow: 0 6px 30px rgba(0, 212, 255, 0.5);
		}
		button:active {
			transform: translateY(0);
		}
		ul {
			list-style: none;
		}
		li {
			padding: 16px;
			margin-bottom: 10px;
			background: rgba(0, 212, 255, 0.08);
			border: 1px solid rgba(0, 212, 255, 0.2);
			border-radius: 12px;
			display: flex;
			justify-content: space-between;
			align-items: center;
			color: #e0f7ff;
		}
		strong {
			color: #00d4ff;
		}
		.resultado {
			color: #00d4ff;
			font-weight: 700;
			font-size: 1.2rem;
			text-shadow: 0 0 10px rgba(0, 212, 255, 0.5);
		}
		@media (max-width: 600px) {
			article {
				padding: 30px 20px;
			}
			h1 {
				font-size: 1.6rem;
			}
			.inputs-row {
				grid-template-columns: 1fr;
			}
			input, button {
				font-size: 1rem;
				padding: 12px 16px;
			}
			.resultado {
				font-size: 1.1rem;
			}
		}
	</style>
</head>
<body>
	<?php
	$a = isset($_POST['a']) ? floatval($_POST['a']) : 45;
	$b = isset($_POST['b']) ? floatval($_POST['b']) : 8;

	$suma = $a + $b;
	$resta = $a - $b;
	$multiplicacion = $a * $b;
	$division = $b != 0 ? $a / $b : 0;
	$modulo = $b != 0 ? $a % $b : 0;

	$acumulado = $a;
	$acumulado += $b;
	?>

	<article>
		<h1>🧮 Calculadora Mini</h1>
		<form method="POST">
			<div class="inputs-row">
				<input type="number" name="a" value="<?= $a ?>" step="any" placeholder="Primer número" required>
				<input type="number" name="b" value="<?= $b ?>" step="any" placeholder="Segundo número" required>
			</div>
			<button type="submit">Calcular</button>
		</form>
		<ul>
			<li><strong>Suma:</strong> <span class="resultado"><?= $suma ?></span></li>
			<li><strong>Resta:</strong> <span class="resultado"><?= $resta ?></span></li>
			<li><strong>Multiplicación:</strong> <span class="resultado"><?= $multiplicacion ?></span></li>
			<li><strong>División:</strong> <span class="resultado"><?= number_format($division, 2) ?></span></li>
			<li><strong>Módulo:</strong> <span class="resultado"><?= $modulo ?></span></li>
			<li><strong>Acumulado (a += b):</strong> <span class="resultado"><?= $acumulado ?></span></li>
		</ul>
	</article>
</body>
</html>