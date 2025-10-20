<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Reservas</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #0c0c0c, #1a1a1a);
            color: #f0f0f0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        header {
            text-align: center;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #00ff88, #00cc6a);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .subtitle {
            color: #aaa;
            font-size: 1.1rem;
        }

        .main-content {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
        }

        .form-section {
            flex: 1;
            min-width: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .form-container {
            background: #111;
            border-radius: 16px;
            padding: 40px 35px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .form-container h2 {
            color: #f0f0f0;
            margin-bottom: 25px;
            text-align: center;
            font-size: 1.8rem;
        }

        .form-container form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            width: 100%;
        }

        .form-container label {
            color: #f0f0f0;
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 0.25rem;
            display: block;
        }

        .form-container input, .form-container select, .form-container textarea {
            width: 100%;
            padding: 12px 16px;
            background: #1a1a1a;
            border: 1.5px solid #333;
            border-radius: 8px;
            color: #fff;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-container input:focus, .form-container select:focus, .form-container textarea:focus {
            outline: none;
            border-color: #00ff88;
            box-shadow: 0 0 0 2px rgba(0, 255, 136, 0.2);
        }

        .form-container .input-error {
            color: #ff6b6b;
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .reserve-button {
            background: linear-gradient(135deg, #00ff88, #00cc6a);
            color: #000;
            border: none;
            border-radius: 12px;
            padding: 14px 24px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(0, 255, 136, 0.2);
            margin-top: 10px;
        }

        .reserve-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 255, 136, 0.4);
            background: linear-gradient(135deg, #00ff88, #00ffaa);
        }

        .table-section {
            flex: 1;
            min-width: 300px;
        }

        .table-container {
            background: #111;
            border-radius: 16px;
            padding: 30px;
            width: 100%;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            max-height: 600px;
            overflow-y: auto;
        }

        .table-container h2 {
            color: #f0f0f0;
            margin-bottom: 25px;
            text-align: center;
            font-size: 1.8rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        th {
            color: #00ff88;
            font-weight: 600;
        }

        tr:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .edit-btn, .delete-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .edit-btn {
            background: rgba(0, 255, 136, 0.2);
            color: #00ff88;
        }

        .edit-btn:hover {
            background: rgba(0, 255, 136, 0.3);
        }

        .delete-btn {
            background: rgba(255, 107, 107, 0.2);
            color: #ff6b6b;
        }

        .delete-btn:hover {
            background: rgba(255, 107, 107, 0.3);
        }

        .empty-table {
            text-align: center;
            color: #aaa;
            padding: 40px 0;
        }

        @media (max-width: 767px) {
            .form-container {
                padding: 30px 25px;
            }
            
            .main-content {
                flex-direction: column;
            }
        }

        .status-message {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }

        .success {
            background: rgba(0, 255, 136, 0.1);
            color: #00ff88;
            border: 1px solid rgba(0, 255, 136, 0.3);
        }

        .error {
            background: rgba(255, 107, 107, 0.1);
            color: #ff6b6b;
            border: 1px solid rgba(255, 107, 107, 0.3);
        }

       
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Sistema de Reservas</h1>
            <p class="subtitle">Gerencie suas reservas de forma simples e eficiente</p>
        </header>

        <div class="main-content">
            <!-- FORMULÁRIO DE RESERVA -->
          <div class="form-section">
        <div class="form-container">
            <form method="POST" action="{{ route('salvar_Reserva') }}">
                @csrf

                <!-- Nome -->
                <div>
                    <label for="nome">Nome Completo</label>
                    <input type="text" name="nome" id="nome" placeholder="Digite seu nome completo" required>
                    @error('nome') <div class="input-error">{{ $message }}</div> @enderror
                </div>

                <!-- Evento -->
                <div>
                    <label for="evento">Nome do Evento</label>
                    <input type="text" name="evento" id="evento" placeholder="Digite o nome do evento" required>
                    @error('evento') <div class="input-error">{{ $message }}</div> @enderror
                </div>

                <!-- Local -->
                <div>
                    <label for="local">Local do Evento</label>
                    <input type="text" name="local" id="local" placeholder="Digite o local do evento" required>
                    @error('local') <div class="input-error">{{ $message }}</div> @enderror
                </div>

                <!-- Valor -->
                <div>
                    <label for="valor">Valor (R$)</label>
                    <input type="number" name="valor" id="valor" placeholder="Digite o valor" step="0.01" required>
                    @error('valor') <div class="input-error">{{ $message }}</div> @enderror
                </div>

                <!-- Data e Horário -->
                <div>
                    <label for="horario">Data e Horário</label>
                    <input type="datetime-local" name="horario" id="horario" required>
                    @error('horario') <div class="input-error">{{ $message }}</div> @enderror
                </div>

                <!-- Botão -->
                <div>
                    <button type="submit" class="login-button">
                        <svg class="button-icon" fill="currentColor" viewBox="0 0 20 20" style="width: 20px; height: 20px;">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                        </svg>
                        Salvar Reserva
                    </button>
                </div>
                
            </form>
        </div>
    </div>
           <!-- TABELA DE RESERVAS -->
            <div class="table-section">
                <div class="table-container">
                    <h2>Reservas Realizadas</h2>
                    
                    <div id="reservations-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nome</th>
                                    <th>Evento</th>
                                    <th>Local</th>
                                    <th>Data/Hora</th>
                                    <th>Valor</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody id="reservations-body">
                                @php
                                    use App\Models\Reserva;
                                    $reservas = Reserva::all();
                                @endphp
                                
                                @if($reservas->count() > 0)
                                    @foreach($reservas as $reserva)
                                        @php
                                            $dataFormatada = \Carbon\Carbon::parse($reserva->horario)->format('d/m/Y H:i');
                                            $valorFormatado = 'R$ ' . number_format($reserva->valor, 2, ',', '.');
                                        @endphp
                                        <tr>
                                            <td>{{ $reserva->nome }}</td>
                                            <td>{{ $reserva->evento }}</td>
                                            <td>{{ $reserva->local }}</td>
                                            <td>{{ $dataFormatada }}</td>
                                            <td>{{ $valorFormatado }}</td>
                                            <td class="actions">
                                             <form action="{{route('apaga_reserva',['id' => $reserva->id])}}" method="POST">
                                                          @csrf

                                                     <div class="d-grid">
                                                         <button type="submit" class="delete-btn btn btn-danger btn-sm">excluir</button>
                                                     </div>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="6" style="text-align: center; color: #aaa; padding: 40px;">
                                            Nenhuma reserva cadastrada
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

  
</body>
</html>