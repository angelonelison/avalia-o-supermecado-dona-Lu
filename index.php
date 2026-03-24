<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Avaliação - Supermercado Dona Lu</title>

<style>

body{
font-family: Arial, sans-serif;
background-image: url("logo principal.jpg");
background-size: cover;
background-position: center;
background-repeat: no-repeat;

display:flex;
justify-content:center;
align-items:center;
height:100vh;
margin:0;
}

.container{
width:500px;
background:rgba(255,255,255,0.9);
padding:20px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.2);
text-align:center;
}

textarea, select{
width:90%;
padding:10px;
margin:10px 0;
border-radius:5px;
border:1px solid #ccc;
}

button{
background:#2e7d32;
color:white;
border:none;
padding:10px 20px;
border-radius:5px;
cursor:pointer;
font-size:16px;
}

button:hover{
background:#1b5e20;
}

.mensagem{
color:green;
font-weight:bold;
margin-top:15px;
}

</style>
</head>

<body>

<div class="container">

<h1>Supermercado Dona Lu</h1>
<h3>Avalie nosso atendimento</h3>

<select id="nota">
<option value="">Dê uma nota</option>
<option value="1">⭐ 1</option>
<option value="2">⭐⭐ 2</option>
<option value="3">⭐⭐⭐ 3</option>
<option value="4">⭐⭐⭐⭐ 4</option>
<option value="5">⭐⭐⭐⭐⭐ 5</option>
</select>

<textarea id="sugestao" placeholder="Digite uma sugestão"></textarea>

<br>

<button onclick="enviarAvaliacao()">Enviar Avaliação</button>

<p id="mensagem" class="mensagem"></p>

</div>

<script>

function enviarAvaliacao(){

let nota = document.getElementById("nota").value;
let sugestao = document.getElementById("sugestao").value;

if(nota === ""){
alert("Selecione uma nota!");
return;
}

let avaliacoes = JSON.parse(localStorage.getItem("avaliacoes")) || [];

let nova = {
nota: nota,
sugestao: sugestao,
data: new Date().toLocaleString()
};

avaliacoes.push(nova);

localStorage.setItem("avaliacoes", JSON.stringify(avaliacoes));

// ✅ MOSTRA MENSAGEM
document.getElementById("mensagem").innerHTML =
"Agradecemos a avaliação, volte sempre!";

// LIMPA CAMPOS
document.getElementById("nota").value="";
document.getElementById("sugestao").value="";

// ⏱️ AGUARDA 3 SEGUNDOS E RECARREGA
setTimeout(function(){
location.reload();
}, 3000);

}

</script>

</body>
</html>