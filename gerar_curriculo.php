<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Currículo de <?php echo $_POST['nome']; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="curriculo">
        <h1><?php echo htmlspecialchars($_POST['nome']); ?></h1>
        <p><strong>Idade:</strong> <?php echo htmlspecialchars($_POST['idade']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($_POST['email']); ?></p>
        <p><strong>Telefone:</strong> <?php echo htmlspecialchars($_POST['telefone']); ?></p>

        <h2>Formação</h2>
        <ul>
            <?php
                foreach($_POST['formacao'] as $formacao){
                    echo "<li>" . htmlspecialchars($formacao) . "</li>";
                }
            ?>
        </ul>

        <h2>Experiências</h2>
        <ul>
            <?php
                foreach($_POST['experiencia'] as $exp){
                    echo "<li>" . htmlspecialchars($exp) . "</li>";
                }
            ?>
        </ul>
    </div>
</body>
</html>
