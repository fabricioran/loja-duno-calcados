<footer class="site-footer">
    <div class="container duno-footer-inner grid grid-cols-1 md:grid-cols-3 gap-8">
        <a class="duno-footer-brand" href="{{ route('home') }}" aria-label="DUNO Calçados - início">
            <x-duno-logo />
        </a>
        <p class="duno-footer-slogan">
            Conforto para acompanhar o seu ritmo.<br>
            Estilo para ir mais longe.
        </p>
        <nav class="duno-footer-links" aria-label="Links do rodapé">
            <h2>Encontre seu caminho</h2>
            <a href="{{ route('vitrine') }}">Ver todos os calçados</a>
            <a href="{{ route('carrinho.index') }}">Minha sacola</a>
        </nav>
    </div>
    <div class="container duno-footer-bottom flex flex-col md:flex-row justify-between">
        <p>© {{ date('Y') }} DUNO Calçados. Todos os direitos reservados.</p>
        <p>Compra demonstrativa — pagamento não processado.</p>
    </div>
</footer>
