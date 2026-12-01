</div> <!-- fim container -->

<nav class="nav-bottom">
    <a href="dashboard.php" class="<?= $paginaAtual === 'dashboard.php' ? 'active' : '' ?>">
        <span class="icon">🏠︎</span>
        Início
    </a>
    <a href="movimentacoes.php" class="<?= $paginaAtual === 'movimentacoes.php' ? 'active' : '' ?>">
        <span class="icon">$$$</span>
        Movimentações
    </a>
    <a href="categorias.php" class="<?= $paginaAtual === 'categorias.php' ? 'active' : '' ?>">
        <span class="icon">🗁</span>
        Categorias
    </a>
    <a href="relatorios.php" class="<?= $paginaAtual === 'relatorios.php' ? 'active' : '' ?>">
        <span class="icon">🕮</span>
        Relatórios
    </a>
</nav>

</body>
</html>
