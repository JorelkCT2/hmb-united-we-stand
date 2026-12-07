<?php
namespace Hmb\Component\Quiz\Site\Helper;

\defined('_JEXEC') or die;

/**
 * Páginas de entrada SEO del Metal Quiz (/metal-quiz/<slug>). Contenido propio y comprobable:
 * cada pregunta de ejemplo es un dato histórico verificable. Las bandas enlazadas se buscan por
 * nombre en la tabla de bandas; si alguna no existe, simplemente no se enlaza.
 */
class TemasHelper
{
	public static function all(): array
	{
		return [
			'test-de-metal-para-expertos' => [
				'nombre' => 'Test de metal para expertos',
				'title'  => 'Test de metal para expertos: ¿cuánto sabes?',
				'desc'   => 'Test de metal para expertos: preguntas difíciles sobre bandas, discos, formaciones y años del heavy metal. Juega gratis y mide lo que sabes.',
				'h1'     => 'Test de metal para expertos',
				'intro'  => [
					'¿Te sabes de memoria los discos de Judas Priest, quién tocaba el bajo en la primera formación de Metallica o en qué ciudad nació cada banda de la NWOBHM? Este test de metal está pensado para quienes ya han superado el nivel básico y quieren una prueba a la altura.',
					'En el Metal Quiz de Heavy Metal Brothers pones a prueba bandas, discos, años, miembros y efemérides, con rachas, comodines y ranking para que cada partida cuente. Es gratis y puedes jugar sin registrarte. Abajo tienes unas preguntas de ejemplo de nivel experto para calentar.',
				],
				'preguntas' => [
					['¿Qué batería grabó «Reign in Blood» (1986) con Slayer?', 'Dave Lombardo'],
					['¿En qué ciudad británica se formó Black Sabbath?', 'Birmingham'],
					['¿Con qué banda grabó Cliff Burton «Master of Puppets» (1986)?', 'Metallica'],
					['¿Qué álbum de Judas Priest se publicó en 1990 con una portada de un jinete metálico?', 'Painkiller'],
					['¿Qué banda grabó «Rust in Peace» (1990)?', 'Megadeth'],
					['¿De qué país es Mercyful Fate?', 'Dinamarca'],
				],
				'bandas' => ['Judas Priest', 'Black Sabbath', 'Metallica', 'Slayer', 'Iron Maiden'],
			],
			'quiz-iron-maiden' => [
				'nombre' => 'Quiz de Iron Maiden',
				'title'  => 'Quiz de Iron Maiden: ¿cuánto sabes?',
				'desc'   => 'Quiz de Iron Maiden online: preguntas sobre Eddie, los discos, los cantantes y la historia de la banda de Steve Harris. Juega gratis.',
				'h1'     => 'Quiz de Iron Maiden',
				'intro'  => [
					'Eddie, el bajo de Steve Harris, los galopes de guitarra, el «Scream for me»… Iron Maiden es una de las bandas que más fans de por vida ha generado en el heavy metal. Este quiz de Iron Maiden pone a prueba cuánto conoces de verdad a la Doncella de Hierro: discos, cantantes, canciones y años clave.',
					'Entra en el Metal Quiz y demuestra lo que sabes de heavy metal: bandas, discos, años y miembros. Cada respuesta correcta suma puntos y racha, y puedes ver tu posición en el ranking. Abajo tienes cuatro preguntas de ejemplo sobre Iron Maiden.',
				],
				'preguntas' => [
					['¿Cómo se llama la mascota de Iron Maiden?', 'Eddie'],
					['¿Quién fundó Iron Maiden en Londres en 1975?', 'Steve Harris'],
					['¿Qué cantante grabó «The Number of the Beast» (1982), su primer disco con la banda?', 'Bruce Dickinson'],
					['¿Qué álbum de 1984 incluye «Aces High» y «2 Minutes to Midnight»?', 'Powerslave'],
					['¿Qué álbum de 1988 incluye «The Evil That Men Do»?', 'Seventh Son of a Seventh Son'],
					['¿Qué cantante dejó Iron Maiden en 1993 y volvió en 1999?', 'Bruce Dickinson'],
				],
				'bandas' => ['Iron Maiden', 'Judas Priest', 'Saxon', 'Dio', 'Black Sabbath'],
			],
			'metal-trivia' => [
				'nombre' => 'Metal trivia',
				'title'  => 'Metal trivia: preguntas de heavy metal',
				'desc'   => 'Metal trivia en español: preguntas y respuestas sobre bandas, discos, músicos y curiosidades del heavy metal. Juega al quiz gratis y compite en el ranking.',
				'h1'     => 'Metal trivia: preguntas de heavy metal',
				'intro'  => [
					'Si buscas metal trivia en español, aquí tienes un juego de preguntas y respuestas sobre el género: bandas, discos, músicos, años de formación, países de origen y efemérides. Desde los gigantes del thrash hasta bandas de culto del metal extremo.',
					'Cada ronda mezcla preguntas fáciles y difíciles, con comodines y rachas. Es el Metal Quiz de Heavy Metal Brothers: gratis, sin instalar nada y pensado para jugar desde el móvil. Abajo tienes unas preguntas de ejemplo para calentar y, si quieres, el enlace directo para empezar a jugar.',
				],
				'preguntas' => [
					['¿Cómo se llamaba el cantante de Motörhead, fallecido en 2015?', 'Lemmy Kilmister'],
					['¿Qué vocalista sustituyó a Ozzy Osbourne en Black Sabbath en 1979?', 'Ronnie James Dio'],
					['¿Qué banda publicó «British Steel» en 1980?', 'Judas Priest'],
					['¿En qué país nació Sepultura?', 'Brasil (Belo Horizonte)'],
					['¿Qué instrumento tocaba Cliff Burton en Metallica?', 'El bajo'],
					['¿Cómo se llama el festival alemán de metal que se celebra en Wacken?', 'Wacken Open Air'],
				],
				'bandas' => ['Motörhead', 'Sepultura', 'Judas Priest', 'Black Sabbath', 'Dio'],
			],
			'quiz-heavy-metal-clasico' => [
				'nombre' => 'Quiz de heavy metal clásico',
				'title'  => 'Quiz de heavy metal clásico',
				'desc'   => 'Quiz de heavy metal clásico: Black Sabbath, Deep Purple, Judas Priest, Motörhead y Dio. Preguntas sobre discos y bandas de los 70 y 80. Juega gratis.',
				'h1'     => 'Quiz de heavy metal clásico',
				'intro'  => [
					'Del primer disco de Black Sabbath en 1970 a la explosión de la NWOBHM y el metal de los ochenta: el heavy metal clásico es la base de todo lo que vino después. Este quiz de heavy metal clásico repasa las bandas, los discos y los himnos que definieron el sonido.',
					'Aquí tienes unas preguntas de ejemplo sobre Black Sabbath, Deep Purple, Judas Priest y Motörhead para comprobar si conoces la historia como crees. Juegas gratis en el Metal Quiz, sin registrarte.',
				],
				'preguntas' => [
					['¿En qué año publicó Black Sabbath su primer disco homónimo?', '1970'],
					['¿Qué banda grabó «Smoke on the Water»?', 'Deep Purple'],
					['¿Qué disco de Motörhead (1980) incluye «Ace of Spades»?', 'Ace of Spades'],
					['¿Quién es el cantante de Judas Priest en «British Steel»?', 'Rob Halford'],
					['¿Qué banda grabó «Paranoid» (1970)?', 'Black Sabbath'],
					['¿Qué cantante grabó «Holy Diver» (1983) con su propia banda?', 'Ronnie James Dio'],
				],
				'bandas' => ['Black Sabbath', 'Deep Purple', 'Judas Priest', 'Motörhead', 'Dio', 'Saxon'],
			],
			'quiz-thrash-metal' => [
				'nombre' => 'Quiz de thrash metal',
				'title'  => 'Quiz de thrash metal: Metallica y más',
				'desc'   => 'Quiz de thrash metal: preguntas sobre Metallica, Slayer, Megadeth, Anthrax, Kreator o Sepultura. Mide cuánto sabes del thrash. Juega gratis.',
				'h1'     => 'Quiz de thrash metal',
				'intro'  => [
					'Velocidad, riffs cortantes y letras sin concesiones: el thrash metal nació en los años ochenta y dejó nombres imprescindibles. Este quiz de thrash metal te pregunta por los «Cuatro Grandes» (Metallica, Megadeth, Slayer y Anthrax), por la escena alemana de Kreator o Sodom y por el thrash brasileño de Sepultura.',
					'Juega en el Metal Quiz y demuestra si distingues «Reign in Blood» de «Rust in Peace». Hay preguntas sobre discos, años, miembros y curiosidades, con rachas, comodines y ranking. Es gratis y funciona desde el móvil.',
				],
				'preguntas' => [
					['¿Qué banda fundó Dave Mustaine tras salir de Metallica?', 'Megadeth'],
					['¿Qué banda alemana grabó «Pleasure to Kill» (1986)?', 'Kreator'],
					['¿Cuáles son los «Cuatro Grandes» del thrash?', 'Metallica, Megadeth, Slayer y Anthrax'],
					['¿Qué disco de Slayer se publicó en 1986?', 'Reign in Blood'],
					['¿De qué ciudad brasileña es Sepultura?', 'Belo Horizonte'],
					['¿Qué disco de Metallica (1986) incluye «Battery»?', 'Master of Puppets'],
				],
				'bandas' => ['Metallica', 'Megadeth', 'Slayer', 'Anthrax', 'Kreator', 'Sepultura'],
			],
			'quiz-metallica' => [
				'nombre' => 'Quiz de Metallica',
				'title'  => 'Quiz de Metallica: ¿cuánto sabes de la banda?',
				'desc'   => 'Quiz de Metallica online: preguntas sobre los discos, los miembros y la historia de la banda de James Hetfield y Lars Ulrich. Juega gratis.',
				'h1'     => 'Quiz de Metallica',
				'intro'  => [
					'Metallica nació en Los Angeles en 1981 de la mano de Lars Ulrich y James Hetfield y acabó siendo una de las bandas más grandes del metal. Este quiz de Metallica repasa sus discos, sus formaciones y los momentos que marcaron su carrera, de «Kill \'Em All» al «Black Album».',
					'Juega al Metal Quiz de Heavy Metal Brothers y mide cuánto sabes de bandas, discos, años y miembros, con rachas, comodines y ranking. Es gratis y puedes jugar sin registrarte. Abajo tienes unas preguntas de ejemplo sobre Metallica.',
				],
				'preguntas' => [
					['¿En qué ciudad se formó Metallica en 1981?', 'Los Angeles'],
					['¿Cuál fue el primer álbum de Metallica, publicado en 1983?', 'Kill \'Em All'],
					['¿Qué bajista murió en 1986 durante una gira por Suecia?', 'Cliff Burton'],
					['¿Qué canción abre el «Black Album» (1991)?', 'Enter Sandman'],
					['¿Qué bajista entró en Metallica en 2003?', 'Robert Trujillo'],
					['¿Qué guitarrista fue despedido de Metallica en 1983 y fundó Megadeth?', 'Dave Mustaine'],
				],
				'bandas' => ['Metallica', 'Megadeth', 'Slayer', 'Anthrax', 'Iron Maiden'],
			],
			'metalhead-test' => [
				'nombre' => 'Metalhead test',
				'title'  => 'Metalhead test: ¿eres un metalhead de verdad?',
				'desc'   => 'Metalhead test: preguntas sobre bandas, discos, músicos y festivales del heavy metal para saber si eres un metalhead de verdad. Juega gratis.',
				'h1'     => 'Metalhead test: ¿eres un metalhead de verdad?',
				'intro'  => [
					'Llevar camiseta negra no basta. Este metalhead test es un juego de preguntas para comprobar cuánto sabes del heavy metal: bandas fundamentales, discos que hicieron historia, músicos legendarios y festivales míticos.',
					'Es el Metal Quiz de Heavy Metal Brothers: gratis, sin registrarte y pensado para jugar desde el móvil, con rachas, comodines y ranking para presumir ante tus amigos. Abajo tienes unas preguntas de ejemplo para ir calentando.',
				],
				'preguntas' => [
					['¿Qué banda grabó «Cowboys from Hell» (1990)?', 'Pantera'],
					['¿Cómo se llama el cantante de Black Sabbath conocido como el «Príncipe de las Tinieblas»?', 'Ozzy Osbourne'],
					['¿Qué banda publicó «Ace of Spades» en 1980?', 'Motörhead'],
					['¿Qué banda lanzó «The Number of the Beast» en 1982?', 'Iron Maiden'],
					['¿En qué país se celebra el festival Wacken Open Air?', 'Alemania'],
					['¿Qué guitarrista de Pantera fue asesinado en un concierto en 2004?', 'Dimebag Darrell'],
				],
				'bandas' => ['Pantera', 'Black Sabbath', 'Motörhead', 'Iron Maiden', 'Judas Priest'],
			],
			'heavy-metal-quiz' => [
				'nombre' => 'Heavy metal quiz',
				'title'  => 'Heavy metal quiz online gratis en español',
				'desc'   => 'Heavy metal quiz en español: preguntas sobre bandas, discos, miembros y años del heavy metal. Juega gratis y compite en el ranking del Metal Quiz.',
				'h1'     => 'Heavy metal quiz en español',
				'intro'  => [
					'¿Buscas un heavy metal quiz en español? Este es el Metal Quiz de Heavy Metal Brothers: un juego gratuito de preguntas sobre bandas, discos, músicos, años de formación y efemérides del rock y el metal, de los clásicos de los setenta a la escena actual.',
					'Cada partida combina preguntas fáciles y difíciles, con rachas, comodines y ranking. No necesitas instalar nada ni registrarte. Abajo tienes unas preguntas de ejemplo y enlaces a las fichas de las bandas por las que preguntamos.',
				],
				'preguntas' => [
					['¿Qué banda grabó «Paranoid» (1970)?', 'Black Sabbath'],
					['¿Qué banda publicó «Master of Puppets» en 1986?', 'Metallica'],
					['¿Qué banda grabó «Painkiller» (1990)?', 'Judas Priest'],
					['¿Qué cantante grabó «Holy Diver» (1983)?', 'Ronnie James Dio'],
					['¿En qué ciudad británica se formó Black Sabbath?', 'Birmingham'],
					['¿Qué banda brasileña grabó «Roots» (1996)?', 'Sepultura'],
				],
				'bandas' => ['Black Sabbath', 'Metallica', 'Judas Priest', 'Dio', 'Sepultura', 'Iron Maiden'],
			],
		];
	}

	public static function get(string $slug): ?array
	{
		$all = self::all();

		return $all[$slug] ?? null;
	}
}
