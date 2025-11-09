<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Samuel</title>
    <style>
        /* * Removemos os estilos do body para deixar o Bootstrap controlar o layout.
         * Você pode adicionar estilos globais de fonte aqui se quiser.
         */
        body {
            background-color: #f8f9fa;
        }

        p {
            font-size: 1.1rem;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    
    <nav class="navbar bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="<?= $this->Url->assetUrl('img/php-logo.png') ?>" alt="Logo" width="30" height="24" class="d-inline-block align-text-top">
                <b>Web developer</b>
            </a>
        </div>
    </nav>

    <div class="container mt-5"> <div class="row align-items-center">

            <div class="col-md-4 text-center">
                <img src="<?= $this->Url->assetUrl('img/perfil.jpg') ?>" 
                     class="img-fluid rounded-circle" 
                     alt="Foto de Samuel Sávio" 
                     style="max-width: 250px; margin-bottom: 20px; border: 2px solid #000;">
            </div>

            <div class="col-md-8">
                
                <h1>Samuel Sávio Martins Gomes</h1>
                <h3 class="text-muted mb-4">Desenvolvedor Web focado em PHP e Cake PHP</h3>

                <h2>Sobre mim</h2>
                
                <p class="lead">
                    Olá! Meu nome é Samuel, tenho 25 anos e atualmente atuo como estagiário em desenvolvimento web. No meu dia a dia, trabalho com PHP e CakePHP, utilizando MySQL e ferramentas como SQLyog para gerenciamento de banco de dados. Também faço o uso de Git e GitLab para versionamento de código, além do Jenkins para integração contínua.

Além disso, possuo conhecimentos em Python, JavaScript, HTML e CSS, adquiridos por meio de estudos e projetos pessoais, o que amplia minha visão sobre o desenvolvimento full stack e boas práticas de programação.
                </p>

                <button class="btn btn-black btn-lg" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasScrolling" aria-controls="offcanvasScrolling">
                    Entre em contato comigo
                </button>

                <div class="offcanvas offcanvas-start" data-bs-scroll="true" data-bs-backdrop="false" tabindex="-1" id="offcanvasScrolling" aria-labelledby="offcanvasScrollingLabel">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="offcanvasScrollingLabel">Fechar</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body">
                        <h1>Entre em contato comigo via:</h1><br>
                        <p>
                            <a href="https://wa.me/+5531992215021" target="_blank" style="text-decoration: none; color: inherit;">
                                <img src="<?= $this->Url->assetUrl('img/whatsapp.png') ?>" alt="Logo" width="30" height="24" class="d-inline-block align-text-top">
                                whatsapp
                            </a>
                        </p>
                        
                        <p>
                            <a href="https://www.linkedin.com/in/samuelsavioo/" target="_blank" style="text-decoration: none; color: inherit;">
                                <img src="<?= $this->Url->assetUrl('img/linkedin.png') ?>" alt="Logo" width="30" height="24" class="d-inline-block align-text-top">
                                Linkedin
                            </a>
                        </p>
                        
                        <p>
                            <a href="https://www.instagram.com/samuelsavioo" target="_blank" style="text-decoration: none; color: inherit;">
                                <img src="<?= $this->Url->assetUrl('img/instagram.png') ?>" alt="Logo" width="30" height="24" class="d-inline-block align-text-top">
                                Instagram
                            </a>
                        </p>
                    </div>
                </div>

            </div> </div> </div> </body>
</html>