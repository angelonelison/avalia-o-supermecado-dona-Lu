<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Painel de Avaliações</title>

<style>

body{
font-family: Arial;
background-image: url("logo principal 1.jpg");
background-size: cover;
background-position: center;
background-repeat: no-repeat;
background-attachment: fixed;
display:flex;
justify-content:center;
align-items:flex-start;
min-height:100vh;
margin:0;
padding-top:30px;
}

.container{
width:600px;
background:rgba(255,255,255,0.9);
padding:20px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.2);
text-align:center;
}

input{
width:85%;
padding:10px;
margin:10px;
}

.senha-box{
display:flex;
justify-content:center;
align-items:center;
}

.senha-box input{
width:75%;
}

.olho{
cursor:pointer;
font-size:18px;
margin-left:5px;
}

button{
padding:10px 20px;
background:#2e7d32;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
margin:5px;
}

#lista{
margin-top:30px;
padding-top:10px;
}

.avaliacao{
background:rgba(255,255,255,0.9);
margin:10px;
padding:10px;
border-radius:5px;
text-align:left;
}

.paginacao{
margin-top:15px;
}

.paginacao button{
background:#ccc;
color:#000;
margin:3px;
}

.paginacao button.ativo{
background:#2e7d32;
color:#fff;
}

#painel, #cadastro{
display:none;
}

</style>
</head>

<body>

<!-- LOGIN -->
<div class="container" id="login">

<h2>Login Administrador</h2>

<input type="text" id="loginUsuario" placeholder="Usuário">

<div class="senha-box">
<input type="password" id="loginSenha" placeholder="Senha">
<span class="olho" onclick="toggleSenha('loginSenha')">👁️</span>
</div>

<br>

<button onclick="login()">Entrar</button>
<button onclick="abrirCadastro()">Cadastrar Administrador</button>

</div>

<!-- CADASTRO -->
<div class="container" id="cadastro">

<h2>Cadastrar Administrador</h2>

<input type="text" id="novoUsuario" placeholder="Novo usuário">

<div class="senha-box">
<input type="password" id="novaSenha" placeholder="Nova senha">
<span class="olho" onclick="toggleSenha('novaSenha')">👁️</span>
</div>

<br>

<button onclick="cadastrar()">Cadastrar</button>
<button onclick="voltarLogin()">Voltar</button>

</div>

<!-- PAINEL -->
<div class="container" id="painel">

<h1>Avaliações Recebidas</h1>

<p id="dadosAdmin"></p>

<div id="lista"></div>

<br>

<button onclick="logout()">Sair</button>
<button onclick="voltarLogin()">Voltar para Login</button>

</div>

<script>

// 🔥 TESTE AUTOMÁTICO (remova depois)
if(!localStorage.getItem("avaliacoes")){
let teste = [
{nota: 5, sugestao: "Ótimo atendimento", data: "24/03/2026 10:00"},
{nota: 3, sugestao: "Pode melhorar", data: "24/03/2026 10:05"}
];
localStorage.setItem("avaliacoes", JSON.stringify(teste));
}

// PAGINAÇÃO
let paginaAtual = 1;
const porPagina = 20;

function toggleSenha(id){
let input = document.getElementById(id);
input.type = input.type === "password" ? "text" : "password";
}

function abrirCadastro(){
document.getElementById("login").style.display="none";
document.getElementById("cadastro").style.display="block";
}

function voltarLogin(){
document.getElementById("cadastro").style.display="none";
document.getElementById("painel").style.display="none";
document.getElementById("login").style.display="block";
}

function cadastrar(){
let usuario = document.getElementById("novoUsuario").value;
let senha = document.getElementById("novaSenha").value;

if(usuario === "" || senha === ""){
alert("Preencha todos os campos");
return;
}

let admin = {usuario, senha};
localStorage.setItem("admin", JSON.stringify(admin));

alert("Administrador cadastrado com sucesso!");
voltarLogin();
}

function login(){

let usuario = document.getElementById("loginUsuario").value;
let senha = document.getElementById("loginSenha").value;

let admin = JSON.parse(localStorage.getItem("admin"));

if(admin && usuario === admin.usuario && senha === admin.senha){

document.getElementById("login").style.display="none";
document.getElementById("painel").style.display="block";

document.getElementById("dadosAdmin").innerHTML =
`Usuário: <strong>${admin.usuario}</strong>`;

paginaAtual = 1;
carregarAvaliacoes();

}else{
alert("Usuário ou senha incorretos");
}
}

function gerarEstrelas(nota){
let estrelas = "";
for(let i=1; i<=5; i++){
estrelas += i <= nota ? "⭐" : "";
}
return estrelas;
}

// ✅ FUNÇÃO CORRIGIDA
function carregarAvaliacoes(){

let dados = localStorage.getItem("avaliacoes");

if(!dados){
document.getElementById("lista").innerHTML = "Nenhuma avaliação recebida.";
return;
}

let avaliacoes = JSON.parse(dados);
let lista = document.getElementById("lista");

lista.innerHTML="";

if(!Array.isArray(avaliacoes) || avaliacoes.length === 0){
lista.innerHTML="Nenhuma avaliação recebida.";
return;
}

avaliacoes = avaliacoes.slice().reverse();

let totalPaginas = Math.ceil(avaliacoes.length / porPagina);
if(totalPaginas === 0) totalPaginas = 1;

if(paginaAtual > totalPaginas){
paginaAtual = totalPaginas;
}

let inicio = (paginaAtual - 1) * porPagina;
let fim = inicio + porPagina;

let paginaDados = avaliacoes.slice(inicio, fim);

paginaDados.forEach((a) => {

lista.innerHTML += `
<div class="avaliacao">
<strong>Avaliação Anônima</strong><br>
Nota: ${gerarEstrelas(parseInt(a.nota))}<br>
Sugestão: ${a.sugestao || "Sem sugestão"}<br>
Data: ${a.data || "Sem data"}
</div>
`;

});

let paginacaoHTML = `<div class="paginacao">`;

if(paginaAtual > 1){
paginacaoHTML += `<button onclick="mudarPagina(${paginaAtual - 1})">⬅️</button>`;
}

for(let i = 1; i <= totalPaginas; i++){
paginacaoHTML += `
<button class="${i === paginaAtual ? 'ativo' : ''}" 
onclick="mudarPagina(${i})">${i}</button>
`;
}

if(paginaAtual < totalPaginas){
paginacaoHTML += `<button onclick="mudarPagina(${paginaAtual + 1})">➡️</button>`;
}

paginacaoHTML += `</div>`;

lista.innerHTML += paginacaoHTML;
}

function mudarPagina(pagina){
paginaAtual = pagina;
carregarAvaliacoes();
}

setInterval(carregarAvaliacoes,200000);

function logout(){
voltarLogin();
}

</script>

</body>
</html>