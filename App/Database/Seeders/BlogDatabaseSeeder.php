<?php

namespace App\Database\Seeders;

use Base\Module\AuthModule;
use PDO;

/**
 * Seeder idempotente con el perfil del editor Eber Sánchez Cornejo,
 * las cuatro secciones principales y seis despachos editoriales sobre
 * programación, videojuegos y nuevas tecnologías.
 */
class BlogDatabaseSeeder
{
  /**
   * Ejecuta la carga inicial de datos del periódico.
   *
   * @param PDO $pdo Conexión PDO activa.
   * @param string $driver Controlador de base de datos (mysql|pgsql|sqlite).
   * @return void
   */
  public function run(PDO $pdo, string $driver): void
  {
    $now = date("Y-m-d H:i:s");

    // 1. Autor / Editor en jefe: Eber Sánchez Cornejo
    $userStmt = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $userStmt->execute(["contacto@ebersanchez.cl"]);
    $authorId = $userStmt->fetchColumn();

    if (!$authorId) {
      $insertUser = $pdo->prepare("
        INSERT INTO users (name, email, password, role, bio, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?)
      ");
      $insertUser->execute([
        "Eber Sánchez Cornejo",
        "contacto@ebersanchez.cl",
        AuthModule::hashPassword("Profeta2026!"),
        "admin",
        "Desarrollador Full-Stack especializado en PHP 8, SQL y JavaScript nativo. Creador de Eber Framework, Clikhub y Coloristia. Escribe sobre arquitectura de software, videojuegos y tecnologías emergentes.",
        $now,
        $now,
      ]);
      $authorId = (int)$pdo->lastInsertId();
    } else {
      $authorId = (int)$authorId;
    }

    // 2. Secciones del periódico
    $categories = [
      [
        "name"         => "Programación",
        "slug"         => "programacion",
        "description"  => "Lenguajes, patrones de diseño, compiladores, PHP moderno, rendimiento y oficio del software sin relleno.",
        "icon"         => "Custom/feather-pointed",
        "edition_code" => "SEC. I",
        "sort_order"   => 1,
      ],
      [
        "name"         => "Videojuegos",
        "slug"         => "videojuegos",
        "description"  => "Motores gráficos, arquitectura ECS, shaders procedurales, diseño sistémico y desarrollo independiente.",
        "icon"         => "Custom/gamepad",
        "edition_code" => "SEC. II",
        "sort_order"   => 2,
      ],
      [
        "name"         => "Nuevas Tecnologías",
        "slug"         => "nuevas-tecnologias",
        "description"  => "WebAssembly, inferencia local de IA, WebGPU, computación en el borde y herramientas que definen la próxima década.",
        "icon"         => "Custom/microchip",
        "edition_code" => "SEC. III",
        "sort_order"   => 3,
      ],
      [
        "name"         => "Arquitectura",
        "slug"         => "arquitectura",
        "description"  => "Bases de datos, SQLite en producción, seguridad fail-closed, redes y sistemas que perduran en el tiempo.",
        "icon"         => "Custom/scroll",
        "edition_code" => "SEC. IV",
        "sort_order"   => 4,
      ],
    ];

    $catIds = [];
    $findCat = $pdo->prepare("SELECT id FROM categories WHERE slug = ? LIMIT 1");
    $insertCat = $pdo->prepare("
      INSERT INTO categories (name, slug, description, icon, edition_code, sort_order, created_at)
      VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    foreach ($categories as $cat) {
      $findCat->execute([$cat["slug"]]);
      $existingId = $findCat->fetchColumn();
      if ($existingId) {
        $catIds[$cat["slug"]] = (int)$existingId;
      } else {
        $insertCat->execute([
          $cat["name"],
          $cat["slug"],
          $cat["description"],
          $cat["icon"],
          $cat["edition_code"],
          $cat["sort_order"],
          $now,
        ]);
        $catIds[$cat["slug"]] = (int)$pdo->lastInsertId();
      }
    }

    // 3. Artículos editoriales realistas
    $articles = [
      [
        "category"        => "programacion",
        "title"           => "PHP 8.4 y el regreso de las arquitecturas ligeras sin dependencias externas",
        "slug"            => "php-84-regreso-arquitecturas-ligeras-sin-dependencias",
        "subtitle"        => "Por qué los equipos que dominan los fundamentos entregan aplicaciones más rápidas, predecibles y fáciles de mantener que las pilas saturadas de paquetes.",
        "excerpt"         => "Durante una década se asumió que toda aplicación web moderna necesitaba decenas de megabytes en el cliente y cientos de paquetes transitivos. PHP 8.4, CSS JIT y ES Modules nativos demuestran lo contrario.",
        "cover_image"     => "/App/Public/Img/portada-programacion.webp",
        "cover_caption"   => "Grabado editorial: estación de trabajo artesanal con terminal de código y planos de arquitectura.",
        "tags"            => "PHP 8,MVC,Vanilla JS,Rendimiento,Arquitectura",
        "edition_number"  => "ED. N° 104",
        "reading_minutes" => 6,
        "is_featured"     => 1,
        "is_breaking"     => 1,
        "views_count"     => 1420,
        "shares_count"    => 186,
        "published_at"    => date("Y-m-d H:i:s", strtotime("-1 day")),
        "content"         => <<<'HTML'
<p>En las mesas de redacción técnica de todo el mundo se repite la misma pregunta cada mañana: ¿cuántas capas de abstracción hacen falta realmente para servir una página veloz, segura y clara? Durante años la respuesta por inercia fue sumar un empaquetador sobre otro, hidratar interfaces estáticas y multiplicar la deuda de mantenimiento.</p>

<p>Con la madurez de <strong>PHP 8.4</strong>, las propiedades tipadas, los ganchos de propiedad (<em>property hooks</em>) y la compilación JIT en el servidor, el péndulo vuelve hacia la sobriedad técnica. Combinar un núcleo MVC estricto en tres capas con módulos ES nativos y CSS atómico compilado bajo demanda reduce drásticamente el tiempo hasta el primer byte y elimina vulnerabilidades heredadas de árboles gigantescos de dependencias.</p>

<h2>Tres principios del software que resiste el paso del tiempo</h2>

<ul>
  <li><strong>Separación estricta de responsabilidades:</strong> las rutas enrutan, los middlewares protegen, los controladores coordinan y los modelos hablan con la base de datos mediante sentencias preparadas.</li>
  <li><strong>Seguridad por defecto (fail-closed):</strong> protección CSRF activa en cada mutación, escape explícito en vistas y entornos que asumen producción cuando falta una variable.</li>
  <li><strong>Presupuesto real de activos:</strong> tipografías alojadas localmente en formato <code>.woff2</code>, iconos vectoriales inline sanitizados e imágenes estáticas convertidas a WebP.</li>
</ul>

<blockquote>“La complejidad accidental se nota el primer día de una auditoría; la simplicidad bien diseñada sigue pagando dividendos cinco años después.”</blockquote>

<h2>Un ejemplo limpio de consulta preparada y paginación pura</h2>

<pre><code class="language-php">$edicion = ArticleModels::searchPaginated(
  search: $termino,
  categorySlug: "programacion",
  page: $paginaActual,
  perPage: 6
);</code></pre>

<p>Cuando cada pieza del sistema tiene un contrato explícito y verificable con pruebas deterministas en memoria, el desarrollador deja de pelear contra sus herramientas y vuelve a enfocarse en el producto, los datos y la experiencia del lector.</p>
HTML,
      ],
      [
        "category"        => "videojuegos",
        "title"           => "Motores abiertos y shaders procedurales: por qué los estudios indie lideran la nueva generación",
        "slug"            => "motores-abiertos-shaders-procedurales-estudios-indie",
        "subtitle"        => "Herramientas ligeras, renderizado estilizado y generación matemática permiten a equipos de dos personas competir en personalidad visual con superproducciones.",
        "excerpt"         => "Mientras los presupuestos AAA superan los cientos de millones, los estudios independientes recurren a Godot 4, WebGPU y shaders procedurales para crear mundos memorables que corren a 60 cuadros por segundo.",
        "cover_image"     => "/App/Public/Img/portada-videojuegos.webp",
        "cover_caption"   => "Grabado editorial: mundos isométricos y terrenos wireframe emergiendo desde el tablero de diseño.",
        "tags"            => "Videojuegos,Godot,Shaders,WebGPU,Indie",
        "edition_number"  => "ED. N° 103",
        "reading_minutes" => 5,
        "is_featured"     => 0,
        "is_breaking"     => 1,
        "views_count"     => 980,
        "shares_count"    => 134,
        "published_at"    => date("Y-m-d H:i:s", strtotime("-2 days")),
        "content"         => <<<'HTML'
<p>La frontera del diseño de videojuegos ya no se mide únicamente en polígonos fotorrealistas. Los lanzamientos más comentados del último año comparten un rasgo común: dirección artística inconfundible respaldada por motores abiertos, ciclos de iteración rápidos y matemáticas limpias en la GPU.</p>

<p>Al sustituir decenas de gigabytes de texturas estáticas por <strong>shaders procedurales</strong> —ruido simplex, tramas de grabado, iluminación por bandas y paletas restringidas— un equipo pequeño logra coherencia visual total y tiempos de carga casi instantáneos.</p>

<h2>Del ruido matemático a la dirección de arte</h2>

<p>Un fragmento breve en GLSL o WGSL puede simular papel, tinta, niebla volumétrica o vegetación reactiva sin saturar la memoria de video:</p>

<pre><code class="language-glsl">float hatch = step(0.5, fract((uv.x + uv.y) * 42.0));
vec3 ink = mix(paperColor, inkColor, smoothstep(0.25, 0.75, 1.0 - lum) * hatch);</code></pre>

<blockquote>“Una limitación estética asumida con disciplina suele producir mundos más recordables que un presupuesto ilimitado sin identidad.”</blockquote>

<p>Además, el auge de <strong>WebGPU</strong> abre la puerta a prototipos jugables que cargan directo en el navegador sin instaladores, acelerando las pruebas con jugadores reales desde la primera semana de desarrollo.</p>
HTML,
      ],
      [
        "category"        => "nuevas-tecnologias",
        "title"           => "WebAssembly y agentes locales: ejecutar modelos de IA en el borde sin enviar tus datos",
        "slug"            => "webassembly-agentes-locales-ia-en-el-borde",
        "subtitle"        => "La combinación de cuantización de 4 bits, WasmGC y aceleración WebGPU está transformando la privacidad y el costo operativo de las herramientas inteligentes.",
        "excerpt"         => "Correr clasificación semántica, resúmenes y asistencia de código directamente en el dispositivo del usuario ya no es ciencia ficción: analizamos arquitectura, límites reales y casos donde sí conviene.",
        "cover_image"     => "/App/Public/Img/portada-tecnologias.webp",
        "cover_caption"   => "Grabado editorial: esfera de redes neuronales mecánicas conectada por filamentos ópticos.",
        "tags"            => "IA Local,WebAssembly,WebGPU,Edge,Privacidad",
        "edition_number"  => "ED. N° 102",
        "reading_minutes" => 7,
        "is_featured"     => 0,
        "is_breaking"     => 1,
        "views_count"     => 1190,
        "shares_count"    => 162,
        "published_at"    => date("Y-m-d H:i:s", strtotime("-3 days")),
        "content"         => <<<'HTML'
<p>Hasta hace muy poco, añadir capacidades de inteligencia artificial a una aplicación web implicaba enviar cada consulta del usuario hacia un servidor remoto y pagar por cada token procesado. Hoy, la convergencia entre <strong>modelos compactos cuantizados</strong>, <strong>WebAssembly</strong> y <strong>WebGPU</strong> cambia la ecuación económica y de privacidad.</p>

<h2>Dónde brilla la inferencia local hoy</h2>

<ul>
  <li><strong>Búsqueda semántica offline:</strong> generación de embeddings ligeros en el navegador para filtrar documentación técnica sin latencia de red.</li>
  <li><strong>Asistencia contextual privada:</strong> clasificación de notas, etiquetado editorial y verificación de estilo sin que el borrador salga del equipo.</li>
  <li><strong>Arquitectura híbrida inteligente:</strong> resolver tareas rápidas en local y escalar hacia modelos de frontera en la nube únicamente cuando el problema requiere razonamiento profundo.</li>
</ul>

<p>El reto de ingeniería ya no es si el navegador puede ejecutar tensores, sino diseñar cachés progresivas en IndexedDB, degradar con elegancia cuando no existe GPU dedicada y mantener siempre visible para el usuario qué se procesa en local y qué viaja por la red.</p>
HTML,
      ],
      [
        "category"        => "arquitectura",
        "title"           => "El retorno de SQLite en producción: modo WAL, lecturas sub-milisegundo y cero latencia de red",
        "slug"            => "retorno-sqlite-produccion-modo-wal-cero-latencia",
        "subtitle"        => "Para blogs de alto tráfico, analítica local y SaaS enfocados en lectura, una base embebida bien configurada supera a clústeres sobredimensionados.",
        "excerpt"         => "Configurar correctamente PRAGMA journal_mode=WAL, índices compuestos y backups atómicos convierte a SQLite en una pieza formidable para proyectos modernos en PHP.",
        "cover_image"     => "/App/Public/Img/portada-arquitectura.webp",
        "cover_caption"   => "Grabado editorial: biblioteca mecánica de engranajes y arcos arquitectónicos de datos.",
        "tags"            => "SQLite,WAL,Bases de Datos,SQL,Backend",
        "edition_number"  => "ED. N° 101",
        "reading_minutes" => 5,
        "is_featured"     => 0,
        "is_breaking"     => 0,
        "views_count"     => 845,
        "shares_count"    => 97,
        "published_at"    => date("Y-m-d H:i:s", strtotime("-5 days")),
        "content"         => <<<'HTML'
<p>Cada consulta que cruza una red TCP hacia un servidor de base de datos remoto paga un peaje inevitable de serialización y latencia. En aplicaciones donde más del 90% del tráfico son lecturas —como periódicos digitales, portafolios, paneles de analítica o catálogos— tener el archivo SQLite junto al proceso PHP elimina ese salto por completo.</p>

<h2>Ajustes obligatorios para producción</h2>

<pre><code class="language-sql">PRAGMA journal_mode = WAL;
PRAGMA synchronous = NORMAL;
PRAGMA foreign_keys = ON;
PRAGMA busy_timeout = 5000;</code></pre>

<p>Con <strong>Write-Ahead Logging (WAL)</strong>, decenas de lectores consultan en paralelo sin bloquearse entre sí mientras las escrituras se serializan de forma ordenada. Si además tu capa de modelos usa un Query Builder multi-motor con migraciones portables, pasar a PostgreSQL o MySQL cuando el dominio realmente exija escrituras distribuidas es cuestión de cambiar las variables de entorno.</p>
HTML,
      ],
      [
        "category"        => "videojuegos",
        "title"           => "Arquitectura ECS frente a herencia de objetos: diseñando mundos con miles de entidades a 60 FPS",
        "slug"            => "arquitectura-ecs-frente-herencia-objetos-60-fps",
        "subtitle"        => "Cómo el diseño orientado a datos aprovecha la caché del procesador para simular físicas, proyectiles e IA sin caídas de cuadros.",
        "excerpt"         => "Las jerarquías profundas de clases colapsan cuando un juego mezcla mecánicas emergentes. Repasamos el enfoque Entity-Component-System y cuándo aplicarlo con criterio.",
        "cover_image"     => "/App/Public/Img/portada-videojuegos.webp",
        "cover_caption"   => "Grabado editorial: diagrama espacial de entidades interactuando en tiempo real.",
        "tags"            => "ECS,Gamedev,Data-Oriented Design,C++,Rust",
        "edition_number"  => "ED. N° 100",
        "reading_minutes" => 6,
        "is_featured"     => 0,
        "is_breaking"     => 0,
        "views_count"     => 710,
        "shares_count"    => 88,
        "published_at"    => date("Y-m-d H:i:s", strtotime("-7 days")),
        "content"         => <<<'HTML'
<p>Todo programador de videojuegos ha sufrido el mismo muro: comienzas con una clase <code>Entidad</code>, derivas <code>Enemigo</code>, luego <code>EnemigoVolador</code>, y el día que el diseñador pide un cofre mágico que vuela, dispara y se puede saquear, la jerarquía de herencia se parte por la mitad.</p>

<p>El patrón <strong>Entity-Component-System (ECS)</strong> resuelve dos problemas a la vez: composición flexible de comportamientos y localidad de memoria en la caché L1/L2 del procesador.</p>

<h2>Composición pura y bucles contiguos</h2>

<pre><code class="language-rust">for (pos, vel) in query.iter_mut() {
  pos.x += vel.dx * dt;
  pos.y += vel.dy * dt;
}</code></pre>

<p>Al almacenar posiciones y velocidades en arreglos contiguos, la CPU pre-carga los datos antes de necesitarlos y evita saltos aleatorios por punteros. El resultado: miles de entidades simuladas en fracciones de milisegundo.</p>
HTML,
      ],
      [
        "category"        => "nuevas-tecnologias",
        "title"           => "Compiladores incrementales y sistemas de tipos estrictos: escribir software que sobreviva cinco años",
        "slug"            => "compiladores-incrementales-sistemas-tipos-estrictos",
        "subtitle"        => "Rust, Zig y el tipado estricto en lenguajes dinámicos comparten una meta común: atrapar errores antes de que lleguen al usuario.",
        "excerpt"         => "Explorar nuevas tecnologías de programación no consiste en seguir modas, sino en adoptar garantías mecánicas que reduzcan fallos silenciosos en producción.",
        "cover_image"     => "/App/Public/Img/portada-tecnologias.webp",
        "cover_caption"   => "Grabado editorial: engranajes de precisión y verificación mecánica de tipos.",
        "tags"            => "Compiladores,Rust,Zig,Tipos,Calidad",
        "edition_number"  => "ED. N° 99",
        "reading_minutes" => 5,
        "is_featured"     => 0,
        "is_breaking"     => 0,
        "views_count"     => 640,
        "shares_count"    => 74,
        "published_at"    => date("Y-m-d H:i:s", strtotime("-10 days")),
        "content"         => <<<'HTML'
<p>El avance más silencioso pero transformador de los últimos años en ingeniería de software no es un framework visual, sino la velocidad y precisión de los analizadores estáticos y compiladores incrementales.</p>

<p>Herramientas como <strong>Rust</strong>, <strong>Zig</strong>, TypeScript estricto y el análisis de tipos en PHP 8 convierten suposiciones frágiles en contratos comprobados en milisegundos. Un sistema bien tipado documenta sus límites sin necesidad de comentarios obsoletos y permite refactorizar módulos enteros con confianza.</p>

<blockquote>“El mejor bug es aquel que el compilador o la suite de pruebas rechazan antes de guardar el archivo.”</blockquote>

<p>Combinar análisis estático estricto, auditorías de seguridad automatizadas y pruebas unitarias deterministas es hoy el verdadero estándar de artesanía digital.</p>
HTML,
      ],
    ];

    $findArticle = $pdo->prepare("SELECT id FROM articles WHERE slug = ? LIMIT 1");
    $insertArticle = $pdo->prepare("
      INSERT INTO articles (
        category_id, author_id, title, slug, subtitle, excerpt, content,
        cover_image, cover_caption, tags, edition_number, reading_minutes,
        is_featured, is_breaking, status, views_count, shares_count,
        published_at, created_at, updated_at
      ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $firstArticleId = null;
    foreach ($articles as $art) {
      $findArticle->execute([$art["slug"]]);
      $existingArtId = $findArticle->fetchColumn();
      if ($existingArtId) {
        if ($firstArticleId === null) {
          $firstArticleId = (int)$existingArtId;
        }
        continue;
      }

      $insertArticle->execute([
        $catIds[$art["category"]],
        $authorId,
        $art["title"],
        $art["slug"],
        $art["subtitle"],
        $art["excerpt"],
        $art["content"],
        $art["cover_image"],
        $art["cover_caption"],
        $art["tags"],
        $art["edition_number"],
        $art["reading_minutes"],
        $art["is_featured"],
        $art["is_breaking"],
        "published",
        $art["views_count"],
        $art["shares_count"],
        $art["published_at"],
        $now,
        $now,
      ]);
      if ($firstArticleId === null) {
        $firstArticleId = (int)$pdo->lastInsertId();
      }
    }

    // 4. Comentarios iniciales realistas en el artículo principal
    if ($firstArticleId !== null) {
      $cntComments = (int)$pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();
      if ($cntComments === 0) {
        $insertComment = $pdo->prepare("
          INSERT INTO comments (article_id, author_name, author_email, content, status, created_at)
          VALUES (?, ?, ?, ?, 'approved', ?)
        ");
        $insertComment->execute([
          $firstArticleId,
          "Camila Paredes",
          "camila.paredes@ejemplo.cl",
          "Excelente enfoque. Justo migramos un portal interno a PHP 8 sin capas pesadas en el frontend y el tiempo de carga cayó a menos de 180 ms.",
          date("Y-m-d H:i:s", strtotime("-12 hours")),
        ]);
        $insertComment->execute([
          $firstArticleId,
          "Matías Riquelme",
          "matias.dev@ejemplo.cl",
          "Me encanta el diseño tipo periódico clásico aplicado a noticias de código. Las fuentes locales cargan instantáneamente.",
          date("Y-m-d H:i:s", strtotime("-5 hours")),
        ]);
      }
    }

    // 5. Suscriptores iniciales de muestra
    $cntSubs = (int)$pdo->query("SELECT COUNT(*) FROM subscribers")->fetchColumn();
    if ($cntSubs === 0) {
      $insertSub = $pdo->prepare("
        INSERT INTO subscribers (name, email, confirmed, token, created_at)
        VALUES (?, ?, 1, ?, ?)
      ");
      $insertSub->execute(["Eber Sánchez", "contacto@ebersanchez.cl", bin2hex(random_bytes(16)), $now]);
      $insertSub->execute(["Camila Paredes", "camila.paredes@ejemplo.cl", bin2hex(random_bytes(16)), $now]);
      $insertSub->execute(["Matías Riquelme", "matias.dev@ejemplo.cl", bin2hex(random_bytes(16)), $now]);
    }

    // 6. Catálogo inicial de etiquetas sincronizado con los artículos sembrados
    try {
      $checkTag = $pdo->prepare("SELECT id FROM tags WHERE slug = ? LIMIT 1");
      $insertTag = $pdo->prepare("INSERT INTO tags (name, slug, description, created_at) VALUES (?, ?, ?, ?)");
      $allTagRows = $pdo->query("SELECT tags FROM articles")->fetchAll(PDO::FETCH_COLUMN);
      foreach ($allTagRows as $rawTags) {
        $parts = array_filter(array_map("trim", explode(",", (string)$rawTags)));
        foreach ($parts as $tagName) {
          $slug = \App\Models\TagModels::slugify($tagName);
          $checkTag->execute([$slug]);
          if (!$checkTag->fetchColumn()) {
            $insertTag->execute([$tagName, $slug, "Etiqueta editorial de El Profeta del Código.", $now]);
          }
        }
      }
    } catch (\Throwable $e) {
      // Si la tabla tags aún no existe en una ejecución parcial previa a su migración, ignorar silenciosamente
    }
  }
}
