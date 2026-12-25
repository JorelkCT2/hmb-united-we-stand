<?php
namespace Joomla\Component\Efemerides\Site\Helper;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;

/**
 * Próximos conciertos de una banda o músico, sacados de la agenda (#__concerts).
 * Se busca por coincidencia EXACTA del nombre (normalizado) dentro de los campos de cartel
 * (band, headliners, support_bands, lineup, title), para que «Death» no coincida con «Death Angel».
 */
class ConciertosHelper
{
    private static function norm(string $s): string
    {
        // Se llama miles de veces por ficha: el conversor se crea una sola vez y cada texto se calcula una vez
        static $conversor = false, $hechos = [];

        if (isset($hechos[$s])) {
            return $hechos[$s];
        }
        if ($conversor === false) {
            $conversor = class_exists('\Transliterator') ? \Transliterator::create('NFD; [:Nonspacing Mark:] Remove; NFC') : null;
        }
        $n = mb_strtolower(trim($s), 'UTF-8');
        if ($conversor) {
            $n = $conversor->transliterate($n) ?: $n;
        }
        return $hechos[$s] = trim(preg_replace('/[^a-z0-9]+/', ' ', $n));
    }

    /** @return string[] nombres normalizados que aparecen en un campo de cartel */
    private static function trozos(?string $campo): array
    {
        $campo = (string) $campo;
        if ($campo === '') {
            return [];
        }
        $out = [self::norm($campo)];
        foreach (preg_split('/[,;\n\r|]+| \+ | y | & | feat\.? | con /iu', $campo) ?: [] as $t) {
            $t = self::norm((string) $t);
            if ($t !== '') {
                $out[] = $t;
            }
        }
        return $out;
    }

    /**
     * @param string[] $nombres  nombres del artista / de sus bandas
     * @return array{proximos: object[], pasados: object[]}
     */
    public static function buscar(array $nombres, int $maxProximos = 6, int $maxPasados = 3): array
    {
        $buscados = [];
        foreach ($nombres as $n) {
            $n = self::norm((string) $n);
            if ($n !== '') {
                $buscados[$n] = true;
            }
        }
        if (!$buscados) {
            return ['proximos' => [], 'pasados' => []];
        }
        $db = Factory::getContainer()->get('DatabaseDriver');
        $cols = 'id, title, event_type, band, headliners, support_bands, lineup, date_start, date_end, city, country_code, venue, ticket_url, poster_url';
        $res = ['proximos' => [], 'pasados' => []];
        try {
            foreach (['proximos' => ['>=', 'ASC', 400], 'pasados' => ['<', 'DESC', 400]] as $clave => [$op, $orden, $tope]) {
                $db->setQuery('SELECT ' . $cols . ' FROM #__concerts WHERE state = 1 AND COALESCE(date_end, date_start) ' . $op . ' CURDATE() ORDER BY date_start ' . $orden . ' LIMIT ' . $tope);
                foreach ($db->loadObjectList() ?: [] as $c) {
                    $encontrado = false;
                    foreach ([$c->band, $c->headliners, $c->support_bands, $c->lineup, $c->title] as $campo) {
                        foreach (self::trozos($campo) as $t) {
                            if (isset($buscados[$t])) {
                                $encontrado = true;
                                break 2;
                            }
                        }
                    }
                    if (!$encontrado) {
                        continue;
                    }
                    $lugar = trim((string) $c->city);
                    if (trim((string) $c->venue) !== '') {
                        $lugar = trim($c->venue . ($lugar !== '' ? ', ' . $lugar : ''));
                    }
                    $res[$clave][] = (object) [
                        'id'           => (int) $c->id,
                        'name'         => (string) ($c->title ?: $c->band),
                        'event_type'   => (string) ($c->event_type ?: 'concert'),
                        'start_date'   => $c->date_start,
                        'end_date'     => $c->date_end,
                        'city'         => $lugar,
                        'country_code' => (string) $c->country_code,
                        'poster'       => preg_match('#^https?://#i', (string) $c->poster_url) ? (string) $c->poster_url : '',
                        'tickets'      => preg_match('#^https?://#i', (string) $c->ticket_url) ? (string) $c->ticket_url : '',
                        'website'      => Route::_('index.php?option=com_concerts&view=concert&id=' . (int) $c->id),
                    ];
                    if (count($res[$clave]) >= ($clave === 'proximos' ? $maxProximos : $maxPasados)) {
                        break;
                    }
                }
            }
        } catch (\Throwable $e) {
            // la agenda es opcional
        }
        return $res;
    }
}
