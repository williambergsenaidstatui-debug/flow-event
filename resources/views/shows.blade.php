<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de shows</title>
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

        .login-button {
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
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 255, 136, 0.4);
            background: linear-gradient(135deg, #00ff88, #00ffaa);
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
                    <h2>Novo shows/Evento</h2>
                    <form method="POST" action="{{ route('salva_shows') }}">
                        @csrf

                        <!-- Nome da Imagem -->
                        <div>
                            <label for="nomeimg">Nome da Imagem</label>
                            <input type="text" name="nomeimg" id="nomeimg" placeholder="Nome do arquivo de imagem" value="{{ old('nomeimg') }}">
                            @error('nomeimg') <div class="input-error">{{ $message }}</div> @enderror
                        </div>

                        <!-- Evento -->
                        <div>
                            <label for="evento">Nome do Evento</label>
                            <input type="text" name="evento" id="evento" placeholder="Digite o nome do evento" value="{{ old('evento') }}" required>
                            @error('evento') <div class="input-error">{{ $message }}</div> @enderror
                        </div>

                        <!-- Local -->
                        <div>
                            <label for="local">Local do Evento</label>
                            <input type="text" name="local" id="local" placeholder="Digite o local do evento" value="{{ old('local') }}" required>
                            @error('local') <div class="input-error">{{ $message }}</div> @enderror
                        </div>

                        <!-- Endereço -->
                        <div>
                            <label for="endereco">Endereço Completo</label>
                            <textarea name="endereco" id="endereco" placeholder="Digite o endereço completo" rows="3">{{ old('endereco') }}</textarea>
                            @error('endereco') <div class="input-error">{{ $message }}</div> @enderror
                        </div>

                        <!-- Data -->
                        <div>
                            <label for="data">Data do Evento</label>
                            <input type="date" name="data" id="data" value="{{ old('data') }}" required>
                            @error('data') <div class="input-error">{{ $message }}</div> @enderror
                        </div>

                        <!-- Horário -->
                        <div>
                            <label for="horario">Horário do Evento</label>
                            <input type="time" name="horario" id="horario" value="{{ old('horario') }}" required>
                            @error('horario') <div class="input-error">{{ $message }}</div> @enderror
                        </div>

                        <!-- Entrada -->
                        <div>
                            <label for="entrada">Valor da Entrada (R$)</label>
                            <input type="number" name="entrada" id="entrada" placeholder="Digite o valor" step="0.01" value="{{ old('entrada') }}">
                            @error('entrada') <div class="input-error">{{ $message }}</div> @enderror
                        </div>

                        <!-- Botão -->
                        <div>
                            <button type="submit" class="login-button">
                                <svg class="button-icon" fill="currentColor" viewBox="0 0 20 20" style="width: 20px; height: 20px;">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                </svg>
                                Salvar shows
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- TABELA DE  -->
            <div class="table-section">
                <div class="table-container">
                    <h2>shows/Eventos Cadastrados</h2>
                    
                    <div id="shows-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Imagem</th>
                                    <th>Evento</th>
                                    <th>Local</th>
                                    <th>Data/Hora</th>
                                    <th>Entrada</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody id="shows-body">
                                @php
                                    use App\Models\shows;
                                    $shows = shows::all();
                                @endphp
                                
                                @if($shows->count() > 0)
                                    @foreach($shows as $shows)
                                        @php
                                            $dataFormatada = \Carbon\Carbon::parse($shows->data)->format('d/m/Y');
                                            $horaFormatada = \Carbon\Carbon::parse($shows->horario)->format('H:i');
                                            $entradaFormatada = $shows->entrada ? 'R$ ' . number_format($shows->entrada, 2, ',', '.') : 'Grátis';
                                        @endphp
                                        <tr>
                                            <td>
                                                @if($shows->nomeimg)
                                                    <img src="{{ asset('storage/' . $shows->nomeimg) }}" alt="{{ $shows->evento }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                                @else
                                                    <div style="width: 50px; height: 50px; background: #333; border-radius: 4px; display: flex; align-items: center; justify-content: center; color: #666;">
                                                        <small>Sem img</small>
                                                    </div>
                                                @endif
                                            </td>
                                            <td>{{ $shows->evento }}</td>
                                            <td>{{ $shows->local }}</td>
                                            <td>{{ $dataFormatada }}<br><small>{{ $horaFormatada }}</small></td>
                                            <td>{{ $entradaFormatada }}</td>
                                            <td class="actions">
                                                  <form action="{{route('apaga_shows',['id' => $shows->id])}}" method="POST">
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
                                            Nenhum shows/evento cadastrado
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