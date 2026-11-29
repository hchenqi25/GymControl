</main>

<footer class="pie">
    <div class="pie-contenido">
        <div class="pie-col">
            <h3>GymControl</h3>
            <p>Gestión de socios, rutinas y horarios de tu gimnasio.</p>
        </div>

        <div class="pie-col">
            <h3>Navegación</h3>
            <a href="home.php">Inicio</a>
            <?php if ($yo['rol'] == 'admin') { ?>
                <a href="admin_routines.php">Rutinas</a>
                <a href="admin_schedules.php">Horarios</a>
                <a href="admin_users.php">Usuarios</a>
            <?php } else { ?>
                <a href="schedule.php">Mi horario</a>
            <?php } ?>
            <a href="profile.php">Mis datos</a>
            <a href="logout.php">Cerrar sesión</a>
        </div>

        <div class="pie-col">
            <h3>Horario del centro</h3>
            <p>Lunes a viernes: 07:00 – 22:00</p>
            <p>Sábados: 09:00 – 14:00</p>
            <p>Domingos: cerrado</p>
        </div>

        <div class="pie-col">
            <h3>Contacto</h3>
            <p>Calle Mayor 1, Madrid</p>
            <p>Tel. 900 000 000</p>
            <p>info@gymcontrol.es</p>
        </div>
    </div>

    <div class="pie-inferior">
        <span>© <?php echo date('Y'); ?> GymControl · Todos los derechos reservados</span>
        <span>Sesión iniciada como <b><?php echo $yo['nombre']; ?></b></span>
    </div>
</footer>
</body>
</html>