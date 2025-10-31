<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav>
            <div class="img-nav">
                <img src="" alt="logo">
            </div>
            <div class="indice">
                <a href="">Home</a>
                <a href=""><button class="button-nav">Cadastro</button></a>
                <a href="">Info</a>

            </div>
          
        </nav>
    </header>







    <h1 class="title">Cadastro</h1>
    <div class="formulario">
         <form action="salvar.php" method="post">
        <label for="">Nome:
        <input type="text" name="nome" id="" required><br>
    </label>

        <label for="">Email:
            <input type="email" name="email" required><br>
        </label>

        <label for="">Telefone:
            <input type="text" name="telefone" required><br>
        </label>
        <button>Enviar</button>
    </form>

    </div>
   
</body>
</html>