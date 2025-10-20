<!-- resources/views/produtos/busca.blade.php -->

<form action="{{ route('carros.buscar') }}" method="GET">
    <input type="text" name="nome" placeholder="Digite o nome do carro">
    <button type="submit">Buscar</button>
</form>
