<!DOCTYPE html>
<html lang="PT-BR">
<body>
  
    <style>
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 5;
            padding-top: 100px;
            left: 0;
            top: 10;
            width: 100%;
            height: 600px;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
        }

        .modal-content {
            background-color: black;
            margin: auto;
            padding: 50px;
            border: 1px solid #888;
            width: 90%;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 58px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: #000;
            text-decoration: none;
            
        }
    </style>


    <!-- Main Content -->
    <div class="container">
        @yield('modal')
    </div>

    <!-- Scripts -->
    @stack('scripts')
</body>
</html>