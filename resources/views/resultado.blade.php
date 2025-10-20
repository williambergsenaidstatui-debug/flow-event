<!-- resources/views/produtos/resultado.blade.php -->

<h1>Resultados da busca</h1>

@foreach($carros as $carro)
    <p>{{ $carro->nome }}</p>
@endforeach
