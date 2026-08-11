<main class="registro">
    <h2 class="registro__heading"><?php echo $titulo; ?></h2>
    <p class="registro__descripcion">Elige tu plan</p>

    <div class="paquetes__grid" data-aos="<?php aos_animacion(); ?>" data-aos-once="false">

        <div class="paquete">
            <h3 class="paquete__nombre">Pase Gratuito</h3>
            <ul class="paquete__lista">
                <li class="paquete__elemento">Acceso virtual a DevWebCamp</li>
            </ul>
            <p class="paquete__precio">$0</p>

            <form action="/finalizar-registro/gratis" method="post">
                <input type="submit" class="paquetes__submit" value="Inscripción Gratis">
            </form>
        </div>

        <div class="paquete">
            <h3 class="paquete__nombre">Pase Presencial</h3>
            <ul class="paquete__lista">
                <li class="paquete__elemento">Acceso presencial a DevWebCamp</li>
                <li class="paquete__elemento">Pase por 2 Dias</li>
                <li class="paquete__elemento">Acceso a talleres y conferencias</li>
                <li class="paquete__elemento">Acceso a las Grabaciones</li>
                <li class="paquete__elemento">Camiseta del Evento</li>
                <li class="paquete__elemento">Comida y Bebida</li>
            </ul>
            <p class="paquete__precio">$199</p>
            <div class="paquete__paypal" style="display:flex;justify-content:center; margin-top:0;">
                <div id="paypal-presencial" style="width:100%;max-width:18rem;"></div>
            </div>
        </div>

        <div class="paquete">
            <h3 class="paquete__nombre">Pase Virtual</h3>
            <ul class="paquete__lista">
                <li class="paquete__elemento">Acceso virtual DevWebCamp</li>
                <li class="paquete__elemento">Pase por 2 Dias</li>
                <li class="paquete__elemento">Acceso a talleres y conferencias</li>
                <li class="paquete__elemento">Acceso a las Grabaciones</li>
            </ul>
            <p class="paquete__precio">$49</p>
            <div class="paquete__paypal" style="display:flex;justify-content:center; margin-top:0;">
                <div id="paypal-virtual" style="width:100%;max-width:18rem;"></div>
            </div>
        </div>
    </div>
</main>

<!-- PayPal SDK -->
<script src="https://www.paypal.com/sdk/js?client-id=ASwSZVkyNlDYuKTLaK7wv6I_4BS_3IsxwODnxG-XwYneYldSNS8GkOwKOASg99Ca-zGZuOevyhyBTwDw&currency=USD&components=buttons" data-sdk-integration-source="button-factory"></script>

<script>
    paypal.Buttons({
        style: {
            shape: 'rect',
            color: 'blue',
            layout: 'vertical',
            label: 'pay',
        },

        createOrder: function(data, actions) {
            return actions.order.create({
                purchase_units: [{
                    description: '1',
                    amount: {
                        currency_code: 'USD',
                        value: '199.00'
                    }
                }]
            });
        },

        onApprove: function(data, actions) {
            return actions.order.capture().then(function(orderData) {
                const datos = new FormData();
                datos.append('paquete_id', orderData.purchase_units[0].description);
                datos.append('pago_id', orderData.purchase_units[0].payments.captures[0].id);

                fetch('/finalizar-registro/pagar', {
                        method: 'POST',
                        body: datos
                    })
                    .then(respuesta => respuesta.json())
                    .then(resultado => {
                        if (resultado.resultado) {
                            actions.redirect('https://localhost:3000/finalizar-registro/conferencias');
                        }
                    });
            });
        },

        onError: function(err) {
            console.error(err);
        }
    }).render('#paypal-presencial');

    // Pase virtual
    paypal.Buttons({
        style: {
            shape: 'rect',
            color: 'blue',
            layout: 'vertical',
            label: 'pay',
        },

        createOrder: function(data, actions) {
            return actions.order.create({
                purchase_units: [{
                    description: '2',
                    amount: {
                        currency_code: 'USD',
                        value: '49.00'
                    }
                }]
            });
        },

        onApprove: function(data, actions) {
            return actions.order.capture().then(function(orderData) {
                const datos = new FormData();
                datos.append('paquete_id', orderData.purchase_units[0].description);
                datos.append('pago_id', orderData.purchase_units[0].payments.captures[0].id);

                fetch('/finalizar-registro/pagar', {
                        method: 'POST',
                        body: datos
                    })
                    .then(respuesta => respuesta.json())
                    .then(resultado => {
                        if (resultado.resultado) {
                            actions.redirect('https://localhost:3000/finalizar-registro/conferencias');
                        }
                    });
            });
        },

        onError: function(err) {
            console.error(err);
        }
    }).render('#paypal-virtual');
</script>