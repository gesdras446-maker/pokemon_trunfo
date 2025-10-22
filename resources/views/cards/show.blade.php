<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detalhe da Carta</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
     <div class="container">
         <div class="card">
             <h5 class="card-title">Detalhe da Carta</h5>
             <a href="{{ route('cards.index') }}"  class="btn btn-primary">Voltar</a>

         </div>
     </div>

     <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $card->name }}</h5>
                <p>Tipos: {{ $card->Type }}</p>
                <p>Tamanho: {{ $card->size }}cm</p>
                <p>Lendario: {{ $card->is_Lendary ? 'Sim' : 'Não' }}</p>
                <p>Ataque: {{ $card->Attack }}</p>
                <p>Defesa: {{ $card->Defense }}</p>
                <p>Special Ataque: {{ $card->Special_Attack }}</p>
                <p>Special Defesa: {{ $card->Special_Defense }}</p>
                <p>Velocidade: {{ $card->Speed }}</p>
            </div>
        </div>
    </div>
</body>
</html>
