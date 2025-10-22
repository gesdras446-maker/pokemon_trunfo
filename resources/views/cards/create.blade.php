<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Nova Carta</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
     <div class="container">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title"> Nova Carta </h5>
            <form method="POST">
                @csrf  <!-- cross site request forgery -->
                @if(isset($card))
                @method('PATCH')
                @endif
                <div class="form-floating mb-3">
                        <input type="text" class="form-control" 
                        id="name" name="name" placeholder="Nome" value="{{ old('name', $card->name ?? '') }}" />
                        <label for="name">Nome</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" 
                        id="Type" name="Type" placeholder="Tipos" value="{{ old('Type', $card->Type ?? '') }}" />
                        <label for="Type">Tipos</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" 
                        id="is_Lendary" name="is_Lendary" {{ old('is_Lendary', $card->is_Lendary ?? '') ? 'checked="checked"' : '' }}>
                        <label class="form-check-label" for="is_Lendary">
                            É Lendario?
                        </label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control" step="0.1"
                        id="size" name="size" placeholder="Tamanho" value="{{ old('size', $card->size ?? '') }}" />
                        <label for="size">Tamanho</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control" 
                        id="Attack" name="Attack" placeholder="Ataque" value="{{ old('Attack', $card->Attack ?? '') }}" />
                        <label for="Attack">Ataque</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control" 
                        id="Defense" name="Defense" placeholder="Defesa" value="{{ old('Defense', $card->Defense ?? '') }}" />
                        <label for="Defense">Defesa</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control" 
                        id="Special_Attack" name="Special_Attack" placeholder="Special Ataque" value="{{ old('Special_Attack', $card->Special_Attack ?? '') }}" />
                        <label for="Special_Attack">Special Ataque</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control" 
                        id="Special_Defense" name="Special_Defense" placeholder="Special Defasa" value="{{ old('Special_Defense', $card->Special_Defense ?? '') }}" />
                        <label for="Special_Defense">Special Defasa</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control" 
                        id="Speed" name="Speed" placeholder="Velocidade" value="{{ old('Speed', $card->Speed ?? '') }}" />
                        <label for="Speed">Velocidade</label>
                    </div>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>