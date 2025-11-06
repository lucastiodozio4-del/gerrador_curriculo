<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerador de Currículo</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="script.js"></script>
</head>
<body>
    <h2>Gerador de Currículo</h2>
    <form action="gerar_curriculo.php" method="post">
        <label>Nome completo:</label>
        <input type="text" name="nome" required>

        <label>Data de nascimento:</label>
        <input type="date" id="nascimento" name="nascimento" required>

        <label>Idade:</label>
        <input type="text" id="idade" name="idade" readonly>

        <label>E-mail:</label>
        <input type="email" name="email" required>

        <label>Telefone:</label>
        <input type="text" name="telefone">

        <h3>Formação</h3>
        <div id="formacao">
            <input type="text" name="formacao[]" placeholder="Curso e instituição">
        </div>
        <button type="button" id="addFormacao">Adicionar Formação</button>

        <h3>Experiências</h3>
        <div id="experiencias">
            <input type="text" name="experiencia[]" placeholder="Cargo e empresa">
        </div>
        <button type="button" id="addExperiencia">Adicionar Experiência</button>

        <br><br>
        <button type="submit">Gerar Currículo</button>
    </form>
</body>
</html>
