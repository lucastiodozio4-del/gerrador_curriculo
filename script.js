$(document).ready(function() {
    // Calcula idade automaticamente
    $("#nascimento").on("change", function() {
        const dataNasc = new Date($(this).val());
        const hoje = new Date();
        let idade = hoje.getFullYear() - dataNasc.getFullYear();
        const mes = hoje.getMonth() - dataNasc.getMonth();
        if (mes < 0 || (mes === 0 && hoje.getDate() < dataNasc.getDate())) {
            idade--;
        }
        $("#idade").val(idade + " anos");
    });

    // Adiciona campos dinamicamente
    $("#addFormacao").click(function() {
        $("#formacao").append('<input type="text" name="formacao[]" placeholder="Curso e instituição">');
    });

    $("#addExperiencia").click(function() {
        $("#experiencias").append('<input type="text" name="experiencia[]" placeholder="Cargo e empresa">');
    });
});