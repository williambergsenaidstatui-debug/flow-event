<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deletar Notícia</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"; rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .card-header {
            background-color: #8205ff !important;
        }
        .btn-primary {
            background-color: #8205ff;
            border-color: #8205ff;
        }
        .btn-primary:hover {
            background-color: #6b04cc;
            border-color: #6b04cc;
        }
    </style>
</head>
<body>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-12">
                <div class="card shadow-sm rounded">
                    <div class="card-header text-white">
                        <h5 class="mb-0">Deletar Notícia</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{route('apaga_reserva')}}" method="POST">
                            @csrf
                            <input type="text" id="id" name="id" hidden value="{{$reserva->id}}">
                              
                                <!-- Nome -->
                                <div class="mb-3">
                                    <label for="nome" class="form-label">Nome</label>
                                    <input type="text" name="nome" value="{{ $reserva->nome }}" id="nome" class="form-control form-control-sm"
                                        placeholder="Digite o nome" required>
                                </div>

                                <!-- Evento -->
                                <div class="mb-3">
                                    <label for="evento" class="form-label">Evento</label>
                                    <input type="text" name="evento"  value="{{ $reserva->evento }}" id="evento" class="form-control form-control-sm"
                                        placeholder="Digite o nome do evento" required>
                                </div>

                                <!-- Local -->
                                <div class="mb-3">
                                    <label for="local" class="form-label">Local</label>
                                    <input type="text" name="local"  value="{{ $reserva->local }}" id="local" class="form-control form-control-sm"
                                        placeholder="Digite o local" required>
                                </div>

                                <!-- Valor -->
                                <div class="mb-3">
                                    <label for="valor" class="form-label">Valor</label>
                                    <input type="text" name="valor"  value="R$ {{ number_format($reserva->valor, 2, ',', '.') }}" id="valor" class="form-control form-control-sm"
                                        placeholder="Digite o valor" required>
                                </div>

                                <!-- Horário -->
                                <div class="mb-3">
                                    <label for="horario" class="form-label">Horário</label>
                                    <input type="text" name="horario"  value="{{ \Carbon\Carbon::parse($reserva->horario)->format('d/m/Y H:i') }}" id="horario" class="form-control form-control-sm"
                                        placeholder="Digite o horário" required>
                                </div>
                                 
                              <!-- Botão -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-danger btn-sm">Deletar Notícia</button>
                            </div>
                        
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS (Bundle com Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>