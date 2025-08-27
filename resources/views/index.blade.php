<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <main>
        <div id="container">
            <i class="fa-solid fa-image"></i>
        </div>
        
        <h1>Nome de usuário</h1>
        <p>Uma descrição onde o usuário pode falar sobre seu trabalho ou deixar informações que ache importante</p>

    <div id="botao">
        <x-links texto="Minha loja"/>
        <x-links texto="Outras redes sociais"/>
        <x-links texto="Links afiliados"/>
        <x-links texto="PROMOÇÃO"/>
        <x-links texto="Contato"/>
    </div>
    <div id="redesocial">
        <x-redes href="https://www.instagram.com/" icone="fab fa-instagram"/>
        <x-redes href="https://www.facebook.com/" icone="fab fa-facebook"/>
        <x-redes href="https://www.whatsapp.com/" icone="fab fa-whatsapp"/>
        <x-redes href="https://www.x.com/" icone="fab fa-twitter"/>
        <x-redes href="https://www.youtube.com/" icone="fab fa-youtube"/>
    </div>
    </main>
</body>
</html>