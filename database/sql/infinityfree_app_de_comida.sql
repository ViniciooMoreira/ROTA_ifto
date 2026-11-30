-- App de Comida (iFood + Aiqfome) para Paraíso do Tocantins no InfinityFree.
-- Não altera schema: só insere 2 locais se ainda não existirem.
-- Execute no phpMyAdmin do banco if0_43569385_rotaifto.

INSERT INTO establishments (
    event_id,
    city_id,
    name,
    code,
    category,
    subcategory,
    group_capacity,
    price_range,
    phone_whatsapp,
    maps_url,
    instagram_url,
    android_app_url,
    ios_app_url,
    address,
    description,
    image_path,
    image_alt,
    image_credit,
    status,
    created_at,
    updated_at
)
SELECT
    e.id,
    c.id,
    'iFood',
    'ALIM-APP-01',
    'alimentacao',
    'App de Comida',
    1,
    'Delivery por aplicativo em Paraíso do Tocantins',
    NULL,
    NULL,
    NULL,
    'https://play.google.com/store/apps/details?id=br.com.brainweb.ifood',
    'https://apps.apple.com/br/app/ifood-pedir-delivery-em-casa/id483017239',
    'Delivery em Paraíso do Tocantins via aplicativo',
    NULL,
    NULL,
    NULL,
    NULL,
    'ativo',
    NOW(),
    NOW()
FROM cities c
JOIN events e ON e.city_id = c.id AND e.name = 'JIFTO 2026 — Etapa Paraíso'
WHERE c.name = 'Paraíso do Tocantins - TO'
  AND NOT EXISTS (
      SELECT 1 FROM establishments x WHERE x.code = 'ALIM-APP-01'
  )
LIMIT 1;

INSERT INTO establishments (
    event_id,
    city_id,
    name,
    code,
    category,
    subcategory,
    group_capacity,
    price_range,
    phone_whatsapp,
    maps_url,
    instagram_url,
    android_app_url,
    ios_app_url,
    address,
    description,
    image_path,
    image_alt,
    image_credit,
    status,
    created_at,
    updated_at
)
SELECT
    e.id,
    c.id,
    'Aiqfome',
    'ALIM-APP-02',
    'alimentacao',
    'App de Comida',
    1,
    'Delivery por aplicativo em Paraíso do Tocantins',
    NULL,
    NULL,
    NULL,
    'https://play.google.com/store/apps/details?id=com.vanuatu.aiqfome',
    'https://apps.apple.com/br/app/aiqfome-delivery-de-tudo/id891143703',
    'Delivery em Paraíso do Tocantins via aplicativo',
    NULL,
    NULL,
    NULL,
    NULL,
    'ativo',
    NOW(),
    NOW()
FROM cities c
JOIN events e ON e.city_id = c.id AND e.name = 'JIFTO 2026 — Etapa Paraíso'
WHERE c.name = 'Paraíso do Tocantins - TO'
  AND NOT EXISTS (
      SELECT 1 FROM establishments x WHERE x.code = 'ALIM-APP-02'
  )
LIMIT 1;
