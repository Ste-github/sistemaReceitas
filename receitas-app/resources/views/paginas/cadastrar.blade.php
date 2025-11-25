
      <style>
        body {
            background: #7e3636ff;
        }
    </style>


<x-layout titulo="Cadastrar">
        <form class="container" method="GET">
        @csrf
        
        <div class="mb3">
            <label class="form-label">Nome </label>
            <input type="increments" name="id" class="form-control" id="id">

        </div>
        <div class="mb3">
            <label class="form-label">Quantidade</label>
            <input type="float" name="quantidade" class="form-control" id="quantidade">

        </div>
        <div class="mb3">
            <label class="form-label">Unidade de Medidas</label>
            <input type="text" name="medidas" class="form-control" id="medidas">
        </div>

           <div class="mb3">
            <label class="form-label">Ingredientes</label>
            <input type="text" name="ingredientes" class="form-control" id="ingredientes">
        </div>

           <div class="mb3">
            <label class="form-label">Modo de Preparo</label>
            <textArea name="preparo" class="form-control" id="preparo"></textArea>
        </div>


    <br><br>
        <button type="submit" class="btn btn-primary">Salvar</button>
        <a class="btn btn-primary" href="consultar">Voltar</a>

        </form>


</x-layout>

