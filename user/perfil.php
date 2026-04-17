<?php
require_once ("../headeriu.php");
require_once ("headeriu.php");
require_once ("footer.php");
require_once ("../class/User.php");
require_once("../autoload.php");

  $view = $users->view_user($_SESSION["username"]);
?>

<main>
<div class="container">
        <section class="carta">
            <img src="#" alt="Fondo de la carta" class="fondoCarta" >

            <img src="../../assets/img/log.svg" alt="Foto de perfil" class="fotoPerfil">

            <p>Nombre</p>
            <p>Cargo</p>

            <section class="info">
                <div>Ciudad</div>
                <div>Enviar mensaje</div>
            </section>

            <section class="influencia">
                <div>8,000</div>
                <div>Seguidores</div>

                <div>1,000</div>
                <div>Seguidos</div>
            </section>

            <section class="boton">
                <button id="botonSeguir">Seguir</button>
            </section>
        </section>
    </div>
</main>
</section>
</body>

