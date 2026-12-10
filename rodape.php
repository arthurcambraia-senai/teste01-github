<?php
$anoAtual = date('Y');
$anoInicio = 2024;
$periodo = ($anoAtual > $anoInicio) ? "$anoInicio - $anoAtual" : "$anoAtual";
?>

<footer class="rodape">
  <div class="rodape-container">
    <div class="rodape-coluna">
      <h3>Minha Marca</h3>
      <p>Soluções simples e rápidas para o seu dia a dia.</p>
    </div>

    <div class="rodape-coluna">
      <h4>Links</h4>
      <ul>
        <li><a href="index.php">Início</a></li>
        <li><a href="sobre.php">Sobre</a></li>
        <li><a href="contato.php">Contato</a></li>
      </ul>
    </div>

    <div class="rodape-coluna">
      <h4>Contato</h4>
      <p>contato@exemplo.com.br</p>
    </div>
  </div>

  <div class="rodape-base">
    <p>&copy; <?= htmlspecialchars($periodo) ?> Minha Marca. Todos os direitos reservados.</p>
  </div>
</footer>
