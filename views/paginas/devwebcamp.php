<main class="devwebcamp">
    <h2 class="devwebcamp__heading"><?php echo $titulo; ?></h2>
    <p class="devwebcamp__descripcion">Conoce la conferencia más importante de Latinoamérica</p>

    <div class="devwebcamp__grid">
        <div data-aos="<?php aos_animacion(); ?>" data-aos-once="false" class="devwebcamp__imagen">
            <picture>
                <source srcset="build/img/sobre_devwebcamp.avif" type="image/avif">
                <source srcset="build/img/sobre_devwebcamp.webp" type="image/webp">
                <img src="build/img/sobre_devwebcamp.jpg" loading="lazy" width="200" height="300" alt="Sobre Dev Web Camp">
            </picture>
        </div>

        <div data-aos="<?php aos_animacion(); ?>" data-aos-once="false" class="devwebcamp__contenido">
            <p class="devwebcamp__texto">Lorem ipsum dolor sit amet consectetur adipisicing elit. Minima vel saepe nostrum magni cum, amet voluptatum dolorem doloremque ipsam eos consequuntur? At quaerat voluptas, est sequi nisi doloribus iusto blanditiis.</p>
            <p class="devwebcamp__texto">Lorem ipsum dolor sit amet consectetur adipisicing elit. Minima vel saepe nostrum magni cum, amet voluptatum dolorem doloremque ipsam eos consequuntur? At quaerat voluptas, est sequi nisi doloribus iusto blanditiis.</p>
        </div>
    </div>
</main>