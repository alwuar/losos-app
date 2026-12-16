<?php

/*
|--------------------------------------------------------------------------
| Datos iniciales del catálogo
|--------------------------------------------------------------------------
|
| Solo los usa CatalogSeeder (php artisan db:seed) para llenar la base de
| datos la primera vez. Después todo se administra desde el panel (/admin).
|
*/

return [

    'categories' => [

        'maquinaria-muevetierra' => [
            'name' => 'Maquinaria Muevetierra',
            'label' => 'Categoría',
            'summary' => 'Cargadores · Retroexcavadoras · Excavadoras · Bulldozers · Motoniveladoras · Compactadores',
            'excerpt' => 'Cargadores, retroexcavadoras, excavadoras, bulldozers, motoniveladoras y compactadores.',
            'description' => 'Ideal para afrontar terrenos difíciles, con equipos que destacan por su resistencia, eficiencia y tecnología avanzada.',
            'image' => 'images/categories/maquinaria-muevetierra.jpg',
            'benefits' => [
                'Alta durabilidad y resistencia',
                'Tecnología de confianza',
                'Bajo costo de mantenimiento',
            ],
            'types' => [
                'cargadores' => 'Cargadores',
                'retroexcavadoras' => 'Retroexcavadoras',
                'excavadoras' => 'Excavadoras',
                'bulldozers' => 'Bulldozers',
                'motoniveladoras' => 'Motoniveladoras',
                'compactadores' => 'Compactadores',
            ],
        ],

        'equipo-industrial' => [
            'name' => 'Equipo Industrial',
            'label' => 'Industrial',
            'card_title' => 'Monta cargas',
            'summary' => 'Plataformas de trabajo aéreo · Telehandlers · Montacargas',
            'excerpt' => 'Plataformas de trabajo aéreo, telehandlers y montacargas para tareas en altura y movimiento de materiales.',
            'description' => 'Equipos para tareas en altura y movimiento de materiales, pensados para operar de forma segura y eficiente.',
            'image' => 'images/categories/equipo-industrial.jpg',
            'benefits' => [
                'Operación segura en altura',
                'Maniobrabilidad en espacios reducidos',
                'Respaldo de servicio postventa',
            ],
            'types' => [
                'plataformas-de-tijera' => 'Plataformas de tijera',
                'plataformas-articuladas' => 'Plataformas articuladas',
                'plataformas-telescopicas' => 'Plataformas telescópicas',
                'telehandlers' => 'Telehandlers',
                'montacargas' => 'Montacargas', // próximamente: aún sin equipos
            ],
        ],

    ],

    /*
    | Productos — catálogo real de Losos (Word «Catálogo de equipos y highlights», dic 2026).
    | Las fichas técnicas, fotos y textos de cada equipo se cargan después desde /admin.
    |
    | Para pasar esta lista a la base de datos del sitio publicado:
    |   php artisan losos:catalogo
    |
    | specs       → datos que salen en la tarjeta del listado (y en el detalle
    |               mientras no haya highlights)
    | highlights  → datos destacados del detalle (opcional)
    */
    'products' => [
        [
            'slug' => 'zs080v',
            'name' => 'ZS080V',
            'brand' => 'Zoomlion',
            'category' => 'maquinaria-muevetierra',
            'type' => 'cargadores',
            'specs' => [
                'Peso operativo' => '2,860 kg',
                'Potencia del motor' => '36 kW / 2,700 rpm',
                'Capacidad de bote' => '0.4 m³',
                'Capacidad de carga' => '837 kg',
            ],
        ],
        [
            'slug' => 'zs120v',
            'name' => 'ZS120V',
            'brand' => 'Zoomlion',
            'category' => 'maquinaria-muevetierra',
            'type' => 'cargadores',
            'specs' => [
                'Peso operativo' => '3,900 kg',
                'Potencia del motor' => '55.4 kW / 2,400 rpm',
                'Capacidad de bote' => '0.6 m³',
                'Capacidad de carga' => '1,385 kg',
            ],
        ],
        [
            'slug' => 'zwl62g',
            'name' => 'ZWL62G',
            'brand' => 'Zoomlion',
            'category' => 'maquinaria-muevetierra',
            'type' => 'cargadores',
            'specs' => [
                'Peso operativo' => '18,200 kg',
                'Potencia del motor' => '178 kW / 2,200 rpm',
                'Capacidad de bote' => '3.5 m³',
                'Capacidad de carga' => '6,000 kg',
            ],
        ],
        [
            'slug' => 'zwl75g',
            'name' => 'ZWL75G',
            'brand' => 'Zoomlion',
            'category' => 'maquinaria-muevetierra',
            'type' => 'cargadores',
            'specs' => [
                'Peso operativo' => '25,500 kg',
                'Potencia del motor' => '199 kW / 2,200 rpm',
                'Capacidad de bote' => '5.0 m³',
                'Capacidad de carga' => '7,500 kg',
            ],
        ],
        [
            'slug' => 'cdm835',
            'name' => 'CDM835',
            'brand' => 'Lonking',
            'category' => 'maquinaria-muevetierra',
            'type' => 'cargadores',
            'specs' => [
                'Peso operativo' => '11,620 kg',
                'Potencia del motor' => '105 kW / 2,200 rpm',
                'Capacidad de bote' => '1.8 m³',
                'Capacidad de carga' => '3,500 kg',
            ],
            'highlights' => [
                'Motor' => 'Weichai',
                'Peso operativo' => '11,620 kg',
                'Potencia del motor' => '105 kW / 2,200 rpm',
                'Capacidad de bote' => '1.8 m³',
                'Capacidad de carga' => '3,500 kg',
            ],
        ],
        [
            'slug' => 'cdm856',
            'name' => 'CDM856',
            'brand' => 'Lonking',
            'category' => 'maquinaria-muevetierra',
            'type' => 'cargadores',
            'specs' => [
                'Peso operativo' => '17,300 kg',
                'Potencia del motor' => '162 kW / 2,200 rpm',
                'Capacidad de bote' => '3.0 m³',
                'Capacidad de carga' => '5,000 kg',
            ],
            'highlights' => [
                'Motor' => 'Weichai',
                'Peso operativo' => '17,300 kg',
                'Potencia del motor' => '162 kW / 2,200 rpm',
                'Capacidad de bote' => '3.0 m³',
                'Capacidad de carga' => '5,000 kg',
            ],
        ],
        [
            'slug' => 'cdm863',
            'name' => 'CDM863',
            'brand' => 'Lonking',
            'category' => 'maquinaria-muevetierra',
            'type' => 'cargadores',
            'specs' => [
                'Peso operativo' => '23,100 kg',
                'Potencia del motor' => '239 kW / 2,200 rpm',
                'Capacidad de bote' => '4.2 m³',
                'Capacidad de carga' => '6,500 kg',
            ],
            'highlights' => [
                'Motor' => 'Weichai',
                'Peso operativo' => '23,100 kg',
                'Potencia del motor' => '239 kW / 2,200 rpm',
                'Capacidad de bote' => '4.2 m³',
                'Capacidad de carga' => '6,500 kg',
            ],
        ],
        [
            'slug' => 'cdm876',
            'name' => 'CDM876',
            'brand' => 'Lonking',
            'category' => 'maquinaria-muevetierra',
            'type' => 'cargadores',
            'specs' => [
                'Peso operativo' => '23,500 kg',
                'Potencia del motor' => '267 kW / 2,200 rpm',
                'Capacidad de bote' => '5.2 m³',
                'Capacidad de carga' => '7,000 kg',
            ],
            'highlights' => [
                'Motor' => 'Weichai',
                'Peso operativo' => '23,500 kg',
                'Potencia del motor' => '267 kW / 2,200 rpm',
                'Capacidad de bote' => '5.2 m³',
                'Capacidad de carga' => '7,000 kg',
            ],
        ],
        [
            'slug' => 'mbl-x-920',
            'name' => 'MBL-X-920',
            'brand' => 'Manitou',
            'category' => 'maquinaria-muevetierra',
            'type' => 'retroexcavadoras',
            'specs' => [
                'Peso operativo' => '7,620 kg',
                'Potencia del motor' => '70 kW / 2,200 rpm',
                'Capacidad de bote' => '1.0 m³',
            ],
        ],
        [
            'slug' => 'ze18gu',
            'name' => 'ZE18GU',
            'brand' => 'Zoomlion',
            'category' => 'maquinaria-muevetierra',
            'type' => 'excavadoras',
            'tagline' => 'Miniexcavadora',
            'specs' => [
                'Peso operativo' => '1,800 kg',
                'Potencia del motor' => '11.8 kW / 2,300 rpm',
                'Capacidad de bote' => '0.04 m³',
            ],
        ],
        [
            'slug' => 'ze36gu',
            'name' => 'ZE36GU',
            'brand' => 'Zoomlion',
            'category' => 'maquinaria-muevetierra',
            'type' => 'excavadoras',
            'specs' => [
                'Peso operativo' => '3,790 kg',
                'Potencia del motor' => '18.2 kW / 2,200 rpm',
                'Capacidad de bote' => '0.11 m³',
            ],
        ],
        [
            'slug' => 'ze215g',
            'name' => 'ZE215G',
            'brand' => 'Zoomlion',
            'category' => 'maquinaria-muevetierra',
            'type' => 'excavadoras',
            'specs' => [
                'Peso operativo' => '22,000 kg',
                'Potencia del motor' => '134 kW / 2,100 rpm',
                'Capacidad de bote' => '1.1 m³',
            ],
        ],
        [
            'slug' => 'ze380g',
            'name' => 'ZE380G',
            'brand' => 'Zoomlion',
            'category' => 'maquinaria-muevetierra',
            'type' => 'excavadoras',
            'specs' => [
                'Peso operativo' => '38,000 kg',
                'Potencia del motor' => '214 kW / 2,100 rpm',
                'Capacidad de bote' => '1.6 – 2.2 m³',
            ],
        ],
        [
            'slug' => 'ze500g',
            'name' => 'ZE500G',
            'brand' => 'Zoomlion',
            'category' => 'maquinaria-muevetierra',
            'type' => 'excavadoras',
            'specs' => [
                'Peso operativo' => '51,000 kg',
                'Potencia del motor' => '298 kW / 2,100 rpm',
                'Capacidad de bote' => '2.65 – 3.3 m³',
            ],
        ],
        [
            'slug' => 'zd170g',
            'name' => 'ZD170G',
            'brand' => 'Zoomlion',
            'category' => 'maquinaria-muevetierra',
            'type' => 'bulldozers',
            'specs' => [
                'Peso operativo' => '16,600 / 18,100 kg',
                'Potencia del motor' => '140 kW / 1,900 rpm',
                'Capacidad de hoja' => '4.0 / 4.5 m³',
            ],
        ],
        [
            'slug' => 'zd260g',
            'name' => 'ZD260G',
            'brand' => 'Zoomlion',
            'category' => 'maquinaria-muevetierra',
            'type' => 'bulldozers',
            'specs' => [
                'Peso operativo' => '23,850 / 24,330 kg',
                'Potencia del motor' => '190 kW / 1,850 rpm',
                'Capacidad de hoja' => '6.4 / 7.3 / 9.3 m³',
            ],
        ],
        [
            'slug' => 'zd340g',
            'name' => 'ZD340G',
            'brand' => 'Zoomlion',
            'category' => 'maquinaria-muevetierra',
            'type' => 'bulldozers',
            'specs' => [
                'Peso operativo' => '35,260 kg',
                'Potencia del motor' => '257 kW / 2,000 rpm',
                'Capacidad de hoja' => '10.5 / 11.4 / 11.7 m³',
            ],
        ],
        [
            'slug' => 'cdm7130',
            'name' => 'CDM7130',
            'brand' => 'Lonking',
            'category' => 'maquinaria-muevetierra',
            'type' => 'motoniveladoras',
            'specs' => [],
        ],
        [
            'slug' => 'cdm7190',
            'name' => 'CDM7190',
            'brand' => 'Lonking',
            'category' => 'maquinaria-muevetierra',
            'type' => 'motoniveladoras',
            'specs' => [],
        ],
        [
            'slug' => 'cdm7220',
            'name' => 'CDM7220',
            'brand' => 'Lonking',
            'category' => 'maquinaria-muevetierra',
            'type' => 'motoniveladoras',
            'specs' => [],
        ],
        [
            'slug' => 'cdm510b',
            'name' => 'CDM510B',
            'brand' => 'Lonking',
            'category' => 'maquinaria-muevetierra',
            'type' => 'compactadores',
            'specs' => [
                'Peso operativo' => '10,000 kg',
                'Potencia del motor' => '85 kW / 2,200 rpm',
                'Motor' => 'Yuchai YC6B120-T20',
            ],
        ],
        [
            'slug' => 'cdm512b',
            'name' => 'CDM512B',
            'brand' => 'Lonking',
            'category' => 'maquinaria-muevetierra',
            'type' => 'compactadores',
            'specs' => [
                'Peso operativo' => '12,000 kg',
                'Potencia del motor' => '85 kW / 2,200 rpm',
                'Motor' => 'Yuchai YC6B120-T20',
            ],
        ],
        [
            'slug' => 'zs1012ac-li',
            'name' => 'ZS1012AC-LI',
            'brand' => 'Zoomlion',
            'category' => 'equipo-industrial',
            'type' => 'plataformas-de-tijera',
            'specs' => [
                'Altura de trabajo' => '11.8 m',
                'Alimentación' => 'Eléctrica',
                'Capacidad de carga' => '350 kg',
            ],
        ],
        [
            'slug' => 'zs1212ac-li',
            'name' => 'ZS1212AC-LI',
            'brand' => 'Zoomlion',
            'category' => 'equipo-industrial',
            'type' => 'plataformas-de-tijera',
            'specs' => [
                'Altura de trabajo' => '13.8 m',
                'Alimentación' => 'Eléctrica',
                'Capacidad de carga' => '350 kg',
            ],
        ],
        [
            'slug' => 'zs1414ac-li',
            'name' => 'ZS1414AC-LI',
            'brand' => 'Zoomlion',
            'category' => 'equipo-industrial',
            'type' => 'plataformas-de-tijera',
            'specs' => [
                'Altura de trabajo' => '15.7 m',
                'Alimentación' => 'Eléctrica',
                'Capacidad de carga' => '260 kg',
            ],
        ],
        [
            'slug' => 'za14j',
            'name' => 'ZA14J',
            'brand' => 'Zoomlion',
            'category' => 'equipo-industrial',
            'type' => 'plataformas-articuladas',
            'specs' => [
                'Altura de trabajo' => '15.8 m',
                'Alimentación' => 'Diésel',
                'Capacidad de carga' => '300 kg',
                'Alcance horizontal' => '8.3 m',
            ],
        ],
        [
            'slug' => 'za14nje-li',
            'name' => 'ZA14NJE-LI',
            'brand' => 'Zoomlion',
            'category' => 'equipo-industrial',
            'type' => 'plataformas-articuladas',
            'specs' => [
                'Altura de trabajo' => '16 m',
                'Alimentación' => 'Eléctrica',
                'Capacidad de carga' => '230 kg',
                'Alcance horizontal' => '8.14 m',
            ],
        ],
        [
            'slug' => 'za20j',
            'name' => 'ZA20J',
            'brand' => 'Zoomlion',
            'category' => 'equipo-industrial',
            'type' => 'plataformas-articuladas',
            'specs' => [
                'Altura de trabajo' => '21.38 m',
                'Alimentación' => 'Diésel',
                'Capacidad de carga' => '250 kg',
                'Alcance horizontal' => '12.3 m',
            ],
        ],
        [
            'slug' => 'za20jert-li',
            'name' => 'ZA20JERT-LI',
            'brand' => 'Zoomlion',
            'category' => 'equipo-industrial',
            'type' => 'plataformas-articuladas',
            'specs' => [
                'Altura de trabajo' => '21.38 m',
                'Alimentación' => 'Eléctrica',
                'Capacidad de carga' => '250 kg',
                'Alcance horizontal' => '12.1 m',
            ],
        ],
        [
            'slug' => 'za24j',
            'name' => 'ZA24J',
            'brand' => 'Zoomlion',
            'category' => 'equipo-industrial',
            'type' => 'plataformas-articuladas',
            'specs' => [
                'Altura de trabajo' => '26.5 m',
                'Alimentación' => 'Diésel',
                'Capacidad de carga' => '250 kg',
                'Alcance horizontal' => '18.9 m',
            ],
        ],
        [
            'slug' => 'zt26j',
            'name' => 'ZT26J',
            'brand' => 'Zoomlion',
            'category' => 'equipo-industrial',
            'type' => 'plataformas-telescopicas',
            'specs' => [
                'Altura de trabajo' => '28.2 m',
                'Alimentación' => 'Diésel',
                'Capacidad de carga' => '300 kg',
                'Alcance horizontal' => '23.32 m',
            ],
        ],
        [
            'slug' => 'zt34j',
            'name' => 'ZT34J',
            'brand' => 'Zoomlion',
            'category' => 'equipo-industrial',
            'type' => 'plataformas-telescopicas',
            'specs' => [
                'Altura de trabajo' => '36 m',
                'Alimentación' => 'Diésel',
                'Capacidad de carga' => '300 kg',
                'Alcance horizontal' => '24.2 m',
            ],
        ],
        [
            'slug' => 'mt-x-625-h',
            'name' => 'MT-X 625 H',
            'brand' => 'Manitou',
            'category' => 'equipo-industrial',
            'type' => 'telehandlers',
            'specs' => [
                'Altura de elevación' => '5.85 m',
                'Capacidad de carga' => '2,500 kg',
                'Alcance horizontal' => '3.36 m',
            ],
        ],
        [
            'slug' => 'mht-x-790',
            'name' => 'MHT-X 790',
            'brand' => 'Manitou',
            'category' => 'equipo-industrial',
            'type' => 'telehandlers',
            'specs' => [
                'Altura de elevación' => '6.8 m',
                'Capacidad de carga' => '9,000 kg',
                'Alcance horizontal' => '3.7 m',
            ],
        ],
        [
            'slug' => 'mxt-1740',
            'name' => 'MXT-1740',
            'brand' => 'Manitou',
            'category' => 'equipo-industrial',
            'type' => 'telehandlers',
            'specs' => [
                'Altura de elevación' => '17.4 m',
                'Capacidad de carga' => '4,000 kg',
                'Alcance horizontal' => '13.48 m',
            ],
        ],
        [
            'slug' => 'mt-x-1840',
            'name' => 'MT-X-1840',
            'brand' => 'Manitou',
            'category' => 'equipo-industrial',
            'type' => 'telehandlers',
            'specs' => [
                'Altura de elevación' => '17.55 m',
                'Capacidad de carga' => '4,000 kg',
                'Alcance horizontal' => '13.08 m',
            ],
        ],
    ],

    // Marcas aliadas (slider de Inicio). Logos estandarizados a 500 × 216 px, fondo transparente.
    'brands' => [
        ['name' => 'Zoomlion', 'logo' => 'images/brands/zoomlion.webp'],
        ['name' => 'Manitou', 'logo' => 'images/brands/manitou.webp'],
        ['name' => 'Lonking', 'logo' => 'images/brands/lonking.webp'],
        ['name' => 'Mega', 'logo' => 'images/brands/mega.webp'],
        ['name' => 'MB Crusher', 'logo' => 'images/brands/mb-crusher.webp'],
        ['name' => 'Kodu', 'logo' => 'images/brands/kodu.webp'],
        ['name' => 'Perkins', 'logo' => 'images/brands/perkins.webp'],
        ['name' => 'Weichai', 'logo' => 'images/brands/weichai.webp'],
        ['name' => 'Yuchai', 'logo' => 'images/brands/yuchai.webp'],
        ['name' => 'Donaldson', 'logo' => 'images/brands/donaldson.webp'],
        ['name' => 'Fleetguard', 'logo' => 'images/brands/fleetguard.webp'],
        ['name' => 'Lubral', 'logo' => 'images/brands/lubral.webp'],
    ],

];
