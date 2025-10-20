@extends('layouts.modals')

@section('modal')
    

    <!-- Trigger/Open The Modal -->
    <button id="myBtn">Open Modal</button>

    <!-- The Modal -->
    <div id="myModal" class="modal">
        <!-- Modal content -->
        <div class="modal-content">
            <span class="close">&times;</span>
            <p>This is a simple modal in Laravel!</p>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    // Configuração para os 3 modais
    const modals = [
        { btnId: 'myBtn', modalId: 'myModal' },
        { btnId: 'myBtn2', modalId: 'myModal2' },
        { btnId: 'myBtn3', modalId: 'myModal3' }
    ];

    // Configura cada modal
    modals.forEach(config => {
        const btn = document.getElementById(config.btnId);
        const modal = document.getElementById(config.modalId);
        const span = modal.getElementsByClassName('close')[0];

        // Abre o modal quando clica no botão
        btn.onclick = function () {
            modal.style.display = "block";
        }

        // Fecha o modal quando clica no X
        span.onclick = function () {
            modal.style.display = "none";
        }
    });

    // Fecha o modal quando clica fora dele (funciona para todos)
    window.onclick = function (event) {
        modals.forEach(config => {
            const modal = document.getElementById(config.modalId);
            if (event.target == modal) {
                modal.style.display = "none";
            }
        });
    }
});
</script>
@endpush