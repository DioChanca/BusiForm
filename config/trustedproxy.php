<?php

return [

    // Proxies que podem indicar o IP e o HTTPS do visitante. Vazio: nenhum.
    // Atrás de um proxy (por exemplo, no Railway), usar REMOTE_ADDR ou o IP do proxy.
    // Não usar "*": deixaria qualquer pessoa falsificar o seu IP e contornar o acesso por equipamento.
    'proxies' => env('TRUSTED_PROXIES'),

];
