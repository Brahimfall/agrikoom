<?php

namespace App\Support;

use Illuminate\Support\Str;

/** Retrouve les villes d'un lieu écrit librement (« Sédhiou et Kédougou ») et leur région administrative. */
class SenegalPlaces
{
    private const TOWNS = [
        'Dakar' => ['Dakar', 'Pikine', 'Guédiawaye', 'Rufisque', 'Keur Massar', 'Thiaroye-sur-Mer', 'Thiaroye', 'Yeumbeul', 'Yenne', 'Bargny', 'Diamniadio', 'Sébikotane', 'Sangalkam'],
        'Thiès' => ['Thiès', 'Mbour', 'Tivaouane', 'Saly', 'Ngaparou', 'Somone', 'Mboro', 'Joal', 'Pout', 'Kayar', 'Khombole', 'Sandiara', 'Notto'],
        'Saint-Louis' => ['Saint-Louis', 'Richard-Toll', 'Dagana', 'Podor', 'Ross-Béthio'],
        'Diourbel' => ['Diourbel', 'Touba', 'Mbacké', 'Bambey'],
        'Louga' => ['Louga', 'Kébémer', 'Linguère', 'Dahra', 'Potou'],
        'Fatick' => ['Fatick', 'Foundiougne', 'Gossas', 'Sokone'],
        'Kaolack' => ['Kaolack', 'Nioro du Rip', 'Guinguinéo'],
        'Kaffrine' => ['Kaffrine', 'Koungheul', 'Birkelane', 'Malem Hodar'],
        'Tambacounda' => ['Tambacounda', 'Bakel', 'Goudiry', 'Koumpentoum'],
        'Kédougou' => ['Kédougou', 'Saraya', 'Salemata'],
        'Kolda' => ['Kolda', 'Vélingara', 'Médina Yoro Foulah'],
        'Sédhiou' => ['Sédhiou', 'Goudomp', 'Bounkiling'],
        'Ziguinchor' => ['Ziguinchor', 'Bignona', 'Oussouye'],
        'Matam' => ['Matam', 'Ourossogui', 'Kanel', 'Ranérou'],
    ];

    /** @return array<int, array{town: string, region: string}> dans l'ordre du texte */
    public static function find(?string $location): array
    {
        $text = self::plain((string) $location);
        $found = [];

        foreach (self::TOWNS as $region => $towns) {
            foreach ($towns as $town) {
                if (preg_match('/(?<![a-z])'.preg_quote(self::plain($town), '/').'(?![a-z])/', $text, $m, PREG_OFFSET_CAPTURE)) {
                    $found[$m[0][1]] ??= ['town' => $town, 'region' => $region, 'end' => $m[0][1] + strlen($m[0][0])];
                }
            }
        }
        ksort($found);

        // « Thiaroye-sur-Mer, Dakar » : la région qui suit sa ville n'est pas un second lieu.
        $places = [];
        $previous = null;
        foreach ($found as $start => $place) {
            $qualifies = $previous && $place['town'] === $previous['region'] && $previous['town'] !== $previous['region']
                && trim(substr($text, $previous['end'], $start - $previous['end'])) === ',';
            if (! $qualifies) {
                $places[] = ['town' => $place['town'], 'region' => $place['region']];
            }
            $previous = $place;
        }

        return $places;
    }

    private static function plain(string $text): string
    {
        return str_replace('-', ' ', Str::lower(Str::ascii($text)));
    }
}
