CREATE TABLE IF NOT EXISTS directions (
    id INTEGER PRIMARY KEY,
    name TEXT UNIQUE NOT NULL,
    description TEXT NOT NULL,
    image TEXT NOT NULL,
    price_from INTEGER NOT NULL,
    beginner INTEGER NOT NULL,
    basic INTEGER NOT NULL,
    advanced INTEGER NOT NULL
);

CREATE TABLE IF NOT EXISTS registrations (
    id INTEGER PRIMARY KEY,
    full_name TEXT NOT NULL,
    phone TEXT NOT NULL,
    email TEXT NOT NULL,
    direction_id INTEGER NOT NULL REFERENCES directions(id),
    consent INTEGER NOT NULL CHECK (consent = 1),
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
);

INSERT OR IGNORE INTO directions VALUES
(1, 'Аргентинское танго', 'Аргентинское танго - это квинтэссенция страсти. Мало найдется танцев, которые так же сближают партнеров, как этот. Уже аргентинское танго покоряет сердца танцоров, которые преданно и навсегда влюбляются в эти движения и эмоции, и зрителей, которым передается волна куража со сцены.', '11.png', 800, 800, 900, 1000),
(2, 'Латина', 'Латина - это микс различных танцев, таких как бачата, сальса, мамбо, ча-ча-ча, румба и так далее. Обычно под латиной подразумевается парное исполнение, однако есть и такое направление, как соло-латина, где танцор выступает в одиночестве.', '1.jpg', 625, 625, 700, 780),
(3, 'Фокстрот', 'Фокстрот - очень романтичный парный танец, входящий в европейскую спортивную бальную программу. Он отличается плавностью и мягкостью движений, их свободой и маневренностью. Увидев фокстрот однажды, в него нельзя не влюбиться.', '9.jpg', 300, 400, 480, 600),
(4, 'Венский вальс', 'Венский вальс является слегка ускоренной разновидностью классического (английского) медленного вальса. Его отличительная черта - напор, особенно выраженный в движении первого такта.', '2.jpg', 900, 900, 950, 1200);
